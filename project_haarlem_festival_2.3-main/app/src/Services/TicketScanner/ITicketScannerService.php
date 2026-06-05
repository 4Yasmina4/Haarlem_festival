<?php

namespace App\Services\TicketScanner;

use App\Models\Session;
use App\Models\Ticket;

interface ITicketScannerService
{
    public function scanTicket(string $qrCode): ?Ticket;
    public function markTicketAsUsed(int $ticketId): void;
}