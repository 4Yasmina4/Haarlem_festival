<?php
namespace App\Services\Session;

use App\Models\Session;
use App\Repositories\ISessionRepository;
use App\Services\Session\ISessionService;

class SessionService implements ISessionService
{
    private ISessionRepository $sessionRepository;

    public function __construct(ISessionRepository $sessionRepository) 
    {
        $this->sessionRepository = $sessionRepository;
    }

    // Alle sessies ophalen
    public function getAllSessions(): array 
    {  
        return $this->sessionRepository->getAll();

    }

    // Sessie ophalen op basis van $eventId
    public function getSessionByEventId(int $eventId): array
    {
        return $this->sessionRepository->GetByEventId($eventId);
    }

    // Sessie ophalen op basis van datum, tijd en taal
    public function getSessionByDateTimeAndLanguage(string $date, string $time, string $language): ?Session
    {
        return $this->sessionRepository->getSessionByDateTimeAndLanguage($date, $time, $language);
    }
    
    public function getSessionById(int $sessionId): ?Session
    {
        return $this->sessionRepository->getById($sessionId);
    }

}