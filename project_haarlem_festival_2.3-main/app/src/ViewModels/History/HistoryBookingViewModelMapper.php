<?php
namespace App\ViewModels\History;

use App\Models\Tour;
use App\Models\Monument;

class HistoryBookingViewModelMapper
{
    /**
     * Zet een array van Tours en een Monumenten om naar een HistoryBookingViewModel
     * @param Tour[] $tours
     * @param Monument[] $monuments
     * @return HistoryBookingViewModel
     */
    public function mapToHistoryBookingViewModel(array $tours, array $monuments): HistoryBookingViewModel
    {
        return new HistoryBookingViewModel($tours, $monuments);
    }
}