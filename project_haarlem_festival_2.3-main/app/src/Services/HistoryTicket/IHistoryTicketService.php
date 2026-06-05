<?php
namespace App\Services\HistoryTicket;

use App\Models\Ticket;
use App\Enums\TicketType;

interface IHistoryTicketService{
    // Ticket aanmaken voor history event
    public function createHistoryTicket(int $sessionId, TicketType $ticketType, float $price): ?int;
}