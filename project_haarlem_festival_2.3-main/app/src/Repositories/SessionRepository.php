<?php

namespace App\Repositories;

use App\Models\Session;
use App\Framework\Repository;
use PDO;
use DateTime;

class SessionRepository extends Repository implements ISessionRepository
{
    public function GetByEventId(int $eventId): array{
        $stmt = $this->connection->prepare(
            "SELECT * FROM `Session` WHERE eventId = :eventId"
        );

        $stmt->execute(['eventId' => $eventId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $sessions = [];

        foreach($rows as $row){
            $sessions[] = $this->mapRowToModel($row);
        }

        return $sessions;
    }

    private function mapRowToModel(array $row): Session
    {
        return new Session(
            (int)$row['sessionId'],
            $row['sessionName'],
            $row['description'] ?? '',
            new DateTime($row['startTime']),
            new DateTime($row['endTime']),
            $row['location'],
            (float)$row['price'],
            (int)$row['capacity'],
            (int)$row['eventId']
        );
    }

    public function Edit(Session $session): bool
    {
        $data = $session->toArray();

        $sql = "UPDATE `Session`
                SET sessionName = :sessionName,
                    description = :description,
                    startTime = :startTime,
                    endTime = :endTime,
                    location = :location,
                    price = :price,
                    capacity = :capacity,
                    eventId = :eventId
                WHERE sessionId = :sessionId";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute($data);
    }

    public function Create(Session $session): int
    {
        $data = $session->toArray();
        unset($data['sessionId']); 

        $sql = "INSERT INTO `Session`
                (sessionName, description, startTime, endTime, location, price, capacity, eventId)
                VALUES
                (:sessionName, :description, :startTime, :endTime, :location, :price, :capacity, :eventId)";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($data);

        return $this->connection->lastInsertId();
    }

    public function getById(int $id): ?Session
    {
        $sql = "SELECT * FROM `Session` WHERE sessionId = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToModel($row);
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM `Session`";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $sessions = [];
        foreach ($rows as $row) {
            $sessions[] = $this->mapRowToModel($row);
        }

        return $sessions;
    }

    public function getAllSessionsWithEventNames(): array{
        $stmt = $this->connection->prepare("
            SELECT 
                s.*,
                e.eventName
            FROM `Session` s
            JOIN Event e ON s.eventId = e.eventId
        ");

        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $sessions = [];
        foreach ($results as $row) {
            $session = $this->mapRowToModel($row);
            $session->setEventName($row['eventName']);

            $sessions[] = $session;
        }

        return $sessions;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM `Session` WHERE sessionId = :id";
        $stmt = $this->connection->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getSessionsByName(string $name): array 
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM Session WHERE sessionName = :name"
        );
        $stmt->execute(['name' => $name]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $sessions = [];
        foreach ($rows as $row) {
            $sessions[] = $this->mapRowToModel($row);
        }

        return $sessions;
    }


    public function getSessionByDateTimeAndLanguage(string $date, string $time, string $language): ?Session
    {
        // SQL-query die een sessie ophaalt op basis van datum, tijd en taal
        $stmt = $this->connection->prepare("SELECT * FROM `Session` WHERE eventId = 3 AND DATE(startTime) = :date
                                           AND TIME(startTime) = :time AND description LIKE :language");
                    
        $stmt->execute(['date' => $date, 'time' => $time . ':00', 'language' => '%' . $language . '%']);
        
        // 1 rij ophalen als associatieve array 
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Geen sessie gevonden
        if (!$row)
        {
            return null;
        }

        return $this->mapRowToModel($row);
    }
}