<?php
// Dit bestand registreert de dependencies voor alle controllers
// Wanneer een controller wordt geïnstantieerd, worden de hier gedefinieerde dependencies
// automatisch in de constructor geïnjecteerd

// Users //
use App\Controllers\UserManagementController;
use App\Controllers\Api\UserApiController;
use App\Services\User\UserService;
use App\Repositories\User\UserRepository;
use App\ViewModels\User\UserViewModelMapper;

// Winkelwagen //
use App\Controllers\ShoppingCartController;
use App\Services\ShoppingCart\ShoppingCartService;
use App\Repositories\Ticket\TicketRepository;
use App\ViewModels\ShoppingCart\ShoppingCartItemViewModelMapper;

// Stories //
// landingpage
use App\Controllers\Stories\StoriesLandingPageController;
use App\Services\Stories\StoriesService;
use App\Repositories\SessionRepository;
use App\Services\Stories\ScheduleService;
use App\Repositories\Act\ActRepository;
use App\Repositories\SessionDetail\SessionDetailRepository;
//detailpage
use App\Controllers\Stories\StoriesDetailPageController;
use App\Services\StoriesDetail\StoriesDetailService;
use App\Repositories\ActEpisode\ActEpisodeRepository;
use App\Repositories\ActImage\ActImageRepository;
// tickets
use App\Controllers\Stories\StoriesTicketPageController;
use App\Services\StoriesTicket\StoriesTicketService;



// Home //
use App\Controllers\HomeController;
use App\Services\EventLocation\EventLocationService;
use App\Services\Event\EventService;
use App\Services\ProgramSlot\ProgramSlotService;
use App\Repositories\EventLocation\EventLocationRepository;
use App\Repositories\Event\EventRepository;
use App\Repositories\ProgramSlot\ProgramSlotRepository;
use App\ViewModels\Home\ProgramSlotViewModelMapper;


// History - event //
// Landingpage
use App\Controllers\History\HistoryLandingPageController;
use App\Services\Monument\MonumentService;
use App\Services\Tour\TourService;
use App\Services\TourLanguage\TourLanguageService;
use App\Services\Guide\GuideService;
use App\Services\TimeSlot\TimeSlotService;
use App\Services\TourScheduleGrouper\TourScheduleGrouperService;
use App\Repositories\Monument\MonumentRepository;
use App\Repositories\Tour\TourRepository;
use App\Repositories\TourLanguage\TourLanguageRepository;
use App\Repositories\Guide\GuideRepository;
use App\Repositories\TimeSlot\TimeSlotRepository;
use App\ViewModels\History\HistoryTourScheduleViewModelMapper;
// Detailpagina
use App\Controllers\History\HistoryDetailPageController;
use App\Services\MonumentDetail\MonumentDetailService;
use App\Repositories\MonumentDetail\MonumentDetailRepository;
use App\ViewModels\History\MonumentDetailViewModelMapper;
// Bookingpagina
use App\Controllers\History\HistoryBookingPageController;
use App\ViewModels\History\HistoryBookingViewModelMapper;
//Ticketpagina
use App\Controllers\History\HistoryTicketPageController;
use App\Services\HistoryTicket\HistoryTicketService;
use App\Services\Ticket\TicketService;
use App\Services\Session\SessionService;
use App\ViewModels\History\HistoryTicketViewModelMapper;


return [
    // User //
    UserManagementController::class =>
    [
        new UserService(
            new UserRepository()
        ),
        new UserViewModelMapper()
    ],

    UserApiController::class =>
    [
        new UserService(
            new UserRepository()
        )
    ],

    // Shopping Cart //
    ShoppingCartController::class =>
    [
        new ShoppingCartService(
            new TicketRepository()
        ),
        new ShoppingCartItemViewModelMapper()
    ],

    // Stories //
    // landingpage
    StoriesLandingPageController::class => [
        new StoriesService(
            new SessionRepository(),
            new EventRepository(),
            new ActRepository(),
            new SessionDetailRepository()
        ),
        new ScheduleService(
            new SessionRepository(),
            new ActRepository(),
            new EventRepository()
        )
    ],

    // Detailpage
    StoriesDetailPageController::class => [
        new StoriesDetailService(
            new SessionRepository(),
            new ActRepository(),
            new ActEpisodeRepository(),
            new ActImageRepository(),
            new SessionDetailRepository()
        )
    ],

    // Stories tickets
    StoriesTicketPageController::class => [
        new SessionService(
            new SessionRepository()
        ),
        new ActRepository(),
        new ShoppingCartService(
            new TicketRepository()
        ),
        new TicketService(
            new TicketRepository()
        ),
        new StoriesTicketService(
            new TicketRepository()
        )
    ],


    // Home //
    HomeController::class =>
    [
        new EventLocationService(
            new EventLocationRepository()
        ),
        new EventService(
            new EventRepository()
        ),
        new ProgramSlotService(
            new ProgramSlotRepository(),
            new EventRepository(),
            new ProgramSlotViewModelMapper(),
        ),
    ],

    // History - event //
    // Landingpage
    HistoryLandingPageController::class =>
    [
        new MonumentService(
            new MonumentRepository()
        ),
        new TourService(
            new TourRepository(
                new TourLanguageService(
                    new TourLanguageRepository()
                ),
                new GuideService(
                    new GuideRepository()
                ),
                new TimeSlotService(
                    new TimeSlotRepository()
                )
            )
        ),
        new TourScheduleGrouperService(),
        new EventService(
            new EventRepository()
        ),
        new HistoryTourScheduleViewModelMapper()
    ],
    // Detailpagina
    HistoryDetailPageController::class =>
    [
        new MonumentService(
            new MonumentRepository()
        ),
        new MonumentDetailService(
            new MonumentDetailRepository(
                new MonumentService(
                    new MonumentRepository()
                )
            )
        ),
        new MonumentDetailViewModelMapper()
    ],
    // Bookingpagina
    HistoryBookingPageController::class =>
    [
        new TourService(
            new TourRepository(
                new TourLanguageService(
                    new TourLanguageRepository()
                ),
                new GuideService(
                    new GuideRepository()
                ),
                new TimeSlotService(
                    new TimeSlotRepository()
                )
            )
        ),
        new MonumentService(
            new MonumentRepository()
        ),
        new HistoryBookingViewModelMapper()
    ],
    // Ticketpagina
    HistoryTicketPageController::class =>
    [
        new TourService(
            new TourRepository(
                new TourLanguageService(
                    new TourLanguageRepository()
                ),
                new GuideService(
                    new GuideRepository()
                ),
                new TimeSlotService(
                    new TimeSlotRepository()
                )
            )
        ),
        new ShoppingCartService(
            new TicketRepository()
        ),
        new HistoryTicketService(
            new TicketService(
                new TicketRepository()
            )
        ),
        new SessionService(
            new SessionRepository()
        ),
        new HistoryTicketViewModelMapper()
    ],
];