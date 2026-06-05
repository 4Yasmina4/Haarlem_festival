<?php
namespace App\Services\EventLocation;

use App\Repositories\EventLocation\IEventLocationRepository;
use App\Services\EventLocation\IEventLocationService;
use App\Models\EventLocation;

class EventLocationService implements IEventLocationService
{
    private IEventLocationRepository $eventLocationRepository;

    public function __construct(IEventLocationRepository $eventLocationRepository) 
    {
        $this->eventLocationRepository = $eventLocationRepository;
    }

    // Alle locaties ophalen per event op basis van de $eventId
    public function getLocationsByEventId(int $eventId): array
    {
        return $this->eventLocationRepository->getLocationsByEventId($eventId);
    }
}