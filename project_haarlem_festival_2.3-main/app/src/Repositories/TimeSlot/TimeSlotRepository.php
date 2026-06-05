<?php
namespace App\Repositories\TimeSlot;

use App\Framework\Repository;
use App\Models\TimeSlot;
use App\Repositories\TimeSlot\ITimeSlotRepository;
use PDO;
use DateTime;

class TimeSlotRepository extends Repository implements ITimeSlotRepository
{
    // Één specifieke tijdslot ophalen
    public function getTimeSlotByTimeSlotId(int $timeSlotId): ?TimeSlot
    {
        // SQL-query dat 1 tijdslot ophaalt
        $stmt = $this->connection->prepare("SELECT * FROM TimeSlot WHERE timeslot_id = :timeslot_id");
        
        $stmt->execute(['timeslot_id' => $timeSlotId]);

        // 1 rij ophalen als associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Geen tijdslot gevonden
        if (!$row)
        {
            return null;
        }

        // Opgehaalde database rij omzetten naar een TimeSlot-object
        return $this->mapRowToTimeSlotObject($row);        
    }

    // Helpermethodes //
    // Helpermethode die een database rij omzet naar een TimeSlot-object
    private function mapRowToTimeSlotObject(array $row): TimeSlot 
    {
        return new TimeSlot(
            (int)$row['timeslot_id'],
            new DateTime($row['start_time']),
            new DateTime($row['end_time'])
        );
    }
}