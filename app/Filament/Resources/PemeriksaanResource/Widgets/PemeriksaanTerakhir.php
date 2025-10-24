<?php

namespace App\Filament\Resources\PemeriksaanResource\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Pemeriksaan;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class PemeriksaanTerakhir extends BaseWidget
{
    // --- TAMBAHAN STYLING ---

    // Atur agar widget ini tampil setelah StatsOverview
    protected static ?int $sort = 2; 
    
    // Atur agar widget mengambil lebar penuh (jika perlu)
    protected int | string | array $columnSpan = 'full'; 

    // Tambahkan Ikon pada Header Widget
    protected static ?string $icon = 'heroicon-m-clipboard-document-list';

    // Tambahkan Warna pada Header Widget (cth: 'info', 'success', 'warning', 'danger', 'primary')
    protected static string $color = 'info';

    // --- AKHIR TAMBAHAN STYLING ---


    public function table(Table $table): Table
    {
        return $table
            ->query(
                Pemeriksaan::query()
                    ->with(['pasien', 'dokter', 'sakit', 'resepobat.obat'])
                    ->orderBy('tgl_pemeriksaan', 'desc')
                    // Batasi hanya 5 data terbaru yang tampil di dashboard
                    ->limit(5) 
            )
            ->columns([
                TextColumn::make('no_rm')
                    ->label('No. RM'),

                TextColumn::make('tgl_pemeriksaan')
                    ->label('Tgl Periksa')
                    ->date(), 

                TextColumn::make('pasien.nama_pasien')
                    ->label('Nama Pasien')
                    ->searchable(),

                TextColumn::make('dokter.nama_dokter')
                    ->label('Dokter'),
                
                // (Kolom lain saya sembunyikan agar ringkas, tapi biarkan saja di kodemu)
                // ... (kolom kode_dokter, kode_sakit, dll) ...

                TextColumn::make('sakit.deskripsi_sakit')
                    ->label('Nama Penyakit'),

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