<?php

namespace App\Repositories\ActImage;

use App\Models\ActImage;

interface IActImageRepository
{
    public function getByEpisodeId(int $episodeId): array;
    public function getByActId(int $actId): array;
}
