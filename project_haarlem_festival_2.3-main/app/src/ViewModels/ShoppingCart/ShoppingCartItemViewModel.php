<?php
namespace App\ViewModels\ShoppingCart;

use App\Enums\TicketType;

class ShoppingCartItemViewModel 
{
    private TicketType $ticketType;
    private int $ticketId;
    private float $pricePerTicket;
    private int $quantity;
    private float $subTotal;

    public function __construct(TicketType $ticketType, int $ticketId, float $pricePerTicket, int $quantity, float $subTotal)
    {
        $this->ticketType = $ticketType;
        $this->ticketId = $ticketId;
        $this->pricePerTicket = $pricePerTicket;
        $this->quantity = $quantity;
        $this->subTotal = $subTotal;
    }

    // Getters
    public function getTicketType(): TicketType
    {
        return $this->ticketType;
    }

    public function getTicketId(): int 
    {
        return $this->ticketId;
    }

    public function getPricePerTicket(): float 
    {
        return $this->pricePerTicket;
    }

    public function getQuantity(): int 
    {
        return $this->quantity;
    }

    public function getSubTotal(): float 
    {
        return $this->subTotal;
    }

    // Formatted getters

    public function getFormattedPricePerTicket(): string 
    {
        return '€' . number_format($this->pricePerTicket, 2);
    }

    public function getFormattedSubTotal(): string 
    {
        return '€' . number_format($this->subTotal, 2);
    }

    public function getFormattedTicketType(): string 
    {
        return htmlspecialchars($this->ticketType->value);
    }
}