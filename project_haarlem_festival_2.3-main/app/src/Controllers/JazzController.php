<?php

namespace App\Controllers;

use App\Services\IJazzService;
use App\Services\JazzService;

class JazzController{
    private IJazzService $jazzService;

    public function __construct()
    {
        $this->jazzService = new JazzService();
    }

    public function showLandingPage()
    {
        $days = $this->jazzService->GetSessionsByEventId(1);
        $folder = 'jazz';
        $view = __DIR__ . '/../Views/Jazz/LandingPage/jazzLandingPage.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function showSession($sessionId)
    {
        $viewModel = $this->jazzService->GetJazzActViewModel($sessionId);
        $folder = 'jazz';
        $view = __DIR__ . '/../Views/Jazz/SessionPage/index.php';
        include __DIR__ . '/../Views/partials/main.php';
    }

    public function addTicket($sessionId)
    {
        if(!isset($_SESSION['user_id'])){
            header('Location: /login');
            exit;
        }
        $this->jazzService->addTicketToCart($sessionId);
        header('Location: /shoppingCart');
            exit;
    }
}