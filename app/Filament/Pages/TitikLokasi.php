<?php

namespace App\Filament\Pages;

use App\Models\Pendaftaran; 
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class TitikLokasi extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;
    protected string $view = 'filament.pages.titik-lokasi';
    protected static ?string $title = 'Titik Lokasi Pendaftar';
    protected static ?string $navigationLabel = 'Titik Lokasi Pendaftar';
    protected static ?int $navigationSort = 2;

    public function getViewData(): array
    {
        $pendaftarans = Pendaftaran::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get()
            ->map(function ($pendaftaran) {
                return [
                    'id' => $pendaftaran->id,
                    'nama_depan' => $pendaftaran->nama_depan,
                    'nama_belakang' => $pendaftaran->nama_belakang,
                    'alamat' => $pendaftaran->alamat,
                    'kecamatan' => $pendaftaran->kecamatan,
                    'latitude' => $pendaftaran->latitude,
                    'longitude' => $pendaftaran->longitude,
                ];
            }); 

        return [
            'pendaftarans' => $pendaftarans,
        ];
    }
}
