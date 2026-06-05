<?php
namespace App\Repositories\Ticket;

use App\Models\Ticket;

interface ITicketRepository
{
    // Methode die één ticket ophaalt op basis van het ticketId
    public function getTicketByTicketId(int $ticketId): ?Ticket;

    public function getTicketsByCustomerId(int $customerId): array;
    
    // Methode die alle tickets ophaalt
    public function getAllTickets(): array;   
    public function createTicket(Ticket $ticket): ?int;

    public function getTicketsByOrderId(int $orderId);
    public function getTicketsAndSessionsByOrderId(int $orderId);
    public function getTicketByQRCode(string $qrCode): ?Ticket;
    public function updateTicket(Ticket $ticket): void;
    public function createTickets(int $orderId, array $tickets): void;
    public function addTicketsToOrder(int $orderId, array $tickets);
    public function getPaidTicketsByCustomerId(int $customerId): array;
}