<?php
namespace App\Models;

use DateTime;

class EventInformation
{
    private int $eventInformationId;
    private string $name;
    private string $description;
    private string $location;
    private DateTime $startDate;
    private DateTime $endDate;
    private string $featuredImageUrl;

    public function __construct(
        int $eventInformationId,
        string $name,
        string $description,
        string $location,
        DateTime $startDate,
        DateTime $endDate,
        string $featuredImageUrl
    ) {
        $this->eventInformationId = $eventInformationId;
        $this->name               = $name;
        $this->description        = $description;
        $this->location           = $location;
        $this->startDate          = $startDate;
        $this->endDate            = $endDate;
        $this->featuredImageUrl   = $featuredImageUrl;
    }

    public function getEventInformationId(): int { return $this->eventInformationId; }
    public function getName(): string { return $this->name; }
    public function getDescription(): string { return $this->description; }
    public function getLocation(): string { return $this->location; }
    public function getStartDate(): DateTime { return $this->startDate; }
    public function getEndDate(): DateTime { return $this->endDate; }
    public function getFeaturedImageUrl(): string { return $this->featuredImageUrl; }
}