<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Level;
use App\Models\Topic;
use App\Models\Vocabulary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ExpandedVocabularySeeder extends Seeder
{
    public function run(): void
    {
        $files = [
            database_path('seeders/data/english_vocab_pack.csv'),
            database_path('seeders/data/chinese_vocab_pack.csv'),
        ];

        $languagesByCode = Language::all()->keyBy(fn (Language $l) => strtolower($l->code));
        $levelsByKey = Level::all()->keyBy(fn (Level $lv) => $lv->language_id.':'.strtoupper($lv->code));
        $topicsByKey = Topic::all()->keyBy(fn (Topic $t) => $t->language_id.':'.$t->slug);

        foreach ($files as $filePath) {
            if (! file_exists($filePath)) {
                continue;
            }

            $handle = fopen($filePath, 'r');
            if ($handle === false) {
                continue;
            }

            $header = fgetcsv($handle);
            if (! is_array($header)) {
                fclose($handle);
                continue;
            }

            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
            $header = array_map(fn ($c) => strtolower(trim((string) $c)), $header);

            $now = now();
            $batch = [];

            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 6) {
                    continue;
                }

                // Handle rows where Vietnamese meaning contained unquoted commas
                if (count($row) > 7) {
                    $pos = array_pop($row);
                    $lead = array_splice($row, 0, 5);
                    $meaningJoined = implode(', ', array_map('trim', $row));
                    $row = [...$lead, $meaningJoined, $pos];
                }

                $assoc = [];
                foreach ($header as $idx => $col) {
                    $assoc[$col] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
                }

                $langCode = strtolower($assoc['language_code'] ?? '');
                $levelCode = strtoupper(str_replace(' ', '', $assoc['level_code'] ?? ''));
                $topicName = $assoc['topic_name'] ?? '';
                $word = $assoc['word'] ?? '';
                $phonetic = $assoc['phonetic'] ?? '';
                $meaningVi = $assoc['meaning_vi'] ?? '';
                $partOfSpeech = $assoc['part_of_speech'] ?? '';

                if ($langCode === '' || $levelCode === '' || $topicName === '' || $word === '' || $meaningVi === '') {
                    continue;
                }

                /** @var Language|null $language */
                $language = $languagesByCode->get($langCode);
                if (! $language) {
                    continue;
                }

                /** @var Level|null $level */
                $level = $levelsByKey->get($language->id.':'.$levelCode);
                if (! $level) {
                    continue;
                }

                $slug = Str::slug($topicName);
                $topicKey = $language->id.':'.$slug;
                /** @var Topic|null $topic */
                $topic = $topicsByKey->get($topicKey);
                if (! $topic) {
                    $topic = Topic::firstOrCreate(
                        ['language_id' => $language->id, 'slug' => $slug],
                        ['name' => $topicName]
                    );
                    $topicsByKey->put($topicKey, $topic);
                }

                $batch[] = [
                    'language_id' => $language->id,
                    'level_id' => $level->id,
                    'topic_id' => $topic->id,
                    'word' => $word,
                    'phonetic' => $phonetic !== '' ? $phonetic : null,
                    'meaning_vi' => $meaningVi,
                    'part_of_speech' => $partOfSpeech !== '' ? $partOfSpeech : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            fclose($handle);

            // Upsert cleanly so any fixed meanings/part_of_speech update existing rows
            $seen = [];
            foreach ($batch as $item) {
                $key = "{$item['language_id']}:{$item['level_id']}:{$item['topic_id']}:".mb_strtolower($item['word']);
                if (isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;

                Vocabulary::updateOrCreate(
                    [
                        'language_id' => $item['language_id'],
                        'level_id' => $item['level_id'],
                        'topic_id' => $item['topic_id'],
                        'word' => $item['word'],
                    ],
                    [
                        'phonetic' => $item['phonetic'],
                        'meaning_vi' => $item['meaning_vi'],
                        'part_of_speech' => $item['part_of_speech'],
                    ]
                );
            }
        }

        Cache::forget(Language::CATALOG_CACHE_KEY);
    }
}
