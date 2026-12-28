<?php

namespace App\Filament\Resources\VocabularyResource\Pages;

use App\Filament\Resources\VocabularyResource;
use App\Models\Language;
use App\Models\Level;
use App\Models\Topic;
use App\Models\Vocabulary;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListVocabularies extends ListRecords
{
    protected static string $resource = VocabularyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('downloadSampleCsv')
                ->label('Tải file CSV mẫu')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(fn (): StreamedResponse => $this->downloadSampleCsv()),

            Actions\Action::make('importCsv')
                ->label('Import CSV')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->form([
                    FileUpload::make('csv_file')
                        ->label('Chọn file CSV (UTF-8)')
                        ->helperText('Các cột yêu cầu: language_code, level_code, topic_name, word, phonetic, meaning_vi, part_of_speech')
                        ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                        ->disk('local')
                        ->directory('imports')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->handleCsvImport($data['csv_file']);
                }),

            Actions\CreateAction::make(),
        ];
    }

    private function downloadSampleCsv(): StreamedResponse
    {
        $rows = [
            ['language_code', 'level_code', 'topic_name', 'word', 'phonetic', 'meaning_vi', 'part_of_speech'],
            ['en', 'A1', 'Giao tiếp cơ bản', 'good night', '/ˌɡʊd ˈnaɪt/', 'chúc ngủ ngon', 'phrase'],
            ['en', 'A1', 'Đồ ăn & Thức uống', 'orange', '/ˈɒrɪndʒ/', 'quả cam', 'noun'],
            ['zh', 'HSK1', 'Giao tiếp cơ bản', '早上好', 'zǎoshang hǎo', 'chào buổi sáng', 'phrase'],
            ['zh', 'HSK1', 'Đồ ăn & Thức uống', '牛奶', 'niúnǎi', 'sữa bò', 'noun'],
        ];

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, 'vocab_for_us_sample.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function handleCsvImport(string $relativePath): void
    {
        $fullPath = Storage::disk('local')->path($relativePath);

        if (! file_exists($fullPath)) {
            Notification::make()
                ->title('Không tìm thấy file CSV đã tải lên')
                ->danger()
                ->send();

            return;
        }

        $handle = fopen($fullPath, 'r');
        if ($handle === false) {
            Notification::make()
                ->title('Không thể đọc file CSV')
                ->danger()
                ->send();

            return;
        }

        $header = fgetcsv($handle);
        if (! is_array($header)) {
            fclose($handle);
            Storage::disk('local')->delete($relativePath);
            Notification::make()->title('File CSV rỗng hoặc sai định dạng')->danger()->send();

            return;
        }

        // Strip UTF-8 BOM from first header cell if present
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map(fn ($col) => strtolower(trim((string) $col)), $header);

        $requiredCols = ['language_code', 'level_code', 'topic_name', 'word', 'meaning_vi'];
        foreach ($requiredCols as $col) {
            if (! in_array($col, $header, true)) {
                fclose($handle);
                Storage::disk('local')->delete($relativePath);
                Notification::make()
                    ->title("Thiếu cột bắt buộc: {$col}")
                    ->body('File CSV cần có các cột: language_code, level_code, topic_name, word, phonetic, meaning_vi, part_of_speech')
                    ->danger()
                    ->send();

                return;
            }
        }

        $languagesByCode = Language::all()->keyBy(fn (Language $l) => strtolower($l->code));
        $levelsByKey = Level::all()->keyBy(fn (Level $lv) => $lv->language_id.':'.strtoupper($lv->code));
        $topicsByKey = Topic::all()->keyBy(fn (Topic $t) => $t->language_id.':'.$t->slug);

        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === 1 && trim((string) $row[0]) === '') {
                continue;
            }

            $assoc = [];
            foreach ($header as $i => $colName) {
                $assoc[$colName] = isset($row[$i]) ? trim((string) $row[$i]) : '';
            }

            $langCode = strtolower($assoc['language_code'] ?? '');
            $levelCode = strtoupper(str_replace(' ', '', $assoc['level_code'] ?? ''));
            $topicName = $assoc['topic_name'] ?? '';
            $word = $assoc['word'] ?? '';
            $meaningVi = $assoc['meaning_vi'] ?? '';
            $phonetic = $assoc['phonetic'] ?? '';
            $partOfSpeech = $assoc['part_of_speech'] ?? '';

            if ($langCode === '' || $levelCode === '' || $topicName === '' || $word === '' || $meaningVi === '') {
                $skipped++;
                continue;
            }

            /** @var Language|null $language */
            $language = $languagesByCode->get($langCode);
            if (! $language) {
                $skipped++;
                continue;
            }

            /** @var Level|null $level */
            $level = $levelsByKey->get($language->id.':'.$levelCode);
            if (! $level) {
                $skipped++;
                continue;
            }

            $topicSlug = Str::slug($topicName);
            $topicKey = $language->id.':'.$topicSlug;
            /** @var Topic|null $topic */
            $topic = $topicsByKey->get($topicKey);
            if (! $topic) {
                $topic = Topic::firstOrCreate(
                    ['language_id' => $language->id, 'slug' => $topicSlug],
                    ['name' => $topicName]
                );
                $topicsByKey->put($topicKey, $topic);
            }

            Vocabulary::updateOrCreate(
                [
                    'language_id' => $language->id,
                    'level_id' => $level->id,
                    'topic_id' => $topic->id,
                    'word' => $word,
                ],
                [
                    'phonetic' => $phonetic !== '' ? $phonetic : null,
                    'meaning_vi' => $meaningVi,
                    'part_of_speech' => $partOfSpeech !== '' ? $partOfSpeech : null,
                ]
            );

            $imported++;
        }

        fclose($handle);
        Storage::disk('local')->delete($relativePath);
        Cache::forget(Language::CATALOG_CACHE_KEY);

        Notification::make()
            ->title('Import CSV hoàn tất')
            ->body("Đã nhập/cập nhật {$imported} từ vựng. Bỏ qua {$skipped} dòng không hợp lệ.")
            ->success()
            ->send();
    }
}
