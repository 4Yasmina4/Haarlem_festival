<?php
namespace App\Repositories\EventInformation;

use App\Models\EventInformation;
use App\Repositories\EventInformation\IEventInformationRepository;
use App\Framework\Repository;
use Datetime;
use PDO;

class EventInformationRepository extends Repository implements IEventInformationRepository
{
    public function getById(int $eventInformationId): ?EventInformation
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM `EventInformation` WHERE eventInformationId = :eventInformationId"
        );

        $stmt->execute(['eventInformationId' => $eventInformationId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToEventInformation($row);
    }

    private function mapRowToEventInformation(array $row): EventInformation
    {
        return new EventInformation(
            $row['eventInformationId'],
            $row['name'],
            $row['description'],
            $row['location'],
            new DateTime($row['startDate']),
            new DateTime($row['endDate']),
            $row['featuredImageUrl']
        );
    }
}