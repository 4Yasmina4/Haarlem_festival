<?php
namespace App\ViewModels\History;

use App\Models\Tour;

class HistoryTourScheduleViewModelMapper
{
    /**
     * Zet een Tour om naar een HistoryTourScheduleViewModel
     * @param Tour $tour
     * @return HistoryTourScheduleViewModel
     */
    public function mapToHistoryTourScheduleViewModel(Tour $tour): HistoryTourScheduleViewModel
    {
        return new HistoryTourScheduleViewModel($tour);
    }
}