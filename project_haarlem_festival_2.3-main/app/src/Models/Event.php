<?php
namespace App\Models;

use App\Enums\EventType;
use App\Enums\TicketType;

class Event
{
    private ?int $eventId;
    private ?int $eventInformationId;
    private string $eventName;
    private EventType $eventType;
    private TicketType $ticketType;
    private ?float $price;
    private ?string $featuredImageUrl;
    private ?float $dayPassPrice;
    private ?float $allAccessPrice;
    private ?string $eventLocationMapUrl;
    private string $eventDescription;

    public function __construct(?int $eventId, ?int $eventInformationId, string $eventName, EventType $eventType, TicketType $ticketType, ?float $price,
                                ?string $featuredImageUrl, ?float $dayPassPrice, ?float $allAccessPrice, ?string $eventLocationMapUrl, string $eventDescription) 
    {
        $this->eventId = $eventId;
        $this->eventInformationId = $eventInformationId;
        $this->eventName = $eventName;
        $this->eventType = $eventType;
        $this->ticketType = $ticketType;
        $this->price = $price;
        $this->featuredImageUrl = $featuredImageUrl;
        $this->dayPassPrice = $dayPassPrice;
        $this->allAccessPrice = $allAccessPrice;
        $this->eventLocationMapUrl = $eventLocationMapUrl;
        $this->eventDescription = $eventDescription;
    }

    // Getters
    public function getEventId(): ?int 
    {
        return $this->eventId;
    }

    public function getEventInformationId(): ?int 
    {
        return $this->eventInformationId;
    }

    public function getEventName(): string 
    {
        return $this->eventName;
    }

    public function getEventType(): EventType 
    {
        return $this->eventType;
    }  

    public function getTicketType(): TicketType 
    { 
        return $this->ticketType; 
    }
           
    public function getPrice(): ?float 
    {
        return $this->price;
    }

    public function getFeaturedImageUrl(): ?string 
    {
        return $this->featuredImageUrl;
    }

    public function getDayPassPrice(): ?float 
    {
        return $this->dayPassPrice;
    }

    public function getAllAccessPrice(): ?float 
    {
        return $this->allAccessPrice;
    }

    public function getEventLocationMapUrl(): ?string 
    {
        return $this->eventLocationMapUrl;
    }

    public function getEventDescription(): string 
    {
        return $this->eventDescription;
    }
}