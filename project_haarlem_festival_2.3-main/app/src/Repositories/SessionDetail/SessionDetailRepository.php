<?php

namespace App\Repositories\SessionDetail;

use App\Framework\Repository;
use App\Models\SessionDetail;
use PDO;

class SessionDetailRepository extends Repository implements ISessionDetailRepository
{
    public function getBySessionId(int $sessionId): ?SessionDetail
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM SessionDetail
            WHERE session_id = :sessionId
        ");

        $stmt->execute(['sessionId' => $sessionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToSessionDetail($row);
    }

    private function mapRowToSessionDetail(array $row): SessionDetail
    {
        return new SessionDetail(
            $row['session_detail_id'],
            $row['session_id'],
            $row['intro_text'],
            $row['detail_image_url']
        );
    }
}

