<?php
namespace App\ViewModels\History;

use App\Models\Tour;

class HistoryTicketViewModelMapper
{
    /**
     * Zet een array van Tours om naar een HistoryTicketViewModel
     * @param Tour[] $tours
     * @return HistoryTicketViewModel
     */
    public function mapToHistoryTicketViewModel(array $tours): HistoryTicketViewModel
    {
        return new HistoryTicketViewModel($tours);
    }
}