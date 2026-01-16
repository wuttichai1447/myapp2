<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class ProductStockChartWidget extends ChartWidget
{
    protected ?string $heading = 'สถานะสต็อกสินค้า';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $userId = auth()->id();
        
        // นับสินค้าตามสถานะสต็อก
        $inStock = Product::where('user_id', $userId)
            ->where('stock', '>', 10)
            ->count();
        
        $lowStock = Product::where('user_id', $userId)
            ->where('stock', '>', 0)
            ->where('stock', '<=', 10)
            ->count();
        
        $outOfStock = Product::where('user_id', $userId)
            ->where('stock', 0)
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'จำนวนสินค้า',
                    'data' => [$inStock, $lowStock, $outOfStock],
                    'backgroundColor' => [
                        'rgba(34, 197, 94, 0.8)',   // เขียว - สต็อกปกติ
                        'rgba(245, 158, 11, 0.8)',  // เหลือง - สต็อกต่ำ
                        'rgba(239, 68, 68, 0.8)',   // แดง - หมดสต็อก
                    ],
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['สต็อกปกติ (>10)', 'สต็อกต่ำ (1-10)', 'หมดสต็อก (0)'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
