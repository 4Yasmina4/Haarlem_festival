<?php

namespace App\Controllers;

use App\Models\Session;
use App\Enums\UserRole;
use App\Services\ITicketManagementService;
use App\Services\TicketManagementService;

class TicketManagementController{
    
    private ITicketManagementService $ticketManagementService;

    public function __construct()
    {
        $this->ticketManagementService = new TicketManagementService();
    }

    public function showTicketManagement(){
        if ($_SESSION['user_role'] === UserRole::Administrator->value){
            $events = $this->ticketManagementService->GetAllSessions();
            require __DIR__ . '/../Views/admin/ticketManagement.php';
        }
        else{
            header('Location: /');
            exit;
        }
    }

    public function createSession(){
        $this->ticketManagementService->createSession($_POST);
        header("Location: /TicketManagement");
        exit;
    }

    public function editSession(){
        $this->ticketManagementService->editSession($_POST);
        header("Location: /TicketManagement");
        exit;
    }

    public function deleteSession(){
        if (isset($_POST['id'])) {
            $this->ticketManagementService->deleteSession($_POST);
        }

        header("Location: /TicketManagement");
        exit;
    }
}