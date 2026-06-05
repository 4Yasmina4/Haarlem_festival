<?php
namespace App\Services\Ticket;

use App\Models\Ticket;
use App\Repositories\Ticket\ITicketRepository;

class TicketService implements ITicketService
{
    private ITicketRepository $ticketRepository;

    public function __construct(ITicketRepository $ticketRepository) 
    {
        $this->ticketRepository = $ticketRepository;
    }

    // Ticket aanmaken
    public function createTicket(Ticket $ticket): ?int
    {
        return $this->ticketRepository->createTicket($ticket);
    }
}