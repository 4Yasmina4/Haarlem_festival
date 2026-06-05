<?php

namespace App\Repositories\JazzActDetail;

use App\Models\JazzActDetail;
use App\Framework\Repository;
use PDO;

class JazzActDetailRepository extends Repository implements IJazzActDetailRepository
{
    public function getBySessionId(int $sessionId): ?JazzActDetail
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM `JazzActDetail` WHERE sessionId = :sessionId"
        );
        $stmt->execute(['sessionId' => $sessionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToModel($row);
    }

    private function mapRowToModel(array $row): JazzActDetail
    {
        return new JazzActDetail(
            $row['jazzActDetailId'],
            $row['sessionId'],
            $row['websiteLink'] ?? null,
            $row['facebookLink'] ?? null,
            $row['spotifyLink'] ?? null
        );
    }
}