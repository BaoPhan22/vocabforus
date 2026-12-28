<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VocabularyResource\Pages;
use App\Models\Level;
use App\Models\Topic;
use App\Models\Vocabulary;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VocabularyResource extends Resource
{
    protected static ?string $model = Vocabulary::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Từ vựng (Vocabularies)';

    protected static ?string $modelLabel = 'Từ vựng';

    protected static ?string $pluralModelLabel = 'Từ vựng';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Phân loại')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('language_id')
                        ->label('Ngôn ngữ')
                        ->relationship('language', 'name')
                        ->required()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set): void {
                            $set('level_id', null);
                            $set('topic_id', null);
                        }),
                    Forms\Components\Select::make('level_id')
                        ->label('Cấp độ')
                        ->options(fn (Get $get) => Level::query()
                            ->where('language_id', $get('language_id'))
                            ->orderBy('sort_order')
                            ->pluck('name', 'id'))
                        ->required()
                        ->searchable(),
                    Forms\Components\Select::make('topic_id')
                        ->label('Chủ đề')
                        ->options(fn (Get $get) => Topic::query()
                            ->where('language_id', $get('language_id'))
                            ->orderBy('name')
                            ->pluck('name', 'id'))
                        ->required()
                        ->searchable(),
                ]),

            Forms\Components\Section::make('Nội dung từ vựng')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('word')
                        ->label('Từ vựng (Tiếng Anh / Chữ Hán)')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('phonetic')
                        ->label('Phiên âm (IPA / Pinyin)')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('meaning_vi')
                        ->label('Nghĩa tiếng Việt')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('part_of_speech')
                        ->label('Từ loại (noun, verb, adjective...)')
                        ->maxLength(64),
                    Forms\Components\TextInput::make('audio_url')
                        ->label('Audio URL (tùy chọn)')
                        ->url()
                        ->maxLength(255)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('word')
                    ->label('Từ vựng')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('phonetic')
                    ->label('Phiên âm')
                    ->searchable(),
                Tables\Columns\TextColumn::make('meaning_vi')
                    ->label('Nghĩa tiếng Việt')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('part_of_speech')
                    ->label('Từ loại')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('language.code')
                    ->label('Ngôn ngữ')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('level.code')
                    ->label('Level')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                Tables\Columns\TextColumn::make('topic.name')
                    ->label('Chủ đề')
                    ->sortable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('language_id')
                    ->label('Ngôn ngữ')
                    ->relationship('language', 'name'),
                Tables\Filters\SelectFilter::make('level_id')
                    ->label('Cấp độ')
                    ->options(fn (): array => Level::query()
                        ->with('language')
                        ->orderBy('language_id')
                        ->orderBy('sort_order')
                        ->get()
                        ->groupBy(fn (Level $level) => $level->language->name)
                        ->map(fn ($items) => $items->pluck('name', 'id')->all())
                        ->all()),
                Tables\Filters\SelectFilter::make('topic_id')
                    ->label('Chủ đề')
                    ->options(fn (): array => Topic::query()
                        ->with('language')
                        ->orderBy('language_id')
                        ->orderBy('name')
                        ->get()
                        ->groupBy(fn (Topic $topic) => $topic->language->name)
                        ->map(fn ($items) => $items->pluck('name', 'id')->all())
                        ->all()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVocabularies::route('/'),
            'create' => Pages\CreateVocabulary::route('/create'),
            'edit' => Pages\EditVocabulary::route('/{record}/edit'),
        ];
    }
}
