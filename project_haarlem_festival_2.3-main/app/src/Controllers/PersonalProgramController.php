<?php
namespace App\Controllers;

use App\Services\PersonalProgram\PersonalProgramService;
use App\Services\PersonalProgram\IPersonalProgramService;

class PersonalProgramController
{
    private IPersonalProgramService $personalProgramService;

    public function __construct()
    {
        $this->personalProgramService = new PersonalProgramService();
    }
    
    public function showPersonalProgram()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $customerId = (int)$_SESSION['user_id'];

        $groupedTickets = $this->personalProgramService->getTicketsForUser($customerId);
        
        $folder = 'personalProgram';
        $view = __DIR__ . '/../Views/personalProgram/personalProgram.php';
        include __DIR__ . '/../Views/partials/main.php';
    }
}