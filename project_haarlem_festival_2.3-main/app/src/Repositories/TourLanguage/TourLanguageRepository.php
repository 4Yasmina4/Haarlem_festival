<?php
namespace App\Repositories\TourLanguage;

use App\Framework\Repository;
use App\Models\TourLanguage;
use App\Repositories\TourLanguage\ITourLanguageRepository;
use PDO;

class TourLanguageRepository extends Repository implements ITourLanguageRepository
{
    // Één specifieke taal ophalen voor de tour
    public function getTourLanguageByTourLanguageId(int $tourLanguageId): ?TourLanguage
    {
        // SQL-query dat tour taal ophaalt
        $stmt = $this->connection->prepare("SELECT * FROM TourLanguage WHERE tour_language_id = :tour_language_id");
        
        $stmt->execute(['tour_language_id' => $tourLanguageId]);

        // 1 rij ophalen als associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Geen tour taal gevonden
        if (!$row)
        {
            return null;
        }

        // Opgehaalde database rij omzetten naar een TourLanguage-object
        return $this->mapRowToTourLanguageObject($row);        
    }

    // Helpermethodes //
    // Helpermethode die een database rij omzet naar een TourLanguage-object
    private function mapRowToTourLanguageObject(array $row): TourLanguage
    {
        return new TourLanguage(
            (int)$row['tour_language_id'],
            $row['tour_language_name']
        );
    }
}