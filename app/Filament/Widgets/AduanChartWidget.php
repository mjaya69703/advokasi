<?php

namespace App\Filament\Widgets;

use App\Models\Aduan;
use Filament\Widgets\ChartWidget;

class AduanChartWidget extends ChartWidget
{
    protected ?string $heading = 'Distribusi Status Aduan';

    protected function getData(): array
    {
        $statusCounts = Aduan::select('status')
            ->selectRaw('count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $labels = [];
        $data = [];
        $colors = [];

        foreach (['baru', 'proses', 'selesai', 'ditolak', 'pending'] as $status) {
            $count = $statusCounts[$status] ?? 0;
            if ($count > 0) {
                $labels[] = ucfirst($status);
                $data[] = $count;
                
                switch ($status) {
                    case 'baru':
                        $colors[] = '#F59E0B';
                        break;
                    case 'proses':
                        $colors[] = '#3B82F6';
                        break;
                    case 'selesai':
                        $colors[] = '#10B981';
                        break;
                    case 'ditolak':
                        $colors[] = '#EF4444';
                        break;
                    case 'pending':
                        $colors[] = '#6B7280';
                        break;
                }
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Aduan',
                    'data' => $data,
                    'backgroundColor' => $colors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
