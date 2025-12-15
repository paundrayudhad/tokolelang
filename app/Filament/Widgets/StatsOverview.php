<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', Product::count())
                ->description('Semua produk')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Produk Aktif', Product::where('is_active', true)->where('is_sold', false)->count())
                ->description('Tersedia untuk lelang')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Produk Terjual', Product::where('is_sold', true)->count())
                ->description('Sudah terjual')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),

            Stat::make('Total Kategori', Category::where('is_active', true)->count())
                ->description('Kategori aktif')
                ->descriptionIcon('heroicon-m-tag')
                ->color('warning'),
        ];
    }
}
