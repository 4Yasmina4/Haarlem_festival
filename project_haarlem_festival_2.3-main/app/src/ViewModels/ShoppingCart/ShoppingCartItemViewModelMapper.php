<?php
namespace App\ViewModels\ShoppingCart;

use App\Models\Ticket;

class ShoppingCartItemViewModelMapper
{
    /**
     * Groepeert ticket op ticketType en prijs en map ze naar ShoppingCartItemViewModels
     * @param Ticket[] $ticket
     * @return ShoppingCartItemViewModel
     */
    public function mapTicketsToShoppingCartItemViewModels(array $tickets): array
    {
       $groupedTickets = $this->groupTicketsByTypeAndPrice($tickets);
       
       return $this->mapGroupedTicketToShoppingCartItemViewModels($groupedTickets);
    }

    // Helpermethodes //
    private function groupTicketsByTypeAndPrice(array $tickets): array 
    {
        $groupedTickets = [];

        foreach ($tickets as $ticket)
        {
            // Groepeer op ticketType en prijs
            $key = $ticket->getTicketType()->value . '-' . $ticket->getPrice();

            if (!isset($groupedTickets[$key]))
            {
                $groupedTickets[$key] = [
                    'ticketType' => $ticket->getTicketType(),
                    'ticketId' => $ticket->getTicketId(),
                    'price' => $ticket->getPrice(),
                    'quantity' => 0,
                ];
            }

            $groupedTickets[$key]['quantity']++;
        }

        return $groupedTickets;
    }

    private function mapGroupedTicketToShoppingCartItemViewModels(array $groupedTickets): array 
    {
        // Mappen naar ShoppingCartItemViewModel
        $shoppingCartItemViewModels = [];
        foreach ($groupedTickets as $groupTicket)
        {
            $shoppingCartItemViewModels[] = new ShoppingCartItemViewModel(
                $groupTicket['ticketType'],
                $groupTicket['ticketId'],
                $groupTicket['price'],
                $groupTicket['quantity'],
                $groupTicket['price'] * $groupTicket['quantity']
            );
        }

        return $shoppingCartItemViewModels;
    }
}