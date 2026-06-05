<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Enums\TicketType;
use App\Models\Session;
use App\Models\Ticket;
use App\Repositories\ISessionRepository;
use App\Repositories\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Services\ShoppingCart\IShoppingCartService;
use App\Services\ShoppingCart\ShoppingCartService;

class DanceService implements IDanceService
{
    private ISessionRepository $sessionRepository;
    private IShoppingCartService $shoppingCartService;
    private ITicketRepository $ticketRepository;

    public function __construct() {
        $this->sessionRepository = new SessionRepository();
        $this->ticketRepository = new TicketRepository();
        $this->shoppingCartService = new ShoppingCartService($this->ticketRepository);
    }

    public function GetSessionsByEventId(int $eventId): array{
        $sessions = $this->sessionRepository->GetByEventId($eventId);
        $sessions = array_filter($sessions, fn($s) => $s->getDescription() !== 'All-access pass');

        usort($sessions, fn($a, $b) => $a->getStartTime() <=> $b->getStartTime());

        $days = [];

        foreach ($sessions as $session) {
            $day = $session->getStartTime()->format('Y-m-d');
            $days[$day][] = $session;
        }

        return $days;
    }

    public function GetSessionById(int $sessionId): ?Session
    {
        return $this->sessionRepository->GetById($sessionId);
    }

    public function buildDaySchedule(array $sessionsForDay): array
    {
        $locations = [];

        $earliestHour = 24;
        $latestHour   = 0;

        foreach ($sessionsForDay as $session) {

            $location = $session->getLocation();
            $locations[$location][] = $session;

            $start = clone $session->getStartTime();
            $end   = clone $session->getEndTime();

            if ($end < $start) {
                $end->modify('+1 day');
            }

            $startHour = (int)$start->format('H');

            $endHour = (int)$end->format('H');
            if ($end->format('Y-m-d') !== $start->format('Y-m-d')) {
                $endHour += 24;
            }

            $earliestHour = min($earliestHour, $startHour);
            $latestHour   = max($latestHour, $endHour);
        }

        $earliestHour = max(0, $earliestHour - 1);
        $latestHour   = $latestHour + 1;

        return [
            'locations' => array_keys($locations),
            'sessionsByLocation' => $locations,
            'startHour' => $earliestHour,
            'endHour' => $latestHour,
        ];
    }

    public function addTicketToCart(int $sessionId): ?int
    {
        $session = $this->sessionRepository->GetById($sessionId);
        $ticket = new Ticket(
            null,
            null,
            $_SESSION['user_id'],
            $sessionId,
            TicketType::Dance,
            null,
            $session->getPrice(),
            TicketStatus::Valid,
            1
        );
        $ticketId = $this->ticketRepository->createTicket($ticket);
        $this->shoppingCartService->addTicketToShoppingCart($ticketId);
        // $this->sessionRepository->decreaseAvailableSeats($sessionId);
        return null;
    }

    public function getOtherSessionsByArtist(int $sessionId, string $artistName): array
    {
        $allSessions = $this->sessionRepository->GetByEventId(2);
        return array_filter($allSessions, fn($s) =>
            $s->getSessionName() === $artistName && $s->getSessionId() !== $sessionId
        );
    }
}