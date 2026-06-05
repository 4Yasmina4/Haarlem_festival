<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\ShoppingCart\IShoppingCartService;
use App\ViewModels\ShoppingCart\ShoppingCartItemViewModelMapper;


class ShoppingCartController extends BaseController
{
    private IShoppingCartService $shoppingCartService;
    private ShoppingCartItemViewModelMapper $shoppingCartItemViewModelMapper;
    
    // IShoppingCartService wordt geïnjecteerd via dependency injection
    public function __construct(IShoppingCartService $shoppingCartService, ShoppingCartItemViewModelMapper $shoppingCartItemViewModelMapper)
    {
        $this->shoppingCartService = $shoppingCartService;
        $this->shoppingCartItemViewModelMapper = $shoppingCartItemViewModelMapper;
    }

    // Methode die allen tickets en de totale prijs van alle tickets toont in de winkelwagen
    public function showShoppingCartItems(): void
    {
        // CSRF token genereren
        $this->ensureCsrfTokenExists();

        // Alle tickets ophalen uit de winkelwagen via de IShoppingCartService
        $tickets = $this->shoppingCartService->getAllTickets();

        // Tickets mappen naar shoppingCartItemViewModels
        $shoppingCartItems = $this->shoppingCartItemViewModelMapper->mapTicketsToShoppingCartItemViewModels($tickets);

        // Totale prijs ophalen via de IShoppingCartService
        $totalPrice = $this->shoppingCartService->getTotalTicketPrice();

        // Tickets en totale prijs doorgeven aan de view
        $folder = 'shoppingcart';
        $view = __DIR__ . '/../Views/shoppingCart/shoppingCart.php';
        include __DIR__ . '/../Views/partials/main.php';

    }

    // Methode die ticket toevoegd aan de winkelwagen
    public function addTicketToShoppingCart(): void 
    {
        // CSRF token valideren 
        $this->validateCsrfToken();

        // TicketId ophalen uit de POST request
        $ticketId = (int)$_POST['ticketId'];

        // Ticket toevoegen via de IShoppingCartService
        $this->shoppingCartService->addTicketToShoppingCart($ticketId);

        // Succesbericht tonen en terugsturen naar de winkelwagen pagina
        $this->redirectWithSuccessMessage("Ticket successfully added to the shopping cart!", "/shoppingCart");
    }

    // Methode die een ticket verwijderd uit de winkelwagen op basis van de $ticketId
    public function deleteTicketFromShoppingCart(): void
    {
        // CSRF token valideren 
        $this->validateCsrfToken();

        // TicketId ophalen uit de POST request
        $ticketId = (int)$_POST['ticketId'];

        // Ticket verwijderen via de IShoppingCartService
        $this->shoppingCartService->deleteTicketFromShoppingCart($ticketId);

        // Succesbericht tonen en terugsturen naar de winkelwagen pagina
        $this->redirectWithSuccessMessage("Ticket successfully removed from the shopping cart!", "/shoppingCart");
    }

    // Methode die de winkelwagen leegmaakt
    public function clearShoppingCart(): void 
    {
        // CSRF token valideren 
        $this->validateCsrfToken();

        // Winkelwagen leegmaken via de IShoppingCartService
        $this->shoppingCartService->clearShoppingCart();

        // Succesbericht tonen en terugsturen naar de winkelwagen pagina
        $this->redirectWithSuccessMessage("Shopping cart successfully emptied!", "/shoppingCart");
    }
}