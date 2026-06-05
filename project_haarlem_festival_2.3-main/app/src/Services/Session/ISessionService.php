<?php
namespace App\Services\Session;

use App\Models\Session;
 
interface ISessionService{
    // Alle sessies ophalen
    public function getAllSessions(): array;
    // Sessie ophalen op basis van $eventId
    public function getSessionByEventId(int $eventId): array;
    // Sessie ophalen op basis van datum, tijd en taal
    public function getSessionByDateTimeAndLanguage(string $date, string $time, string $language): ?Session;
    public function getSessionById(int $sessionId): ?Session;
}