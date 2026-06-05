<?php
namespace App\ViewModels\History;

class HistoryTourScheduleCardViewModel 
{
    private HistoryTourScheduleViewModel $historyTourScheduleViewModel;
    private int $availableTours;

    public function __construct(HistoryTourScheduleViewModel $historyTourScheduleViewModel, int $availableTours)
    {
        $this->historyTourScheduleViewModel = $historyTourScheduleViewModel;
        $this->availableTours = $availableTours;
    }

    // Getters
    public function getHistoryTourScheduleViewModel(): HistoryTourScheduleViewModel
    {
        return $this->historyTourScheduleViewModel;
    }

    public function getAvailableTours(): int 
    {
        return $this->availableTours;
    }
}