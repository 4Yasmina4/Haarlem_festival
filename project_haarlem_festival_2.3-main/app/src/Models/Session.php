<?php

namespace App\Models;
use DateTime;

class Session implements \JsonSerializable
{
    private int $sessionId;
    private string $sessionName;
    private string $description;
    private DateTime $startTime;
    private DateTime $endTime;
    private string $location;
    private float $price;
    private int $capacity;
    private int $eventId;
    private string $eventName;

    public function __construct(
        int $sessionId,
        string $sessionName,
        string $description,
        DateTime $startTime,
        DateTime $endTime,
        string $location,
        float $price,
        int $capacity,
        int $eventId
    ) {
        $this->sessionId = $sessionId;
        $this->sessionName = $sessionName;
        $this->description = $description;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->location = $location;
        $this->price = $price;
        $this->capacity = $capacity;
        $this->eventId = $eventId;
    }

    public function getSessionId(): int { return $this->sessionId; }
    public function getSessionName(): string { return $this->sessionName; }
    public function getDescription(): string { return $this->description; }
    public function getStartTime(): DateTime { return $this->startTime; }
    public function getEndTime(): DateTime { return $this->endTime; }
    public function getLocation(): string { return $this->location; }
    public function getPrice(): float { return $this->price; }
    public function getCapacity(): int { return $this->capacity; }
    public function getEventId(): int { return $this->eventId; }
    public function getEventName(): string {return $this->eventName; }

    public function setEventName(string $eventName) {$this->eventName = $eventName; }

    public function jsonSerialize(): mixed
    {
        return [
            'sessionId' => $this->sessionId,
            'sessionName' => $this->sessionName,
            'description' => $this->description,
            'startTime' => $this->startTime->format('Y-m-d H:i:s'),
            'endTime' => $this->endTime->format('Y-m-d H:i:s'),
            'location' => $this->location,
            'price' => $this->price,
            'capacity' => $this->capacity,
            'eventId' => $this->eventId
        ];
    }

    public function toArray(): array
    {
        return [
            'sessionId' => $this->sessionId,
            'sessionName' => $this->sessionName,
            'description' => $this->description,
            'startTime' => $this->startTime->format('Y-m-d H:i:s'),
            'endTime' => $this->endTime->format('Y-m-d H:i:s'),
            'location' => $this->location,
            'price' => $this->price,
            'capacity' => $this->capacity,
            'eventId' => $this->eventId
        ];
    }
}