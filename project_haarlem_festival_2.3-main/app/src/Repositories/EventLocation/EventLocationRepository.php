<?php
namespace App\Repositories\EventLocation;

use App\Framework\Repository;
use App\Models\EventLocation;
use App\Repositories\EventLocation\IEventLocationRepository;
use PDO;

class EventLocationRepository extends Repository implements IEventLocationRepository
{
    // Alle locaties ophalen per event op basis van de $eventId
    public function getLocationsByEventId(int $eventId): array
    {
        // SQL-query die alle locaties ophaalt op basis van het eventId
        $stmt = $this->connection->prepare("SELECT * FROM EventLocation WHERE event_id = :eventId");
        
        // Bovenstaande SQL query uitvoeren en de placeholder ':eventId' vullen met de waarde van $eventId
        $stmt->execute(['eventId' => $eventId]);

        // Alle rijen ophalen als associatieve arrays
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Lege array aanmaken voor de EventLocation-objecten
        $eventLocations = [];

        // Elke rij omzetten naar een EventLocation-object
        foreach ($rows as $row)
        {
            $eventLocations[] = $this->mapRowToEventLocationObject($row);
        }

        // Lijst met EventLocation-objecten teruggeven
        return $eventLocations;
    }

    // Helpermethodes //
    // Helpermethode die een database rij omzet naar een EventLocation-object
    private function mapRowToEventLocationObject(array $row): EventLocation 
    {
        return new EventLocation(
            (int)$row['event_location_id'],
            (int)$row['event_id'],
            $row['event_location_name'],
            $row['event_address']
        );
    }

}