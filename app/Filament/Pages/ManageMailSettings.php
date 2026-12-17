<?php

namespace App\Filament\Pages;

use App\Settings\MailSettings;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Form;
use Filament\Pages\SettingsPage;

class ManageMailSettings extends SettingsPage
{
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationGroup = 'Site Ayarları';
    protected static ?int $navigationSort = 3;
    protected static ?string $title = 'E-posta Ayarları';
    protected static ?string $navigationLabel = 'E-posta';

    protected static string $settings = MailSettings::class;

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('E-posta Gönderim Ayarları')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('smtp_host')
                                    ->required()
                                    ->label('SMTP Sunucusu'),
                                Forms\Components\TextInput::make('smtp_port')
                                    ->required()
                                    ->label('SMTP Portu'),
                                Forms\Components\TextInput::make('smtp_username')
                                    ->required()
                                    ->label('SMTP Kullanıcı Adı'),
                                Forms\Components\TextInput::make('smtp_password')
                                    ->required()
                                    ->label('SMTP Şifresi'),
                                Forms\Components\TextInput::make('smtp_from_email')
                                    ->required()
                                    ->email()
                                    ->label('Gönderen E-posta Adresi'),
                            ])
                    ])
            ]);
    }
}
