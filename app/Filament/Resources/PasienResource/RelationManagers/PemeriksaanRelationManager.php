<?php

namespace App\Filament\Resources\PasienResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class PemeriksaanRelationManager extends RelationManager
{
    protected static string $relationship = 'pemeriksaan';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('no_rm')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('no_rm') // Judul record-nya
            ->columns([
                // Kolom dari tabel 'pemeriksaan'
                TextColumn::make('no_rm')
                    ->label('No. RM')
                    ->searchable(),

                TextColumn::make('tgl_periksa')
                    ->label('Tgl Periksa')
                    ->date() // Otomatis format tanggal
                    ->sortable(),

                // Kolom dari relasi 'dokter' (nested relationship)
                TextColumn::make('dokter.nama_dokter')
                    ->label('Dokter')
                    ->searchable(),

                // Kolom dari relasi 'sakit' (nested relationship)
                TextColumn::make('sakit.deskripsi_sakit')
                    ->label('Diagnosa')
                    ->searchable(),
            ])
            ->columns([
                Tables\Columns\TextColumn::make('no_rm'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
