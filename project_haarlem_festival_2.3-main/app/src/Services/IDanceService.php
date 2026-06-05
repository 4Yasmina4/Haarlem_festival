<?php

namespace App\Services;

use App\Models\Session;

interface IDanceService
{
    public function GetSessionsByEventId(int $eventId): array;
    public function GetSessionById(int $sessionId): ?Session;
    public function buildDaySchedule(array $sessionsForDay): array;
    public function addTicketToCart(int $sessionId): ?int;
    public function getOtherSessionsByArtist(int $sessionId, string $artistName): array;
}