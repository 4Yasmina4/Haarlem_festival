<?php

namespace App\Services\ShoppingCart;

use App\Repositories\Ticket\ITicketRepository;
use App\Services\ShoppingCart\IShoppingCartService;
use App\Models\Ticket;

class ShoppingCartService implements IShoppingCartService
{
    private ITicketRepository $ticketRepository;

    public function __construct(ITicketRepository $ticketRepository) 
    {
        $this->ticketRepository = $ticketRepository;
    }

    // Methode die alle tickets ophaald voor de winkelwagen
    public function getAllTickets(): array
    {
         // Sessie moet gestart zijn 
        $this->startSession();

        // Controleren of de winkelwagen bestaat in de sessie
        $this->ensureShoppingCartExists();
        
        // Alle tickets uit de winkelwagen in de sessie teruggeven
        return $_SESSION['shoppingCart'];
    }

    // Methode die een ticket toevoegd aan de winkelwagen op basis van de $ticketId
    public function addTicketToShoppingCart(int $ticketId): void
    {
        // Sessie moet gestart zijn 
        $this->startSession();

        // Controleren of de winkelwagen bestaat in de sessie
        $this->ensureShoppingCartExists();

        // Als ticket al in de winkelwagen zit, niets doen
        if ($this->isTicketInShoppingCart($ticketId))
        {
            return;
        }

        // Ticket ophalen uit de database via de TicketRepository
        $ticket = $this->ticketRepository->getTicketByTicketId($ticketId);

        // Ticket toevoegen aan de winkelwagen in de sessie
        $_SESSION['shoppingCart'][$ticketId] = $ticket;
    }

    // Methode die een ticket verwijderd uit de winkelwagen op basis van de $ticketId
    public function deleteTicketFromShoppingCart(int $ticketId): void
    {
        // Sessie moet gestart zijn 
        $this->startSession();

        // Controleren of de winkelwagen bestaat in de sessie
        $this->ensureShoppingCartExists();

        // Als ticket niet in de winkelwagen zit, niets doen
        if (!$this->isTicketInShoppingCart($ticketId))
        {
            return;
        }

        // Ticket verwijderen uit de winkelwagen in de sessie
        unset($_SESSION['shoppingCart'][$ticketId]);
    }

    // Methode die de totale prijs van alle tickets berekend
    public function getTotalTicketPrice(): float
    {
        // Sessie moet gestart zijn 
        $this->startSession();

        // Controleren of de winkelwagen bestaat in de sessie
        $this->ensureShoppingCartExists();

        // totale prijs begint op 0
        $totalTicketPrice = 0.0;

        // Door alle tickets in de winkelwagen loopen
        foreach($_SESSION['shoppingCart'] as $ticket)
        {
            // Prijs van ticket optellen bij de totale prijs
            $totalTicketPrice += $ticket->getPrice();
        }

        // Totale prijs van alle tickets teruggeven
        return $totalTicketPrice;
    }

    // Methode die alle tickets uit de winkelwagen verwijderd
    public function clearShoppingCart(): void
    {
        // Sessie moet gestart zijn 
        $this->startSession();

        // Controleren of de winkelwagen bestaat in de sessie
        $this->ensureShoppingCartExists();

        // Winkelwagen leegmaken door het om te zetten naar een lege array
        // Winkelwagen bestaat hierbij nog in de sessie, maar voorkomt problemen als je nog iets met de winkelwagen wilt doen na het leegmaken
        $_SESSION['shoppingCart'] = [];
    }

    // Helpermethodes //
    // Helpermethode die de sessie start als deze nog niet gestart is
    private function startSession(): void 
    {
        // Als de sessie nog niet actief is, deze starten
        if (session_status() === PHP_SESSION_NONE)
        {
            session_start();
        }
    }

    // Helpermethode die controleert of de winkelwagen bestaat in de sessie en anders een lege winkelwagen aanmaakt
    private function ensureShoppingCartExists(): void 
    {
        //Als de winkelwagen nog niet bestaat in de sessie, maak dan een lege winkelwagen aan
        if (!isset($_SESSION['shoppingCart']))
        {
            $_SESSION['shoppingCart'] = [];
        }
    } 

    // Helpermethode die controleert of een ticket in de winkelwagen zit op basis van de $ticketId
    private function isTicketInShoppingCart(int $ticketId): bool 
    {
        // Geeft true terug als de ticket al in de winkelwagen zit
        return isset($_SESSION['shoppingCart'][$ticketId]);
    }
}