<?php
namespace App\Services\Ticket;

use App\Models\Ticket;

interface ITicketService{
    // Ticket aanmaken
    public function createTicket(Ticket $ticket): ?int;
}