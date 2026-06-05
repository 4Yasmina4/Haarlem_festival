<?php
namespace App\Repositories\Guide;

use App\Framework\Repository;
use App\Models\Guide;
use App\Repositories\Guide\IGuideRepository;
use PDO;

class GuideRepository extends Repository implements IGuideRepository
{
    // Één specifieke gids ophalen
    public function getGuideByGuideId(int $guideId): ?Guide
    {
        // SQL-query dat 1 gids ophaalt
        $stmt = $this->connection->prepare("SELECT * FROM Guide WHERE guide_id = :guide_id");
        
        $stmt->execute(['guide_id' => $guideId]);

        // 1 rij ophalen als associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Geen gids gevonden
        if (!$row)
        {
            return null;
        }

        // Opgehaalde database rij omzetten naar een Guide-object
        return $this->mapRowToGuideObject($row);        
    }

    // Helpermethodes //
    // Helpermethode die een database rij omzet naar een Guide-object
    private function mapRowToGuideObject(array $row): Guide 
    {
        return new Guide(
            (int)$row['guide_id'],
            $row['guide_name']
        );
    }
}