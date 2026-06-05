<?php

namespace App\Controllers;

use App\Services\DanceService;
use App\Services\IDanceService;

class DanceController
{
    private IDanceService $danceService;

    public function __construct(){
        $this->danceService = new DanceService();
    }

    public function showLandingPage(): void{
        $days = $this->danceService->GetSessionsByEventId(2);

        $schedules = [];
        foreach ($days as $date => $sessionsForDay) {
            $schedules[$date] = $this->danceService->buildDaySchedule($sessionsForDay);
        }

        $folder = 'dance';
        $view = __DIR__ . '/../Views/Dance/LandingPage/index.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function showSession($sessionId): void
    {
        $days = $this->danceService->GetSessionsByEventId(2);
        $session = $this->danceService->GetSessionById($sessionId);

        if ($session->getEventId() !== 2) {
            header('Location: /');
            exit;
        }

        $otherDays = $this->danceService->getOtherSessionsByArtist($sessionId, $session->getSessionName());

        $folder = 'dance';
        $view = __DIR__ . '/../Views/Dance/SessionPage/index.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function addTicket($sessionId): void
    {
        $this->danceService->addTicketToCart($sessionId);
        header('Location: /');
        exit;
    }
}