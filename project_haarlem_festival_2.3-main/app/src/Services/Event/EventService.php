<?php
namespace App\Services\Event;

use App\Repositories\Event\IEventRepository;
use App\Services\Event\IEventService;
use App\Models\Event;

class EventService implements IEventService
{
    private IEventRepository $eventRepository;

    public function __construct(IEventRepository $eventRepository) 
    {
        $this->eventRepository = $eventRepository;
    }

    // Event ophalen op basis van $eventId
    public function getEventByEventId(int $eventId): ?Event
    {
        return $this->eventRepository->getByEventId($eventId);
    }
}