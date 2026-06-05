<?php
namespace App\Services\EventLocation;

interface IEventLocationService{
    // Alle locaties ophalen per event op basis van de $eventId
    public function getLocationsByEventId(int $eventId): array;
}