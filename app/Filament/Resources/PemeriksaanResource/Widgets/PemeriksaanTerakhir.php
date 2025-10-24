<?php

namespace App\Filament\Resources\PemeriksaanResource\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Pemeriksaan;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class PemeriksaanTerakhir extends BaseWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Pemeriksaan::query()
                    ->with(['pasien', 'dokter', 'sakit', 'resepobat.obat'])
                    ->orderBy('tgl_pemeriksaan', 'desc')
            )
            ->columns([
                TextColumn::make('no_rm')
                    ->label('No. RM'),

                TextColumn::make('tgl_pemeriksaan')
                    ->label('Tgl Periksa')
                    ->date(), // Otomatis format tanggal

                TextColumn::make('pasien.nama_pasien')
                    ->label('Nama Pasien')
                    ->searchable(),

                TextColumn::make('dokter.nama_dokter')
                    ->label('Dokter'),
                TextColumn::make('dokter.kode_dokter')
                    ->label('Kode Dokter'),

                TextColumn::make('sakit.kode_sakit')
                    ->label('Kode Penyakit'),
                TextColumn::make('sakit.deskripsi_sakit')
                    ->label('Nama Penyakit'),

                // Pemeriksaan tidak punya relasi langsung ke Obat.
                // Tampilkan gabungan nama obat + dosis dari relasi resepobat -> obat
                TextColumn::make('resepobat')
                    ->label('Obat & Dosis')
                    ->formatStateUsing(function ($record) {
                        $resepList = $record->resepobat;
                        if (!$resepList || $resepList->isEmpty()) {
                            return '—';
                        }
                        return $resepList->map(function ($resep) {
                            $namaObat = optional($resep->obat)->nama_obat ?? '-';
                            $dosis = $resep->dosis ?? '-';
                            return $namaObat . ' (' . $dosis . ')';
                        })->join(', ');
                    }),
            ]);
    }
}
