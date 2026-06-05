<?php

namespace App\Services\Stories;

use App\Enums\EventType;
use App\Repositories\ISessionRepository;
use App\Repositories\Act\IActRepository;
use App\Repositories\Event\IEventRepository;
use App\Services\Stories\IScheduleService;
use App\ViewModels\Stories\ScheduleActViewModel;
use DateTime;

class ScheduleService implements IScheduleService
{
    private ISessionRepository $sessionRepository;
    private IActRepository $actRepository;
    private int $eventId;

    public function __construct(ISessionRepository $sessionRepository, IActRepository $actRepository, IEventRepository $eventRepository) 
    {
        $this->sessionRepository = $sessionRepository;
        $this->actRepository     = $actRepository;
        $this->eventId = $eventRepository->getByEventType(EventType::Stories)->getEventId();
    }

    public function getSchedule(string $activeDay): array
    {
        $sessions = $this->sessionRepository->GetByEventId($this->eventId);
        $days = $this->collectDays($sessions);

        // Als geen dag meegegeven, pak de eerste dag
        if (empty($activeDay)) {
            $activeDay = array_key_first($days);
        }

        $sessionIds = [];
            foreach ($sessions as $session) {
            $sessionIds[] = $session->getSessionId();
        }

        // Haal alle acts in één keer op
        $acts = $this->actRepository->getBySessionIds($sessionIds);

        $actsBySession = [];
        foreach ($acts as $act) {
            $actsBySession[$act->getSessionId()] = $act;
        }

        return [
            'locations' => $this->collectLocations($sessions),
            'timeSlots' => $this->collectTimeSlots($sessions, $activeDay),
            'days'      => $days,
            'schedule'  => $this->buildSchedule($sessions, $activeDay, $actsBySession),
        ];
    }

    // Verzamelt locaties uit de sessions
    private function collectLocations(array $sessions): array
    {
        $locations = [];
        foreach ($sessions as $session) {
            if (!in_array($session->getLocation(), $locations)) {
                $locations[] = $session->getLocation();
            }
        }
        return $locations;
    }

    // Verzamelt starttijden uit de sessions
    private function collectTimeSlots(array $sessions, string $activeDay): array
    {
        // Vroegste en laatste tijd ophalen uit de sessies
        $times = [];
        foreach ($sessions as $session) {
            if ($session->getStartTime()->format('D j M') !== $activeDay) {
                continue;
            }
            $times[] = (int) $session->getStartTime()->format('H');
            $times[] = (int) $session->getEndTime()->format('H');
        }

        if (empty($times)) {
            return [];
        }

        $minHour = min($times) -1;
        $maxHour = max($times) +1;
        
        $timeSlots = [];
        for ($hour = $minHour; $hour <= $maxHour; $hour++) {
            $timeSlots[] = sprintf('%02d:00', $hour);
        }

        return $timeSlots;
    }

    // Verzamelt dagen waarop sessions plaatsvinden
    private function collectDays(array $sessions): array
    {
        $days = [];

        foreach ($sessions as $session) {
            $dayKey   = $session->getStartTime()->format('D j M');

            if (!isset($days[$dayKey])) {
                $days[$dayKey] = $dayKey;
            }
        }
        return $days;
    }

    // Bouwt het rooster met sessions en bijbehorende acts
    private function buildSchedule(array $sessions, string $activeDay, array $actsBySession): array
    {
        $schedule = [];

        foreach ($sessions as $session) {

            // Toon alleen sessions van de gekozen dag
            if ($session->getStartTime()->format('D j M') !== $activeDay) {
                continue;
            }

            $location = $session->getLocation();
            $time     = $session->getStartTime()->format('H:00');
            $act = $actsBySession[$session->getSessionId()] ?? null;
            $rowspan  = $this->calculateRowspan($session->getStartTime(), $session->getEndTime());
            $offsetMinutes = (int)$session->getStartTime()->format('i');
            $offsetClass = "offset-" . $offsetMinutes;

            $schedule[$location][$time] = new ScheduleActViewModel(
                $session->getSessionId(),
                $session->getSessionName(),
                $location,
                $session->getStartTime()->format('l'),
                $time,
                $session->getEndTime()->format('H:i'),
                $session->getPrice(),
                $act ? $act->getLanguage() : '',
                $act ? $act->getAgeCategory() : '',
                $rowspan,
                $offsetClass
            );
        }
        return $schedule;
    }

    // Berekent hoelang een session duurt en zet dat om in een rowspan
    private function calculateRowspan(DateTime $start, DateTime $end): int
    {
        $diffInSeconds = $end->getTimestamp() - $start->getTimestamp();
        $hours = $diffInSeconds / 3600;
        return max(1, (int) ceil($hours));
    }
}
