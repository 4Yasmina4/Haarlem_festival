<?php

namespace App\Services\StoriesDetail;

use App\Models\SessionDetail;

interface IStoriesDetailService
{
    public function getSessionById(int $sessionId);
    public function getActBySessionId(int $sessionId);
    public function getEpisodesByActId(int $actId): array;
    public function getActImagesByActId(int $actId): array;
    public function getSessionDetailBySessionId(int $sessionId): ?SessionDetail;
    public function getSessionsByEventId(int $eventId): array;
    public function getSessionsByName(string $name): array;

}
