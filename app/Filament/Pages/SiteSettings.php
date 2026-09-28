<?php

namespace App\Filament\Pages;

use App\Models\GlobalSetting;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\FileUpload;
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

        // Load the logo path from the JSON payload into the form
        $this->form->fill([
            'logo' => $record->payload['logo'] ?? null,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Brand Identity')
                    ->description('Manage global assets like your website navigation logo.')
                    ->schema([
                        FileUpload::make('logo')
                            ->disk('public')
                            ->directory('logos')
                            ->image()
                            ->imageEditor()
                            ->required()
                            ->helperText('Upload your primary brand logo (SVG, PNG, or high-res JPG).'),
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

        // Save the uploaded file path into the payload JSON array
        $payload = $record->payload ?? [];
        $payload['logo'] = $formData['logo'] ?? null;

        $record->update([
            'payload' => $payload,
        ]);

        Notification::make()
            ->success()
            ->title('Settings Saved Successfully')
            ->send();
    }
}