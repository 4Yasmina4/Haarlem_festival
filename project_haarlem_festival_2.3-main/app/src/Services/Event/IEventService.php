<?php
namespace App\Services\Event;

use App\Models\Event;

interface IEventService{
    // Event ophalen op basis van $eventId
    public function getEventByEventId(int $eventId): ?Event;
}