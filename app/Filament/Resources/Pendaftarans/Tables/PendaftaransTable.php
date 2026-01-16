<?php

namespace App\Filament\Resources\Pendaftarans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PendaftaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_depan')->searchable(),
                TextColumn::make('nama_belakang')->searchable(),
                TextColumn::make('alamat')->limit(30),
                TextColumn::make('tempat_lahir'),
                TextColumn::make('tanggal_lahir')->date(),
                TextColumn::make('jenis_kelamin'),
                TextColumn::make('no_hp'),
                TextColumn::make('alamat_web')->url(fn ($record) => $record->alamat_web),
                TextColumn::make('email')->searchable(),
                TextColumn::make('kecamatan'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Tambahkan filter jika diperlukan
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}