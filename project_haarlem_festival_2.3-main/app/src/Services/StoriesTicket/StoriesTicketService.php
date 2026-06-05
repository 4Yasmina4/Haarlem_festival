<?php

namespace App\Services\StoriesTicket;

use App\Models\Ticket;
use App\Enums\TicketType;
use App\Enums\TicketStatus;
use App\Repositories\Ticket\ITicketRepository;

class StoriesTicketService implements IStoriesTicketService
{
    private ITicketRepository $ticketRepository;

    public function __construct(ITicketRepository $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    // Maakt ticket voor stories aan
    public function createStoriesTicket(int $sessionId, float $price, ?int $customerId): ?int
    {
        // Als een gebruiker niet is ingelogd is 0 de standaardwaarde
        $customerId = 0;
        if (isset($_SESSION['user_id'])) {
            $customerId = (int)$_SESSION['user_id'];
        }

        $ticket = new Ticket(
        null,
        0,
        $customerId,
        $sessionId,
        TicketType::Stories,
        null,
        $price,
        TicketStatus::Valid,
        1,
        null
        );

        return $this->ticketRepository->createTicket($ticket);
    }
}
