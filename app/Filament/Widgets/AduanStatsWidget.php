<?php

namespace App\Filament\Widgets;

use App\Models\Aduan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AduanStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalAduan = Aduan::count();
        $aduanBaru = Aduan::where('status', 'baru')->count();
        $aduanProses = Aduan::where('status', 'proses')->count();
        $aduanSelesai = Aduan::where('status', 'selesai')->count();
        $aduanBulanIni = Aduan::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        return [
            Stat::make('Total Aduan', $totalAduan)
                ->description('Semua aduan yang masuk')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
                
            Stat::make('Aduan Baru', $aduanBaru)
                ->description('Menunggu ditangani')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('warning'),
                
            Stat::make('Sedang Diproses', $aduanProses)
                ->description('Dalam penanganan')
                ->descriptionIcon('heroicon-m-clock')
                ->color('info'),
                
            Stat::make('Selesai', $aduanSelesai)
                ->description('Telah diselesaikan')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
                
            Stat::make('Bulan Ini', $aduanBulanIni)
                ->description('Aduan masuk bulan ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'),
        ];
    }
}
