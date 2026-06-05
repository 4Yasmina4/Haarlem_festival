<?php
namespace App\Models;

use App\Enums\TicketType;
use App\Enums\TicketStatus;
use DateTime;
use App\Models\Session;

class Ticket
{
    private ?int $ticketId;
    private ?int $orderId;
    private int $customerId;
    private int $sessionId;
    private ?Session $session;
    private TicketType $ticketType;
    private ?string $qrCode;
    private float $price;
    private TicketStatus $ticketStatus;
    private ?int $capacity;
    private ?DateTime $scannedAt;

    public function __construct(
        ?int $ticketId,
        ?int $orderId,
        int $customerId,
        int $sessionId,
        TicketType $ticketType,
        ?string $qrCode,
        float $price,
        TicketStatus $ticketStatus,
        ?int $capacity,
        ?DateTime $scannedAt = null,
    ) {
        $this->ticketId = $ticketId;
        $this->orderId = $orderId;
        $this->customerId = $customerId;
        $this->sessionId = $sessionId;
        $this->ticketType = $ticketType;
        $this->qrCode = $qrCode ?? null;
        $this->price = $price;
        $this->ticketStatus = $ticketStatus;
        $this->capacity = $capacity;
        $this->scannedAt = $scannedAt;
    }

    // Getters
    public function getTicketId(): ?int 
    {
        return $this->ticketId;
    }

    public function getOrderId(): ?int 
    {
        return $this->orderId;
    }

    public function getCustomerId(): int 
    {
        return $this->customerId;
    }

    public function getSessionId(): int {
        return $this->sessionId;
    }
    public function getSession(): Session{
        return $this->session;
    }
    public function setSession(Session $session){
        $this->session = $session;
    }
    
    public function getQrCode(): ?string 
    {
        return $this->qrCode;
    }
    

    public function getTicketType(): TicketType 
    {
        return $this->ticketType;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getTicketStatus(): TicketStatus 
    {
        return $this->ticketStatus;
    }

    public function setTicketStatus(TicketStatus $ticketStatus): void 
    {
        $this->ticketStatus = $ticketStatus;
    }

    public function getCapacity(): int 
    {
        return $this->capacity;
    }

    public function getScannedAt(): ?DateTime {
        return $this->scannedAt;
    }
    
}