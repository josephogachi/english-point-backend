<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $navigationGroup = 'Website CMS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Page Settings')->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                            $operation === 'create' ? $set('slug', Str::slug($state)) : null
                        ),
                    Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                    Forms\Components\Toggle::make('is_published')->default(true),
                ])->columns(2),

                Forms\Components\Section::make('Page Content')->schema([
                    Builder::make('content')
                        ->blocks([
                            // Block 1: Cinematic 4K Hero Video
                            Builder\Block::make('hero_video')
                                ->schema([
                                    Forms\Components\TextInput::make('heading')->required(),
                                    Forms\Components\TextInput::make('subheading'),
                                    SpatieMediaLibraryFileUpload::make('video')
                                        ->collection('page_videos')
                                        ->acceptedFileTypes(['video/mp4', 'video/webm'])
                                        ->maxSize(2097152) // 2GB limit enforces professional error messages in UI
                                        ->required()
                                        ->helperText('Upload a 4K MP4 or WebM video. Max size: 2GB.'),
                                ]),

                            // Block 2: Text and Image Showcase
                            Builder\Block::make('text_and_image')
                                ->schema([
                                    Forms\Components\TextInput::make('section_title'),
                                    Forms\Components\RichEditor::make('body_text')->required(),
                                    SpatieMediaLibraryFileUpload::make('image')
                                        ->collection('page_images')
                                        ->image()
                                        ->maxSize(25000), // 25MB
                                    Forms\Components\Select::make('image_alignment')
                                        ->options([
                                            'left' => 'Image on Left',
                                            'right' => 'Image on Right',
                                        ])->default('right'),
                                ]),
                                
                            // Block 3: Call to Action
                            Builder\Block::make('call_to_action')
                                ->schema([
                                    Forms\Components\TextInput::make('headline')->required(),
                                    Forms\Components\TextInput::make('button_text')->required(),
                                    Forms\Components\TextInput::make('button_link')->required(),
                                ]),
                        ])
                        ->collapsible()
                        ->cloneable()
                ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('slug'),
                Tables\Columns\IconColumn::make('is_published')->boolean(),
                Tables\Columns\TextColumn::make('updated_at')->dateTime(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}