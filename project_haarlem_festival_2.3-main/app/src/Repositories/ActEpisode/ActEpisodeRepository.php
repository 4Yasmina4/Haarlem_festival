<?php

namespace App\Repositories\ActEpisode;

use App\Framework\Repository;
use App\Models\ActEpisode;
use PDO;

class ActEpisodeRepository extends Repository implements IActEpisodeRepository
{
    public function getByActId(int $actId): array
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM ActEpisode
            WHERE act_id = :actId
        ");

        $stmt->execute(['actId' => $actId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $episodes = [];
        foreach ($rows as $row) {
            $episodes[] = $this->mapRowToActEpisode($row);
        }

        return $episodes;
    }

    public function getByEpisodeId(int $episodeId): ?ActEpisode
    {
        $stmt = $this->connection->prepare("
            SELECT * FROM ActEpisode
            WHERE act_episode_id = :episodeId
        ");

        $stmt->execute(['episodeId' => $episodeId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToActEpisode($row);
    }

    private function mapRowToActEpisode(array $row): ActEpisode
    {
        return new ActEpisode(
            $row['act_episode_id'],
            $row['act_id'],
            $row['title'],
            $row['theme'],
            $row['description'],
            $row['episode_number'],
            $row['episode_title'],
            $row['episode_image_url']
        );
    }
}
