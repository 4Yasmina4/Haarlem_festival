<?php

namespace App\Services\Stories;

use App\Enums\EventType;
use App\Repositories\ISessionRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Act\IActRepository;
use App\Services\Stories\IStoriesService;
use App\Repositories\SessionDetail\ISessionDetailRepository;

class StoriesService implements IStoriesService
{
    private ISessionRepository $sessionRepository;
    private IEventRepository $eventRepository;
    private IActRepository $actRepository;
    private ISessionDetailRepository $sessionDetailRepository;
    private int $eventId;

    public function __construct(ISessionRepository $sessionRepository, IEventRepository $eventRepository, IActRepository $actRepository, ISessionDetailRepository $sessionDetailRepository)
    {
        $this->sessionRepository = $sessionRepository;
        $this->eventRepository = $eventRepository;
        $this->actRepository = $actRepository;
        $this->sessionDetailRepository = $sessionDetailRepository;
        $this->eventId = $eventRepository->getByEventType(EventType::Stories)->getEventId();
    }
    
    public function getStoriesCards(): array
    {
        $sessions = $this->sessionRepository->GetByEventId($this->eventId);

        $seen = [];
        $cards = [];

        foreach ($sessions as $session) {
            // Sla sessie over als de sessienaam al in de array $seen voorkomt
            if (in_array($session->getSessionName(), $seen)) {
                continue;
            }

            $seen[] = $session->getSessionName();

            // Haal session_detail op
            $detail = $this->sessionDetailRepository->getBySessionId($session->getSessionId());

            $cards[] = [
                'sessionId'   => $session->getSessionId(),
                'title'       => $session->getSessionName(),
                'description' => $session->getDescription(),
                'image'       => $detail?->getDetailImageUrl() 
            ];
        }

        return $this->groupCards($cards);
    }

    private function groupCards(array $cards): array
    {
        $grouped = [];
        $index = 0;

        foreach ($cards as $card) {
            $grouped[(int)($index / 3)][] = $card;
            $index++;
        }

        return $grouped;
    }
}