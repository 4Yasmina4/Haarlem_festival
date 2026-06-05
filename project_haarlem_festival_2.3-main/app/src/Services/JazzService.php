<?php

namespace App\Services;

use App\Models\Session;
use App\Models\Ticket;
use App\ViewModels\Jazz\JazzActViewModel;
use App\Enums\TicketType;
use App\Enums\TicketStatus;
use App\Repositories\SessionRepository;
use App\Repositories\ISessionRepository;
use App\Repositories\JazzActDetail\IJazzActDetailRepository;
use App\Repositories\JazzActDetail\JazzActDetailRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Services\ShoppingCart\ShoppingCartService;
use App\Services\ShoppingCart\IShoppingCartService;

class JazzService implements IJazzService{
    private ISessionRepository $sessionRepository;
    private IShoppingCartService $shoppingCartService;
    private ITicketRepository $ticketRepository;
    private IJazzActDetailRepository $jazzActDetailRepository;

    public function __construct() {
        $this->sessionRepository = new SessionRepository();
        $this->ticketRepository = new TicketRepository();
        $this->shoppingCartService = new ShoppingCartService($this->ticketRepository);
        $this->jazzActDetailRepository = new JazzActDetailRepository();
    }

    public function GetSessionsByEventId(int $eventId): array{
        $sessions = $this->sessionRepository->GetByEventId($eventId);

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
        $session = $this->sessionRepository->GetById($sessionId);
        return $session;
    }

    public function getJazzActViewModel($sessionId): JazzActViewModel{
        $days = $this->GetSessionsByEventId(1);
        $session = $this->GetSessionById($sessionId);
        $jazzActDetail = $this->jazzActDetailRepository->getBySessionId($sessionId);
        return new JazzActViewModel($session, $days, $jazzActDetail);
    }

    public function addTicketToCart(int $sessionId): ?int
    {        
        $session = $this->sessionRepository->GetById($sessionId);
        $ticket = new Ticket(
            null,
            null,
            $_SESSION['user_id'],
            $sessionId,
            TicketType::Jazz,
            null,
            $session->getPrice(),
            TicketStatus::Valid,
            1
        );
        $ticketId = $this->ticketRepository->createTicket($ticket);
        $this->shoppingCartService->addTicketToShoppingCart($ticketId);
        
        return null;
    }
}