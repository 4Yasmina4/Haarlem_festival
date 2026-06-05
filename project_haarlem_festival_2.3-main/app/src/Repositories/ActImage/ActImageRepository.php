<?php

namespace App\Repositories\ActImage;

use App\Framework\Repository;
use App\Models\ActImage;
use PDO;

class ActImageRepository extends Repository implements IActImageRepository
{
    public function getByEpisodeId(int $episodeId): array
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM ActImage
            WHERE episode_id = :episodeId
        ");

        $stmt->execute(['episodeId' => $episodeId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $images = [];
        foreach ($rows as $row) {
            $images[] = $this->mapRowToActImage($row);
        }

        return $images;
    }
    public function getByActId(int $actId): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM ActImage WHERE act_id = ?");
        $stmt->execute([$actId]);

        $rows = $stmt->fetchAll();

        return array_map(fn($row) => $this->mapRowToActImage($row), $rows);
    }

    private function mapRowToActImage(array $row): ActImage
    {
        return new ActImage(
            $row['act_image_id'],
            $row['act_id'],
            $row['image_url']
        );
    }
}
