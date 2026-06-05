<?php

namespace App\Controllers\Stories;

use App\Services\StoriesDetail\IStoriesDetailService;
use App\ViewModels\Stories\SessionDetailViewModel;

class StoriesDetailPageController
{
    private IStoriesDetailService $storiesDetailService;

    public function __construct(IStoriesDetailService $storiesDetailService) 
    {
        $this->storiesDetailService = $storiesDetailService;
    }

    public function showDetailPage(): void
    {
        $sessionId = $_GET['id'] ?? null;

        // Redirect naar landing page als er geen sessionId is gevonden
        if (!$sessionId) {
            header('Location: /stories');
            exit();
        }

        // data ophalen
        $session = $this->storiesDetailService->getSessionById((int)$sessionId);
        $act = $this->storiesDetailService->getActBySessionId((int)$sessionId);
        $eventId = $session->getEventId();
        
        $sessionDetail = $this->storiesDetailService->getSessionDetailBySessionId((int)$sessionId);
        
        // Als er geen detailpagina bestaat toon foutmelding en redirect
        if ($sessionDetail === null) {
            $_SESSION['error'] = "This story does not have a detail page yet.";
            header('Location: /stories');
            exit;
        }

        $episodes = $this->storiesDetailService->getEpisodesByActId($act->getActId());

        // Haal alle sessions op met dezelfde naam 
        $sessions = $this->storiesDetailService->getSessionsByName($session->getSessionName());
        
        // Haal alle afbeeldingen op die bij een bepaalde Act horen
        $actImages = $this->storiesDetailService->getActImagesByActId($act->getActId());

        // ViewModel bouwen
        $viewModel = new SessionDetailViewModel(
            $sessionDetail, $session, $act, $episodes, $actImages, $sessions
        );

        $folder = 'stories';
        $page = 'detailpage';

        $view = __DIR__ . '/../../Views/stories/detailpage-flip-thinking.php';
        include __DIR__ . '/../../Views/partials/main.php';
    }
}
