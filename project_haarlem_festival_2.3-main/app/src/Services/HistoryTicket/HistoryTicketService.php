<?php
namespace App\Services\HistoryTicket;

use App\Models\Ticket;
use App\Enums\TicketType;
use App\Enums\TicketStatus;
use App\Services\Ticket\ITicketService;

class HistoryTicketService implements IHistoryTicketService
{
    private ITicketService $ticketService;

    public function __construct(ITicketService $ticketService) 
    {
        $this->ticketService = $ticketService;
    }

    // Ticket aanmaken voor history event
    public function createHistoryTicket(int $sessionId, TicketType $ticketType, float $price): ?int
    {
        // Nieuwe ticket aanmaken 
        $ticket = $this->createTicketObject($sessionId, $ticketType, $price);

        // Ticket opslaan en ticketId teruggeven
        return $this->ticketService->createTicket($ticket);
    }

    // Helpermethodes //
    // Helpermethode die een nieuw Ticket-object maakt
    private function createTicketObject(int $sessionId, TicketType $ticketType, float $price): Ticket
    {
        // Controleren of de gebruiker ingelogd is 
        $customerId = 0;
        if (isset($_SESSION['user_id']))
        {
            $customerId = (int)$_SESSION['user_id'];
        }

        return new Ticket(
            null,
            0,
            $customerId,
            $sessionId,
            $ticketType,
            '',
            $price,
            TicketStatus::Valid,
            1
        );
    }
}