<?php
namespace App\Models;

class EventLocation
{
    private ?int $eventLocationId;
    private int $eventId;
    private string $eventLocationName;
    private string $eventAddress;

    public function __construct(?int $eventLocationId, int $eventId, string $eventLocationName, string $eventAddress)
    {
        $this->eventLocationId = $eventLocationId;   
        $this->eventId = $eventId;   
        $this->eventLocationName = $eventLocationName;   
        $this->eventAddress = $eventAddress;   
    }

    // Getters
    public function getEventLocationid(): ?int 
    {
        return $this->eventLocationId;
    }

    public function getEventId(): int 
    {
        return $this->eventId;
    }

    public function getEventLocationName(): string 
    {
        return $this->eventLocationName;
    }

    public function getEventAddress(): string 
    {
        return $this->eventAddress;
    }
}