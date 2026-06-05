<?php
namespace App\Services\ShoppingCart;

interface IShoppingCartService{
    // Methode die alle tickets ophaald voor de winkelwagen
    public function getAllTickets(): array; 
    // Methode die een ticket toevoegd aan de winkelwagen op basis van de $ticketId
    public function addTicketToShoppingCart(int $ticketId): void;
    // Methode die een ticket verwijderd uit de winkelwagen op basis van de $ticketId
    public function deleteTicketFromShoppingCart(int $ticketId): void;
    // Methode die de totale prijs van alle tickets berekend
    public function getTotalTicketPrice(): float;
    // Methode die alle tickets uit de winkelwagen verwijderd
    public function clearShoppingCart(): void;
}