<?php
// Eerst autoloader laden
require __DIR__ . '/../vendor/autoload.php';

// session_start() moet worden aangeroepen voordat er uitvoer of headers worden verzonden
session_start();
/**
 * Dit is de centrale routehandler van de applicatie.
 * Deze gebruikt FastRoute om URL's aan controllermethoden te koppelen.
 */

// Dependencies bestand laden
$dependencies = require __DIR__ . '/../src/Dependencies/dependencies.php';

use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;
use App\Enums\UserRole;

if(!isset($_SESSION['user_role'])){
    $_SESSION['user_role'] = UserRole::Visitor->value;
}

    // Definieer de routes voor de applicatie //
    $dispatcher = simpleDispatcher(function (RouteCollector $router) {
    $router->addRoute('GET', '/', ['App\Controllers\HomeController', 'showHomePage']);
  
    // Authenticatie //
    $router->addRoute('GET', '/login', ['App\Controllers\LoginController', 'showLogin']);
    $router->addRoute('POST', '/login', ['App\Controllers\LoginController', 'login']);
    $router->addRoute('GET', '/register', ['App\Controllers\LoginController', 'showRegister']);
    $router->addRoute('POST', '/register', ['App\Controllers\LoginController', 'register']);
    $router->addRoute('POST', '/logout', ['App\Controllers\LoginController', 'logout']);
    
    // stories page
    $router->addRoute('GET', '/stories', ['App\Controllers\Stories\StoriesLandingPageController', 'showLandingPage']); 
    $router->addRoute('GET', '/stories/detail', ['App\Controllers\Stories\StoriesDetailPageController', 'showDetailPage']);
    $router->addRoute('GET', '/stories/ticket', ['App\Controllers\Stories\StoriesTicketPageController', 'showTicketPage']);
    $router->addRoute('POST', '/stories/ticket/add', ['App\Controllers\Stories\StoriesTicketPageController', 'addTicketToShoppingCart']);

    $router->addRoute('GET', '/jazz', ['App\Controllers\JazzController', 'showLandingPage']);  
    $router->addRoute('GET', '/jazz/session/{sessionId}', ['App\Controllers\JazzController', 'showSession']);
    $router->addRoute('GET', '/jazz/addTickets/{sessionId}', ['App\Controllers\JazzController', 'addTicket']);

    // dance page
    $router->addRoute('GET', '/dance', ['App\Controllers\DanceController', 'showLandingPage']);
    $router->addRoute('GET', '/dance/session/{sessionId}', ['App\Controllers\DanceController', 'showSession']);
    $router->addRoute('GET', '/dance/addTicket/{sessionId}', ['App\Controllers\DanceController', 'addTicket']);
  
    $router->addRoute('GET', '/admin', ['App\Controllers\AdminController', 'showPanel']);

    $router->addRoute('GET', '/admin/session', ['App\Controllers\TicketManagementController', 'showTicketManagement']);
    $router->addRoute('POST', '/admin/session/create', ['App\Controllers\TicketManagementController', 'createSession']);
    $router->addRoute('POST', '/admin/session/edit', ['App\Controllers\TicketManagementController', 'editSession']);
    $router->addRoute('POST', '/admin/session/delete', ['App\Controllers\TicketManagementController', 'deleteSession']);
  
    $router->addRoute('GET', '/forgotPassword', ['App\Controllers\LoginController', 'showForgotPassword']);
    $router->addRoute('POST', '/forgotPassword', ['App\Controllers\LoginController', 'forgotPassword']);
    $router->addRoute('GET', '/resetPassword', ['App\Controllers\LoginController', 'showResetPassword']);
    $router->addRoute('POST', '/resetPassword', ['App\Controllers\LoginController', 'resetPassword']);

    // Users //
    $router->addRoute('GET', '/users', ['App\Controllers\UserManagementController', 'showAllUsers']);
    $router->addRoute('GET', '/users/create', ['App\Controllers\UserManagementController', 'showCreateForm']);
    $router->addRoute('POST', '/users/create', ['App\Controllers\UserManagementController', 'createUser']);
    $router->addRoute('GET', '/users/settings', ['App\Controllers\UserManagementController', 'showUserSettings']);
    $router->addRoute('POST', '/users/settings', ['App\Controllers\UserManagementController', 'saveUserSettings']);
    $router->addRoute('GET', '/users/{userId}', ['App\Controllers\UserManagementController', 'showUserDetails']);
    $router->addRoute('GET', '/users/{userId}/delete', ['App\Controllers\UserManagementController', 'showDeletePage']);
    $router->addRoute('POST', '/users/{userId}/delete', ['App\Controllers\UserManagementController', 'deleteUser']);
    $router->addRoute('GET', '/users/{userId}/edit', ['App\Controllers\UserManagementController', 'showEditForm']);
    $router->addRoute('POST', '/users/{userId}/edit', ['App\Controllers\UserManagementController', 'updateUser']);

    $router->addRoute('GET', '/admin/users', ['App\Controllers\UserManagementController', 'showAllUsers']);
    $router->addRoute('GET', '/admin/users/create', ['App\Controllers\UserManagementController', 'showCreateForm']);
    $router->addRoute('POST', '/admin/users/create', ['App\Controllers\UserManagementController', 'createUser']);
    $router->addRoute('GET', '/admin/users/{userId}', ['App\Controllers\UserManagementController', 'showUserDetails']);
    $router->addRoute('GET', '/admin/users/{userId}/delete', ['App\Controllers\UserManagementController', 'showDeletePage']);
    $router->addRoute('POST', '/admin/users/{userId}/delete', ['App\Controllers\UserManagementController', 'deleteUser']);
    $router->addRoute('GET', '/admin/users/{userId}/edit', ['App\Controllers\UserManagementController', 'showEditForm']);
    $router->addRoute('POST', '/admin/users/{userId}/edit', ['App\Controllers\UserManagementController', 'updateUser']);
    $router->addRoute('GET', '/api/users/search', ['App\Controllers\UserApiController', 'searchUsers']);

    // Orders
    $router->addRoute('GET', '/admin/orders', ['App\Controllers\OrderManagementController', 'showOrders']);
    $router->addRoute('GET', '/admin/orders/{orderId}', ['App\Controllers\OrderManagementController', 'showOrderDetails']);
    $router->addRoute('GET', '/admin/orders/{orderId}/export', ['App\Controllers\OrderManagementController', 'exportOrderCsv']);
    $router->addRoute('POST', '/admin/orders/export', ['App\Controllers\OrderManagementController', 'exportMultipleOrdersCsv']);

    // Winkelwagen //
    $router->addRoute('GET', '/shoppingCart', ['App\Controllers\ShoppingCartController', 'showShoppingCartItems']);
    $router->addRoute('POST', '/shoppingCart/addTicket', ['App\Controllers\ShoppingCartController', 'addTicketToShoppingCart']);
    $router->addRoute('POST', '/shoppingCart/deleteTicket', ['App\Controllers\ShoppingCartController', 'deleteTicketFromShoppingCart']);
    $router->addRoute('POST', '/shoppingCart/clear', ['App\Controllers\ShoppingCartController', 'clearShoppingCart']);
  
    //Payment
    $router->addRoute('GET', '/checkout', ['App\Controllers\PaymentController', 'checkout']);
    $router->addRoute('GET', '/payment/success' , ['App\Controllers\PaymentController', 'successPayment']);
    $router->addRoute('GET', '/payment/{orderId}', ['App\Controllers\PaymentController', 'showCheckoutPage']);
    $router->addRoute('POST', '/payment/process', ['App\Controllers\PaymentController', 'processPayment']);

    // Personal Program
    $router->addRoute('GET', '/personalProgram', ['App\Controllers\PersonalProgramController', 'showPersonalProgram']);

    // Ticket Scanner
    $router->addRoute('GET', '/tickets/scan/{qrCode}', ['App\Controllers\TicketScannerController', 'scanTicket']);
    
    // History - event //
    $router->addRoute('GET', '/history-landingpage', ['App\Controllers\History\HistoryLandingPageController', 'showLandingPage']);
    $router->addRoute('GET', '/history-landingpage/detailpage/{monumentId}', ['App\Controllers\History\HistoryDetailPageController', 'showDetailPage']);
    $router->addRoute('GET', '/history-landingpage/booking', ['App\Controllers\History\HistoryBookingPageController', 'showBookingPage']);
    $router->addRoute('GET', '/history-landingpage/booking/tickets', ['App\Controllers\History\HistoryTicketPageController', 'showTicketPage']);
    $router->addRoute('POST', '/history-landingpage/booking/tickets/add', ['App\Controllers\History\HistoryTicketPageController', 'addTicketToShoppingCart']);
});


