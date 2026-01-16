<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ProductValueChartWidget extends ChartWidget
{
    protected ?string $heading = 'มูลค่าสินค้าตามเดือน';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $userId = auth()->id();
        
        // ดึงข้อมูลมูลค่าสินค้าใน 6 เดือนล่าสุด
        $months = [];
        $values = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->locale('th')->translatedFormat('M Y');
            $months[] = $monthName;
            
            $value = Product::where('user_id', $userId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('price');
            
            $values[] = round($value, 2);
        }

        return [
            'datasets' => [
                [
                    'label' => 'มูลค่า (บาท)',
                    'data' => $values,
                    'backgroundColor' => [
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                    ],
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'callback' => 'function(value) { return "฿" + value.toLocaleString("th-TH"); }',
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
        ];
    }
}
