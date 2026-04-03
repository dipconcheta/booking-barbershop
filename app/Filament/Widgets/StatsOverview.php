<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\transactions;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class StatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;
    protected function getStats(): array
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? now();

        $query = transactions::query()
            ->when($startDate, fn ($q) => $q->whereDate('bookingDate', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('bookingDate', '<=', $endDate));

            $totalBooking = (clone $query)->count();
        $totalSelesai = (clone $query)->where('status', 'Done')->count();
        $totalRevenue = (clone $query)->where('status', 'Done')->sum('totalPrice');
        return [
            Stat::make('Total Booking', $totalBooking)
                ->description('Total Booking')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),

            Stat::make('Total Selesai', $totalSelesai)
                ->description('Total Transaksi Selesai')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('Total Revenue', 'IDR ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Total Revenue')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        
        ];
    }
}
