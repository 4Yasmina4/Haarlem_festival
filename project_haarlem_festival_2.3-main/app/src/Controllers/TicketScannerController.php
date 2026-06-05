<?php

namespace App\Controllers;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Services\TicketScanner\ITicketScannerService;
use App\Services\TicketScanner\TicketScannerService;

class TicketScannerController extends BaseController
{
    private ITicketScannerService $ticketScannerService;

    public function __construct()
    {
        $this->ticketScannerService = new TicketScannerService();
    }

    public function scanTicket($qrCode)
    {
        if ($_SESSION['user_role'] === UserRole::Employee->value || $_SESSION['user_role'] === UserRole::Administrator->value) {
            $ticket = $this->ticketScannerService->scanTicket($qrCode);
            if (!$ticket) {
                require __DIR__ . '/../Views/TicketScanner/ticketScanner.php';
                exit;
            }

            if ($ticket->getTicketStatus() === TicketStatus::Valid) {
                $this->ticketScannerService->markTicketAsUsed($ticket->getTicketId());
            }

            require __DIR__ . '/../Views/TicketScanner/ticketScanner.php';            
        } else {
            $this->redirectWithErrorMessage('You must be logged in as an employee or administrator to access the ticket scanner.', '/login');
        }
    }
}