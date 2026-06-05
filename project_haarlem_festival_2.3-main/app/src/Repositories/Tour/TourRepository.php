<?php
namespace App\Repositories\Tour;

use App\Framework\Repository;
use App\Models\Tour;
use App\Repositories\Tour\ITourRepository;
use App\Services\TourLanguage\ITourLanguageService;
use App\Services\Guide\IGuideService;
use App\Services\TimeSlot\ITimeSlotService;

use PDO;
use DateTime;

class TourRepository extends Repository implements ITourRepository
{
    private ITourLanguageService $tourLanguageService;
    private IGuideService $guideService;
    private ITimeSlotService $timeSlotService;

    public function __construct(ITourLanguageService $tourLanguageService, IGuideService $guideService, ITimeSlotService $timeSlotService)
    {
        parent::__construct();

        $this->tourLanguageService = $tourLanguageService;
        $this->guideService = $guideService;
        $this->timeSlotService = $timeSlotService;
    }
    
    // Één specifieke tour ophalen
    public function getTourByTourId(int $tourId): ?Tour
    {
        // SQL-query die 1 tour ophaalt
        $stmt = $this->connection->prepare("SELECT * FROM Tour WHERE tour_id = :tour_id");
        
        $stmt->execute(['tour_id' => $tourId]);

        // 1 rij ophalen als associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Geen tour gevonden
        if (!$row)
        {
            return null;
        }

        // Opgehaalde database rij omzetten naar een Tour-object
        return $this->mapRowToTourObject($row);     

    }
    
    // Tours ophalen op basis van de datum
    public function getToursByDate(DateTime $tourdate): array
    {
        // Alle tours ophalen die plaatsvinden op de opgegeven datum
        $stmt = $this->connection->prepare("SELECT * FROM Tour WHERE tour_date = :tour_date");
        
        $stmt->execute(['tour_date' => $tourdate->format('Y-m-d')]);

        // Alle rijen ophalen als associatieve array
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $this->mapRowsToToursObjects($rows);
    }

    // Alle tours ophalen van tussen 2 datums
    public function getToursByDateRange(DateTime $startDate, DateTime $endDate): array
    {
        // Alle tours ophalen die plaatsvinden tussen de opgegeven datums
        $stmt = $this->connection->prepare("SELECT * FROM Tour WHERE tour_date BETWEEN :start AND :end");
        
        $stmt->execute(['start' => $startDate->format('Y-m-d'), 'end' => $endDate->format('Y-m-d')]);

        // Alle rijen ophalen als associatieve array
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $this->mapRowsToToursObjects($rows);
    }

    // Tours ophalen op basis van tijdslot
    public function getToursByTimeSlot(int $timeSlot): array
    {
        // Alle tours ophalen van de opgegeven tijdslot
        $stmt = $this->connection->prepare("SELECT * FROM Tour WHERE timeslot_id = :timeslot_id");
        
        $stmt->execute(['timeslot_id' => $timeSlot]);

        // Alle rijen ophalen als associatieve array
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $this->mapRowsToToursObjects($rows);
    }


    // Helpermethodes //
    // Helpermethode die een database rij omzet naar een Tour-object
    private function mapRowToTourObject(array $row): Tour 
    {
        return new Tour(
            (int)$row['tour_id'],
            new DateTime($row['tour_date']),
            $this->tourLanguageService->getTourLanguageByTourLanguageId((int)$row['tour_language_id']),
            $this->guideService->getGuideByGuideId((int)$row['guide_id']),
            $this->timeSlotService->getTimeSlotByTimeSlotId((int)$row['timeslot_id']),
            (float)$row['regular_price'],
            (float)$row['family_price'],
            (int)$row['seats'],
            $row['restrictions']
        );
    }

    private function mapRowsToToursObjects(array $rows): array 
    {
        if (!$rows)
        {
            return [];
        }

        // Elke rij mappen naar een Tour-object
        $tours = [];
        foreach ($rows as $row)
        {
            $tours[] = $this->mapRowToTourObject($row);
        }     

        return $tours;
    }
}