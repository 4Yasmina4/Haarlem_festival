<?php
namespace App\Repositories\EventLocation;

use App\Models\EventLocation;

interface IEventLocationRepository
{
    // Alle locaties ophalen per event op basis van de $eventId
    public function getLocationsByEventId(int $eventId): array;
}