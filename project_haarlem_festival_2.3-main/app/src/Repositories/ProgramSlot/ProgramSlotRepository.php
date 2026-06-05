<?php
namespace App\Repositories\ProgramSlot;

use App\Framework\Repository;
use App\Models\ProgramSlot;
use App\Repositories\ProgramSlot\IProgramSlotRepository;
use PDO;

class ProgramSlotRepository extends Repository implements IProgramSlotRepository
{

    // Alle program slots ophalen
    public function getAllProgramSlots(): array
    {
        // SQL-query voorbereiden en uitvoeren
        $stmt = $this->connection->prepare("SELECT * FROM ProgramSlot 
                                            ORDER BY date ASC, event_id ASC, start_time ASC");
        $stmt->execute();
       
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Array om programslots-objecten in op te slaan
        $programslots = [];

        // Elk database rij wordt omgezet naar een programslots-object en toegevoegd aan lijst
        foreach ($rows as $row)
        {
            $programslots[] = $this->mapRowToProgramSlotObject($row);
        }

        return $programslots;
    }

    // Helpermethodes //
    // Helpermethode die een database rij omzet naar een ProgramSlot-object
    private function mapRowToProgramSlotObject(array $row): ProgramSlot 
    {
        return new ProgramSlot(
            (int)$row['program_slot_id'],
            (int)$row['event_id'],
            $row['date'],
            $row['start_time'],
            $row['end_time'],
            $row['description'],
            $row['label']
        );
    }
}