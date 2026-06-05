<?php

namespace App\Services\TicketScanner;

use App\Models\Session;
use App\Models\Ticket;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Repositories\SessionRepository;
use App\Repositories\ISessionRepository;

class TicketScannerService implements ITicketScannerService
{
    private ITicketRepository $ticketRepository;
    private ISessionRepository $sessionRepository;
    public function __construct()
    {
        $this->ticketRepository = new TicketRepository();
        $this->sessionRepository = new SessionRepository();
    }

    public function scanTicket(string $qrCode): ?Ticket{
        $ticket = $this->ticketRepository->getTicketByQRCode($qrCode);
        return $ticket;
    }

    public function markTicketAsUsed(int $ticketId): void
    {
        $ticket = $this->ticketRepository->getTicketByTicketId($ticketId);
        if ($ticket) {
            $ticket->setTicketStatus(\App\Enums\TicketStatus::Used);
            $this->ticketRepository->updateTicket($ticket);
        }
    }
}