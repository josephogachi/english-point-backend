<?php

namespace App\Filament\Pages;

use App\Models\GlobalSetting;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class SiteSettings extends Page implements \Filament\Forms\Contracts\HasForms
{
    use \Filament\Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Site Settings';
    protected static ?string $navigationGroup = 'Settings';
    protected static string $view = 'filament.pages.site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $record = GlobalSetting::firstOrCreate(
            ['id' => 1],
            ['key' => 'general', 'payload' => []]
        );

        // Automatically fills all fields using the JSON payload keys
        $this->form->fill($record->payload ?? []);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Brand & Awards')
                    ->schema([
                        FileUpload::make('logo')
                            ->disk('public')->directory('logos')->image(),
                        FileUpload::make('booking_cert')
                            ->label('Booking.com Certificate')
                            ->disk('public')->directory('booking')->image(),
                    ])->columns(2),

                // NEW: Homepage Layout Media
                Section::make('Homepage Layout Media')
                    ->description('Upload the backgrounds and images for your homepage sections.')
                    ->schema([
                        FileUpload::make('villas_bg')
                            ->label('Our Villas - Background (Image or Video)')
                            ->disk('public')
                            ->directory('sections')
                            ->acceptedFileTypes(['image/*', 'video/mp4']),
                            
                        FileUpload::make('about_image')
                            ->label('About Us - Side Image')
                            ->disk('public')
                            ->directory('sections')
                            ->image(),
                    ])->columns(2),

                // NEW: Attractions Section
                Section::make('Attractions Section')
                    ->description('Manage the background video and sliding attraction cards.')
                    ->schema([
                        FileUpload::make('attractions_bg')
                            ->label('Background (Image or Video)')
                            ->disk('public')
                            ->directory('sections')
                            ->acceptedFileTypes(['image/*', 'video/mp4']),

                        // The Repeater allows you to add infinite attraction cards dynamically
                        Repeater::make('attractions_list')
                            ->label('Attraction Cards')
                            ->schema([
                                TextInput::make('name')->required(),
                                TextInput::make('distance')->placeholder('e.g., 15 mins by boat')->required(),
                                Textarea::make('description')->rows(3)->required(),
                                FileUpload::make('image_url')
                                    ->label('Cover Image')
                                    ->disk('public')
                                    ->directory('attractions')
                                    ->image()
                                    ->required(),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $formData = $this->form->getState();

        $record = GlobalSetting::firstOrCreate(
            ['id' => 1],
            ['key' => 'general', 'payload' => []]
        );

        // Merge existing payload with new form data to save everything safely
        $payload = array_merge($record->payload ?? [], $formData);

        $record->update([
            'payload' => $payload,
        ]);

        Notification::make()
            ->success()
            ->title('Settings Saved Successfully')
            ->send();
    }
}