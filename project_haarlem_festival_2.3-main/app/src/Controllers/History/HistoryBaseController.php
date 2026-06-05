<?php
namespace App\Controllers\History;

use App\Controllers\BaseController;
use App\Services\Tour\ITourService;

use DateTime;

class HistoryBaseController extends BaseController
{
    protected ITourService $tourService;

    public function __construct(ITourService $tourService)
    {
        $this->tourService = $tourService;
    }

    // Tours ophalen voor het laatste weekend van juli
    protected function getToursLastWeekendOfJuly(): array 
    {
        $startDate = new DateTime('2026-07-23');
        $endDate = new DateTime('2026-07-26');
        
        return $this->tourService->getToursByDateRange($startDate, $endDate);
    }
}