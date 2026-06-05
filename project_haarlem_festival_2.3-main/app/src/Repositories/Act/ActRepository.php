<?php

namespace App\Repositories\Act;

use App\Models\Act;
use App\Framework\Repository;
use App\Repositories\Act\IActRepository;
use PDO;

class ActRepository extends Repository implements IActRepository
{
    public function getBySessionId(int $sessionId): ?Act
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM Acts
            WHERE sessionId = :sessionId
            LIMIT 1
        ");

        $stmt->execute(['sessionId' => $sessionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$row) {
            return null;
        }

        return $this->mapRowToAct($row);
    }

    public function getBySessionIds(array $sessionIds): array
    {
        if (empty($sessionIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($sessionIds), '?'));

        $stmt = $this->connection->prepare("
            SELECT * FROM Acts
            WHERE sessionId IN ($placeholders)
        ");

        $stmt->execute($sessionIds);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $acts = [];
        foreach ($rows as $row) {
            $act = $this->mapRowToAct($row);
            $acts[$act->getSessionId()] = $act;
        }

        return $acts;
    }

    public function getById(int $actId): ?Act
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM Acts WHERE act_id = :actId"
        );

        $stmt->execute(['actId' => $actId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToAct($row);
    }

    private function mapRowToAct(array $row): Act
    {
        return new Act(
            $row['act_id'],
            $row['sessionId'],
            $row['language'],
            $row['age_category']
        );
    }
}