/**
 * Haal de aanvraagmethode en URI op uit de servervariabelen en roep de dispatcher aan.
 */
$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = strtok($_SERVER['REQUEST_URI'], '?');
$routeInfo = $dispatcher->dispatch($httpMethod, $uri);

/**
 * Schakel het resultaat van de dispatcher in en roep de juiste controllermethode aan indien gevonden
 */
switch ($routeInfo[0]) {
    // Routes die niet gevonden worden afhandelen
    case FastRoute\Dispatcher::NOT_FOUND:
        http_response_code(404);
        echo 'Not Found';
        break;
    // Verwerk routes die zijn aangeroepen met de verkeerde HTTP-methode
    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        http_response_code(405);
        echo 'Method Not Allowed';
        break;
    // Verwerk gevonden routes
    case FastRoute\Dispatcher::FOUND:
        $class = $routeInfo[1][0];
        $method = $routeInfo[1][1];
        $vars = $routeInfo[2];

        // Controleren of de controller dependencies heeft in het dependencies bestand
        if (isset($dependencies[$class]))
        {
            // Haal de dependencies op voor deze controller
            $controllerDependencies = $dependencies[$class];
        } else {
            // Als de controller geen dependencies heeft, Geef een lege array
            $controllerDependencies = [];
        }

        // Controller aanmaken met de dependencies als argumenten voor de constructor
        $controller = new $class(...$controllerDependencies);

        // Roep de juiste methode op de controller aan met de URL-parameters
        $controller->$method(...array_values($vars));
        break;
}
