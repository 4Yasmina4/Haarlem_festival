<?php

namespace App\Services;

use App\Models\Session;
use App\Services\ITicketManagementService;
use App\Repositories\ISessionRepository;
use App\Repositories\SessionRepository;
use DateTime;

class TicketManagementService implements ITicketManagementService{
    private ISessionRepository $sessionRepository;

    public function __construct() {
        $this->sessionRepository = new SessionRepository();
    }

    public function GetAllSessions(): array{
        $sessions = $this->sessionRepository->getAllSessionsWithEventNames();
        $events = [];

        foreach ($sessions as $session) {
            $events[$session->getEventName()][] = $session;
        }

        return $events;
    }

    public function createSession(){        
        $session = new Session(
            0,
            $_POST['sessionName'],
            $_POST['description'] ?? '',
            new DateTime($_POST['startTime']),
            new DateTime($_POST['endTime']),
            $_POST['location'],
            (float)$_POST['price'] ?? '',
            (int)$_POST['capacity'] ?? '',
            (int)$_POST['eventId']
        );
        $this->sessionRepository->Create($session);
    }

    public function editSession(){
        $session = new Session(
            (int)$_POST['sessionId'],
            $_POST['sessionName'],
            $_POST['description'] ?? '',
            new DateTime($_POST['startTime']),
            new DateTime($_POST['endTime']),
            $_POST['location'],
            (float)$_POST['price'] ?? '',
            (int)$_POST['capacity'] ?? '',
            (int)$_POST['eventId']
        );
        $this->sessionRepository->Edit($session);
    }

    public function deleteSession(){
        $id = (int)$_POST['id'];
        $this->sessionRepository->delete($id);
    }
}