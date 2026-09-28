<?php

namespace App\Filament\Resources;

use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Website CMS';

    // 1. DISABLE CREATION
    public static function canCreate(): bool
    {
        return false; 
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema(function (?Page $record) {
                        if (!$record) return [];

                        // Dynamically render fields based on the fixed Next.js page structure
                        return match ($record->slug) {
                            'home' => [
                                Forms\Components\TextInput::make('content.hero_title')->label('Hero Headline'),
                                SpatieMediaLibraryFileUpload::make('hero_video')
                                    ->collection('hero_video')
                                    ->acceptedFileTypes(['video/mp4'])
                                    ->maxSize(2097152) // 2GB limit for 4K uploads
                                    ->helperText('Upload the 4K MP4 background video.'),
                            ],
                            'our-villas' => [
                                Forms\Components\TextInput::make('content.intro_text')->label('Villas Intro Text'),
                            ],
                            'rates-packages' => [
                                Forms\Components\TextInput::make('content.pdf_link')->label('External Brochure Link'),
                            ],
                            default => [
                                Forms\Components\RichEditor::make('content.body')->label('Page Content'),
                            ],
                        };
                    })->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('updated_at')->dateTime(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            // 2. DISABLE BULK DELETION
            ->bulkActions([]);
    }

    // 3. DEFINE THE RESOURCE ROUTES
    public static function getPages(): array
    {
        return [
            'index' => PageResource\Pages\ListPages::route('/'),
            'edit' => PageResource\Pages\EditPage::route('/{record}/edit'),
        ];
    }
}