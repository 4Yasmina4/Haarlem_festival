<?php
namespace App\Repositories\Event;

use App\Models\Event;

interface IEventRepository
{
    public function getByEventId(int $eventId): ?Event;
}   