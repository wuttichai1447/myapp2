<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $userId = auth()->id();
        
        // จำนวนสินค้าทั้งหมด
        $totalProducts = Product::where('user_id', $userId)->count();
        
        // จำนวนสินค้าที่เปิดใช้งาน
        $activeProducts = Product::where('user_id', $userId)
            ->where('is_active', true)
            ->count();
        
        // จำนวนสินค้าที่ปิดใช้งาน
        $inactiveProducts = Product::where('user_id', $userId)
            ->where('is_active', false)
            ->count();
        
        // ราคารวมของสินค้าทั้งหมด
        $totalValue = Product::where('user_id', $userId)->sum('price');
        
        // สินค้าที่สต็อกต่ำ (น้อยกว่า 10)
        $lowStockCount = Product::where('user_id', $userId)
            ->where('stock', '<', 10)
            ->where('stock', '>', 0)
            ->count();
        
        // สินค้าที่หมดสต็อก
        $outOfStockCount = Product::where('user_id', $userId)
            ->where('stock', 0)
            ->count();

        return [
            Stat::make('สินค้าทั้งหมด', $totalProducts)
                ->description('รายการทั้งหมด')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('primary'),
            
            Stat::make('เปิดใช้งาน', $activeProducts)
                ->description('สินค้าที่เปิดใช้งาน')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
            
            Stat::make('ปิดใช้งาน', $inactiveProducts)
                ->description('สินค้าที่ปิดใช้งาน')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger'),
            
            Stat::make('มูลค่ารวม', '฿' . number_format($totalValue, 2))
                ->description('มูลค่ารวมของสินค้าทั้งหมด')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('warning'),
            
            Stat::make('สต็อกต่ำ', $lowStockCount)
                ->description('สินค้าที่สต็อกต่ำกว่า 10 ชิ้น')
                ->descriptionIcon('heroicon-o-exclamation-triangle')
                ->color('warning'),
            
            Stat::make('หมดสต็อก', $outOfStockCount)
                ->description('สินค้าที่หมดสต็อก')
                ->descriptionIcon('heroicon-o-x-mark')
                ->color('danger'),
        ];
    }
}
