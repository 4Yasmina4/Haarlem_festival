<?php

namespace App\Controllers\Stories;

use App\Controllers\BaseController;
use App\Services\Stories\IStoriesService;
use App\Services\Stories\IScheduleService;

class StoriesLandingPageController extends BaseController
{
    private IStoriesService $storiesService;
    private IScheduleService $scheduleService;
    
    public function __construct(IStoriesService $storiesService, IScheduleService $scheduleService)
    {
        $this->storiesService = $storiesService;
        $this->scheduleService = $scheduleService;
    }

    public function showLandingPage()
    {
        $cards = $this->storiesService->getStoriesCards();
        $activeDay = $_GET['day'] ?? '';
        $schedule  = $this->scheduleService->getSchedule($activeDay);
        $activeDay = $activeDay ?: array_key_first($schedule['days']);

        $folder = 'stories'; 
        $page = 'landingpage';

        $view = __DIR__ . '/../../Views/stories/index.php';
        include __DIR__ . '/../../Views/partials/main.php';
    }
}
