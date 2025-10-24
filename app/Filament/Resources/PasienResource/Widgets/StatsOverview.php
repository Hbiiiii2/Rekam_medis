<?php

namespace App\Filament\Resources\PasienResource\Widgets;

use App\Models\Obat;
use App\Models\Dokter;
use App\Models\Pasien;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            // Kotak 1: Total Pasien
            Stat::make('Total Pasien', Pasien::count())
                ->description('Jumlah semua pasien terdaftar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            // Kotak 2: Total Dokter
            Stat::make('Total Dokter', Dokter::count())
                ->description('Jumlah semua dokter')
                ->descriptionIcon('heroicon-m-user-circle')
                ->color('info'),
            
            // Kotak 3: Total Obat
            Stat::make('Total Jenis Obat', Obat::count())
                ->description('Jumlah item obat di database')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('warning'),

            
        ];
    }
}
