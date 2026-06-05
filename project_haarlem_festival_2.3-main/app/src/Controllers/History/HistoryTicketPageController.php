<?php
namespace App\Controllers\History;

use App\Services\Tour\ITourService;
use App\Services\ShoppingCart\IShoppingCartService;
use App\Services\Session\ISessionService;
use App\Services\HistoryTicket\IHistoryTicketService;
use App\Controllers\History\HistoryBaseController;
use App\ViewModels\History\HistoryTicketViewModelMapper;

use DateTime;
use App\Enums\TicketType;

class HistoryTicketPageController extends HistoryBaseController
{
    private IShoppingCartService $shoppingCartService;
    private IHistoryTicketService $historyTicketService;
    private ISessionService $sessionService;
    private HistoryTicketViewModelMapper $historyTicketViewModelMapper;

    private const REGULAR_PRICE = 17.50;
    private const FAMILY_PRICE = 60.00;

    public function __construct(ITourService $tourService, IShoppingCartService $shoppingCartService, IHistoryTicketService $historyTicketService, ISessionService $sessionService, 
                                HistoryTicketViewModelMapper $historyTicketViewModelMapper)
    {
        parent::__construct($tourService);
        $this->shoppingCartService = $shoppingCartService;
        $this->historyTicketService = $historyTicketService;
        $this->sessionService = $sessionService;
        $this->historyTicketViewModelMapper = $historyTicketViewModelMapper;
    }

    public function showTicketPage()
    {
        // CSRF token genereren per formulier
        $this->regenerateHistoryTicketCsrfTokens();

        // Tours ophalen voor het laatste weekend van juli
        $tours = $this->getToursLastWeekendOfJuly();

        // Mappen naar HistoryTicketViewModel 
        $historyTicketViewModel = $this->historyTicketViewModelMapper->mapToHistoryTicketViewModel($tours);

        // Css map en pagina instellen
        $folder = 'history';
        $page = 'ticketpage';

        // View instellen
        $view = __DIR__ .  '/../../Views/history/ticketpage.php';
        include __DIR__ . '/../../Views/partials/main.php';
    }

    public function addTicketToShoppingCart()
    {
        // CSRF token valideren
        $this->validateTicketCsrfToken($_POST['ticketType']);

        // Data ophalen uit POST request
        $date = $_POST['date'];
        $time = $_POST['time'];
        $language= $_POST['language'];
        $ticketType = $_POST['ticketType'];
        $quantity = (int)$_POST['quantity'];

        // Valideren of alle velden zijn ingevuld
        $this->validateTicketFormFields($date, $time, $language);

        // Sessie ophalen op basis van datum, tijd en taal
        $session = $this->getSessionOrRedirect($date, $time, $language);

        // Prijs bepalen op basis van tickettype
        $price = $this->getPriceByTicketType($ticketType);

        // Tickets aanmaken en toevoegen aan de winkelwagen
        $this->createAndAddTicketsToShoppingCart($session->getSessionId(), $ticketType, $price, $quantity);

        // Doorsturen naar winkelwagen
        $this->redirectWithSuccessMessage("Ticket successfully added to the shopping cart!", "/history-landingpage/booking/tickets");
    }

    // Helpermethodes //
    private function getPriceByTicketType(string $ticketType): float 
    {
        if ($ticketType === 'family')
        {
            return self::FAMILY_PRICE;
        }

        return self::REGULAR_PRICE;
    }

    protected function validateTicketCsrfToken(string $ticketType): void 
    {
        $tokenKey = 'csrf_token_' . $ticketType;

        if (!isset($_POST['csrf_token']) || !isset($_SESSION[$tokenKey]) || $_POST['csrf_token'] !== $_SESSION[$tokenKey])
        {
            $this->redirectWithErrorMessage("Invalid security token.", "/");
        }

        unset($_SESSION[$tokenKey]);
    }

    private function validateTicketFormFields(string $date, string $time, string $language)
    {
        if (empty($date) || empty($time) || empty($language))
        {
            $this->redirectWithErrorMessage("Please select a date, time and tour language.", "/history-landingpage/booking/tickets");

        } 
    }

    private function createAndAddTicketsToShoppingCart(int $sessionId, string $ticketType, float $price, int $quantity): void
    {
        for ($i = 0; $i < $quantity; $i++)
        {
            // Ticket aanmaken via HistoryTicketService
            $ticketId = $this->historyTicketService->createHistoryTicket($sessionId, TicketType::History, $price);

            // Controleren of het ticket aangemaakt is 
            if ($ticketId === null)
            {
                $this->redirectWithErrorMessage("Failed to create ticket.", "/history-landingpage/booking/tickets");
                return;
            }

            // Ticket toevoegen aan winkelwagen
            $this->shoppingCartService->addTicketToShoppingCart($ticketId);
        }
    }

    private function getSessionOrRedirect(string $date, string $time, string $language)
    {
        $session = $this->sessionService->getSessionByDateTimeAndLanguage($date, $time, $language);

        // Sessie niet gevonden
        if (!$session)
        {
            $this->redirectWithErrorMessage("No session found for the selected date, time and language.", "/history-landingpage/booking/tickets");
        }

        return $session;
    }

    private function regenerateHistoryTicketCsrfTokens():void 
    {
        // CSRF token genereren per formulier
        $_SESSION['csrf_token_regular'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_family'] = bin2hex(random_bytes(32));
    }
}