<?php
namespace App\Services\PersonalProgram;

use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Repositories\ISessionRepository;
use App\Repositories\SessionRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Event\EventRepository;
use App\Services\PersonalProgram\IPersonalProgramService;
use App\Repositories\EventInformation\IEventInformationRepository;
use App\Repositories\EventInformation\EventInformationRepository;
use App\ViewModels\PersonalProgram\PersonalProgramCardViewModel;


class PersonalProgramService implements IPersonalProgramService
{
    private ITicketRepository $ticketRepository;
    private ISessionRepository $sessionRepository;
    private IEventRepository $eventRepository; 
    private IEventInformationRepository $eventInformationRepository;

    public function __construct()
    {
        $this->ticketRepository = new TicketRepository();
        $this->sessionRepository = new SessionRepository();
        $this->eventRepository = new EventRepository();
        $this->eventInformationRepository = new EventInformationRepository();
    }

    // Haalt alle tickets op voor een specifieke gebruiker en geeft ze terug als ViewModels
    public function getTicketsForUser(int $customerId): array
    {
        $tickets = $this->ticketRepository->getPaidTicketsByCustomerId($customerId);

        $grouped = [];

        foreach ($tickets as $ticket) {
            $type = $ticket->getTicketType()->value;

            $session = $this->sessionRepository->getById($ticket->getSessionId());
            $event = $this->eventRepository->getByEventId($session->getEventId());

            $eventInformation = $event->getEventInformationId()
                ? $this->eventInformationRepository->getById($event->getEventInformationId())
                : null;

            $typeName    = ucfirst(strtolower($type));
            $moreInfoUrl = '/' . strtolower($type);

            $card = new PersonalProgramCardViewModel(
                $event->getEventName(),
                $this->typeLabels[$type] ?? $type,
                $session->getSessionName(),
                $session->getLocation(),
                $session->getStartTime()->format('d'),
                $session->getStartTime()->format('F'),
                $session->getStartTime()->format('H:i'),
                $session->getEndTime()->format('H:i'),
                $eventInformation?->getFeaturedImageUrl(),
                $moreInfoUrl
            );

            $grouped[$this->typeLabels[$type] ?? $type][] = $card;
        }

        return $grouped;
    }
}