<?php
namespace App\Controllers\History;

use App\Services\Monument\IMonumentService;
use App\Services\Tour\ITourService;
use App\Services\TourScheduleGrouper\ITourScheduleGrouperService;
use App\Services\Event\IEventService;
use App\ViewModels\History\HistoryTourScheduleViewModelMapper;
use App\ViewModels\History\HistoryTourScheduleCardViewModel;
use App\ViewModels\History\VenuesViewModel;

use DateTime;

class HistoryLandingPageController extends HistoryBaseController
{
    private IMonumentService $monumentService;
    private ITourScheduleGrouperService $tourScheduleGrouperService;
    private IEventService $eventService;
    private HistoryTourScheduleViewModelMapper $historyTourScheduleViewModelMapper;

    public function __construct(IMonumentService $monumentService, ITourService $tourService, ITourScheduleGrouperService $tourScheduleGrouperService, IEventService $eventService,
                                HistoryTourScheduleViewModelMapper $historyTourScheduleViewModelMapper)
    {
        parent::__construct($tourService);
        $this->monumentService = $monumentService;
        $this->tourScheduleGrouperService = $tourScheduleGrouperService;
        $this->eventService = $eventService;
        $this->historyTourScheduleViewModelMapper = $historyTourScheduleViewModelMapper;
    }

    public function showLandingPage()
    {
        // History event ophalen
        $event = $this->eventService->getEventByEventId(3);
        // Monumenten ophalen
        $monuments = $this->monumentService->getAllMonuments();

        // Venues voor de Venues & Address kaart
        $venuesViewModel = new VenuesViewModel($this->monumentService);
        $venues = $venuesViewModel->getVenues();

        // Tourschema ophalen voor het laatste weekend van juli
        $tours = $this->getToursLastWeekendOfJuly();

        // Tours groeperen per datum, tijdslot en taal
        $groupedTours = $this->groupToursByDateTimeSlotAndLanguage($tours);
        

        // CSS map en pagina instellen
        $folder = 'history';
        $page = 'landingpage';

        // View instellen
        $view = __DIR__ . '/../../Views/history/landingpage.php'; 
        include __DIR__ . '/../../Views/partials/main.php';
    }

    // Helper methodes //
    // Tours groeperen op datum, tijdslot en taal
    private function groupToursByDateTimeSlotAndLanguage(array $tours): array 
    {
        // Tours groeperen via de service
        $groupedTours = $this->tourScheduleGrouperService->groupToursByDateTimeSlotLanguage($tours);

        $result = [];
        foreach ($groupedTours as $tourDate => $timeSlots)
        {
            foreach ($timeSlots as $timeSlotKey => $tourLanguages)
            {
                foreach ($tourLanguages as $tourLanguageKey => $toursPerLanguage)
                {
                    // Eerste tour mappen naar HistoryTourScheduleViewModel + aantal beschikbare tours tellen
                    $historyTourScheduleViewModel = $this->historyTourScheduleViewModelMapper->mapToHistoryTourScheduleViewModel($toursPerLanguage[0]);
                    $availableTours = count($toursPerLanguage);

                    $result[$tourDate][$timeSlotKey][] = new HistoryTourScheduleCardViewModel($historyTourScheduleViewModel, $availableTours);
                }
            }
        }

        return $result;
    }
}