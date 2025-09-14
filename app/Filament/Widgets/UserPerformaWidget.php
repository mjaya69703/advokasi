<?php

namespace App\Filament\Widgets;

use App\Models\Aduan;
use App\Models\User;
use Filament\Widgets\ChartWidget;

class UserPerformaWidget extends ChartWidget
{
    protected ?string $heading = 'Performa Handler (30 Hari Terakhir)';

    protected function getData(): array
    {
        // Get users who have handled aduans
        $users = User::whereHas('aduansHandled', function ($query) {
            $query->where('created_at', '>=', now()->subDays(30));
        })
        ->with(['aduansHandled' => function ($query) {
            $query->where('created_at', '>=', now()->subDays(30));
        }])
        ->limit(5)
        ->get();

        $labels = [];
        $dataSelesai = [];
        $dataProses = [];

        foreach ($users as $user) {
            $labels[] = $user->name;
            
            $selesai = $user->aduansHandled->where('status', 'selesai')->count();
            $proses = $user->aduansHandled->where('status', 'proses')->count();
            
            $dataSelesai[] = $selesai;
            $dataProses[] = $proses;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Selesai',
                    'data' => $dataSelesai,
                    'backgroundColor' => '#10B981',
                    'borderColor' => '#059669',
                ],
                [
                    'label' => 'Dalam Proses',
                    'data' => $dataProses,
                    'backgroundColor' => '#3B82F6',
                    'borderColor' => '#2563EB',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
