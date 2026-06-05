<?php
namespace App\Controllers;

use App\Services\EventLocation\IEventLocationService;
use App\Services\Event\IEventService;
use App\Services\ProgramSlot\IProgramSlotService;

class HomeController
{
    private IEventLocationService $eventLocationService;
    private IEventService $eventService;
    private IProgramSlotService $programSlotService;

    public function __construct(IEventLocationService $eventLocationService, IEventService $eventService, IProgramSlotService $programSlotService)
    {
        $this->eventLocationService = $eventLocationService;
        $this->eventService = $eventService;
        $this->programSlotService = $programSlotService;
    }

    public function showHomePage()
    {
        // Locaties ophalen per event
        $eventLocations = $this->loadEventLocations();

        // Kaart URL's ophalen per event
        $events = $this->loadEvents();

        // Alle programslots ophalen als viewmodels
        $programSlots = $this->programSlotService->getAgendaViewModels();

        // CSS 
        $folder = 'home';
        $view = __DIR__ . '/../Views/home/index.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    // Helpermethodes //
    private function loadEventLocations(): array 
    {
        return [
            'jazzEventLocations' => $this->eventLocationService->getLocationsByEventId(1),
            'danceEventLocations' => $this->eventLocationService->getLocationsByEventId(2),
            'historyEventLocations' => $this->eventLocationService->getLocationsByEventId(3),
            'storiesEventLocations' => $this->eventLocationService->getLocationsByEventId(4),
        ];
    }

    private function loadEvents(): array 
    {
        return [
            'jazzEvent' => $this->eventService->getEventByEventId(1),
            'danceEvent' => $this->eventService->getEventByEventId(2),
            'historyEvent' => $this->eventService->getEventByEventId(3),
            'storiesEvent' => $this->eventService->getEventByEventId(4),
        ];
    }
}
