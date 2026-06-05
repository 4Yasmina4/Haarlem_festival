<?php
namespace App\Controllers\History;

use App\Services\Tour\ITourService;
use App\Services\Monument\IMonumentService;
use App\ViewModels\History\HistoryBookingViewModelMapper;

use DateTime;

class HistoryBookingPageController extends HistoryBaseController
{
    private IMonumentService $monumentService;
    private HistoryBookingViewModelMapper $historyBookingViewModelMapper;

    public function __construct(ITourService $tourService, IMonumentService $monumentService, HistoryBookingViewModelMapper $historyBookingViewModelMapper)
    {
        parent::__construct($tourService);
        $this->monumentService = $monumentService;
        $this->historyBookingViewModelMapper = $historyBookingViewModelMapper;
    }

    public function showBookingPage()
    {
        // Tours ophalen voor het laatste weekend van juli
        $tours = $this->getToursLastWeekendOfJuly();

        // Monumenten ophalen voor de locatie kaarten
        $monuments = $this->monumentService->getAllMonuments();

        // Mappen naar HistoryBookingViewModel
        $historyBookingViewModel = $this->historyBookingViewModelMapper->mapToHistoryBookingViewModel($tours, $monuments);

        // Css map en pagina instellen
        $folder = 'history';
        $page = 'bookingpage';

        // View instellen
        $view = __DIR__ .  '/../../Views/history/bookingpage.php';
        include __DIR__ . '/../../Views/partials/main.php';
    }
}