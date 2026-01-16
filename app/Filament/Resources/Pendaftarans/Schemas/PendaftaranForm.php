<?php

namespace App\Filament\Resources\Pendaftarans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;

class PendaftaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_depan'),
            TextInput::make('nama_belakang')->required(),
            Textarea::make('alamat')->required(),
            TextInput::make('tempat_lahir')->required(),
            DatePicker::make('tanggal_lahir')->required(),
            Radio::make('jenis_kelamin')
                ->options([
                    'Laki-Laki' => 'Laki-Laki',
                    'Perempuan' => 'Perempuan',
                ])
                ->required(),
            TextInput::make('no_hp')->tel()->required(),
            TextInput::make('alamat_web')->url(),
            TextInput::make('email')->email()->required(),
            Select::make('kecamatan')
                ->options([
                    'Balikpapan Utara' => 'Balikpapan Utara',
                    'Balikpapan Selatan' => 'Balikpapan Selatan',
                    'Balikpapan Tengah' => 'Balikpapan Tengah',
                    'Balikpapan Barat' => 'Balikpapan Barat',
                    'Balikpapan Timur' => 'Balikpapan Timur',
                ])
                ->required(),

            TextInput::make('latitude')
                ->label('Latitude')
                ->numeric()
                ->step('any') // ✅ BENAR
                ->nullable()
                ->helperText('Masukkan koordinat latitude lokasi Anda.'),

            TextInput::make('longitude')
                ->label('Longitude')
                ->numeric()
                ->step('any') // ✅ BENAR
                ->nullable()
                ->helperText('Masukkan koordinat longitude lokasi Anda.'),      
        ]);
    }
}
