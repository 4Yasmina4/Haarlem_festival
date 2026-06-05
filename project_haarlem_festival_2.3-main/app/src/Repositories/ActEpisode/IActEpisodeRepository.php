<?php

namespace App\Repositories\ActEpisode;

use App\Models\ActEpisode;

interface IActEpisodeRepository
{
    public function getByActId(int $actId): array;
    public function getByEpisodeId(int $episodeId): ?ActEpisode;
}
