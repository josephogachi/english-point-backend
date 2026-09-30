<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuiteResource\Pages;
use App\Models\Suite;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class SuiteResource extends Resource
{
    protected static ?string $model = Suite::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Suite Overview')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                            ),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->unique(Suite::class, 'slug', ignoreRecord: true),
                        Forms\Components\Select::make('type')
                            ->options([
                                'hotel_room' => 'Hotel Room',
                                'apartment' => 'Apartment',
                                'penthouse' => 'Penthouse',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('price_per_night')
                            ->numeric()
                            ->prefix('USD'),
                        Forms\Components\TextInput::make('max_occupancy')
                            ->numeric()
                            ->required()
                            ->default(2),
                        Forms\Components\TextInput::make('bedrooms')
                            ->numeric()
                            ->required()
                            ->default(1),
                        Forms\Components\TextInput::make('size_sqft')
                            ->numeric()
                            ->suffix('sqft'),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true)
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Details & Amenities')
                    ->schema([
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                            
                        // NEW: Dynamic Amenities Checkbox Grid linked to your database!
                        Forms\Components\CheckboxList::make('amenities')
                            ->label('Included Amenities')
                            ->relationship(name: 'amenities', titleAttribute: 'name') // Pulls directly from the Amenity model
                            ->columns(3) // Displays them in a neat 3-column grid
                            ->gridDirection('row')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Media Assets')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('hero_image')
                            ->collection('hero_image')
                            ->image()
                            ->required(),
                        SpatieMediaLibraryFileUpload::make('gallery')
                            ->collection('gallery')
                            ->multiple()
                            ->reorderable()
                            ->image(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('type')->badge(),
                Tables\Columns\TextColumn::make('price_per_night')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('bedrooms')->sortable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'hotel_room' => 'Hotel Room',
                        'apartment' => 'Apartment',
                        'penthouse' => 'Penthouse',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuites::route('/'),
            'create' => Pages\CreateSuite::route('/create'),
            'edit' => Pages\EditSuite::route('/{record}/edit'),
        ];
    }
}