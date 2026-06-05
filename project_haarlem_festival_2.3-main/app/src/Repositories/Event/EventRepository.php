<?php
namespace App\Repositories\Event;

use App\Models\Event;
use App\Enums\EventType;
use App\Enums\TicketType;
use App\Repositories\Event\IEventRepository;
use App\Framework\Repository;
use PDO;

class EventRepository extends Repository implements IEventRepository
{
    // Event ophalen op basis van $eventId
    public function getByEventId(int $eventId): ?Event
    {
        // SQL-query dat een event ophaalt op basis van eventId
        $stmt = $this->connection->prepare("SELECT * FROM Event WHERE eventId = :eventId");
        
        $stmt->execute(['eventId' => $eventId]);

        // Opgehaalde database rij omzetten naar een associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Geen event gevonden
        if (!$row)
        {
            return null;
        }

        return $this->mapRowToEvent($row);
    }

    public function getByEventType(EventType $eventType): ?Event
    {
        $stmt = $this->connection->prepare("SELECT * FROM Event WHERE eventType = :eventType");
        
        $stmt->execute(['eventType' => $eventType->value]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapRowToEvent($row) : null;
    }

    // Helpermethodes //
    // Database rij omzetten naar een Event-object
    private function mapRowToEvent(array $row): Event 
    {
        return new Event(
            (int)$row['eventId'],
            isset($row['eventInformationId']) ? (int)$row['eventInformationId'] : null,
            $row['eventName'],
            EventType::from($row['eventType']),
            TicketType::from($row['ticketType']),
            isset($row['price']) ? (float)$row['price'] : null,
            $row['featuredImageUrl'] ?? null,
            isset($row['dayPassPrice']) ? (float)$row['dayPassPrice'] : null,
            isset($row['allAccessPrice']) ? (float)$row['allAccessPrice'] : null,
            $row['eventLocationMapUrl'] ?? null,
            $row['eventDescription'],
        );
    }
}