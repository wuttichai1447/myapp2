<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class ProductChartWidget extends ChartWidget
{
    protected ?string $heading = 'จำนวนสินค้าที่เพิ่มในแต่ละเดือน';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $userId = auth()->id();
        
        // ดึงข้อมูลสินค้าใน 6 เดือนล่าสุด
        $months = [];
        $productCounts = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->locale('th')->translatedFormat('M Y');
            $months[] = $monthName;
            
            $count = Product::where('user_id', $userId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            
            $productCounts[] = $count;
        }

        return [
            'datasets' => [
                [
                    'label' => 'จำนวนสินค้า',
                    'data' => $productCounts,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 2,
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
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
