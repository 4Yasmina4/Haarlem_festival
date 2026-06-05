<?php

namespace App\Controllers\Stories;

use App\Controllers\BaseController;
use App\Services\Session\ISessionService;
use App\Repositories\Act\IActRepository;
use App\Services\ShoppingCart\IShoppingCartService;
use App\Services\Ticket\ITicketService;
use App\Services\StoriesTicket\IStoriesTicketService;

class StoriesTicketPageController extends BaseController
{
    private ISessionService $sessionService;
    private IActRepository $actRepository;
    private IShoppingCartService $shoppingCartService;
    private ITicketService $ticketService;
    private IStoriesTicketService $storiesTicketService;

    public function __construct(ISessionService $sessionService, IActRepository $actRepository, 
    IShoppingCartService $shoppingCartService, ITicketService $ticketService, IStoriesTicketService $storiesTicketService)
    {
        $this->sessionService = $sessionService;
        $this->actRepository = $actRepository;
        $this->shoppingCartService = $shoppingCartService;
        $this->ticketService = $ticketService;
        $this->storiesTicketService = $storiesTicketService;
    }

    public function showTicketPage()
    {
        // SessionId ophalen uit URL
        $sessionId = $_GET['sessionId'] ?? null;

        // Geen sessionId ga terug naar stories landingpage
        if (!$sessionId) {
            header('Location: /stories');
            exit;
        }

        $session = $this->sessionService->getSessionById($sessionId);

        // Session niet gevonden, redirect naar stories pagina
        if (!$session) {
            header('Location: /stories');
            exit;
        }

        $act = $this->actRepository->getBySessionId($sessionId);
        
        // View instellen
        $folder = 'stories';
        $page   = 'ticket';

        $view = __DIR__ . '/../../Views/stories/ticket.php';
        include __DIR__ . '/../../Views/partials/main.php';
    }

    public function addTicketToShoppingCart()
    {
        // Haal sessionId en hoeveelheid tickets op uit het formulier
        $sessionId = $_POST['sessionId'] ?? null;
        $quantity  = (int)($_POST['quantity'] ?? 0);

        $this->validateSessionAndQuantity($sessionId, $quantity);

        // bepaal de prijs door eerst de sessie op te halen
        $session = $this->sessionService->getSessionById($sessionId);
        $price   = $session->getPrice();

        // Maak tickets aan en sla ze op in de shoppingcart
        if (!$this->createAndStoreTickets($sessionId, $quantity, $price)) {
            $_SESSION['error'] = "Failed to create tickets.";
            header("Location: /stories/ticket?sessionId={$sessionId}");
            exit;
        }

        $_SESSION['success'] = "Tickets successfully added to your shopping cart!";
        header("Location: /stories/ticket?sessionId={$sessionId}");
        exit;
    }

    //Valideer of sessie bestaat en of er minimaal 1 ticket is geselecteerd
    private function validateSessionAndQuantity(?int $sessionId, int $quantity): void
    {
        if (!$sessionId) {
            $_SESSION['error'] = "Session not found.";
            header("Location: /stories");
            exit;
        }

        if ($quantity < 1) {
            $_SESSION['error'] = "Select at least one ticket.";
            header("Location: /stories/ticket?sessionId={$sessionId}");
            exit;
        }
    }

    // Maak aantal tickets aan en voeg toe aan de shoppingcart
    private function createAndStoreTickets(int $sessionId, int $quantity, float $price): bool
    {
        $customerId = $_SESSION['user_id'] ?? null;

        // Maak voor elke ticket een nieuwe StoriesTicket aan
        for ($i = 0; $i < $quantity; $i++) {

            // StoriesTicketService maakt ticket object aan 
            $ticketId = $this->storiesTicketService->createStoriesTicket(
                $sessionId,
                $price,
                $customerId
            );

            // Stop als ticket niet is aangemaakt
            if (!$ticketId) {
                return false;
            }

            $this->shoppingCartService->addTicketToShoppingCart($ticketId);
        }
        return true;
    }
}
