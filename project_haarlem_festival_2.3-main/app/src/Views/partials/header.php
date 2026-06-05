<!DOCTYPE html>
<html lang="en">
<?php 
    $file = basename($_SERVER['PHP_SELF']);
    $folder = $folder ?? '';
 
    use App\Enums\UserRole;

    $avatar = '/assets/images/default-pfp.jpg';
    if (!empty($_SESSION['userProfilePicture'])){
        $avatar = htmlspecialchars($_SESSION['userProfilePicture']);
    }
?> 
<head>  
    <title>Haarlem Festival</title>

    <!-- Bootstrap CSS --> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> 
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JS -->
    <script src="/assets/js/hero-slider.js" defer></script>

    <!-- Bootstrap Icons --> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Koulen&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    
    
    <!-- CSS per event-->
    <link rel="stylesheet" href="/assets/css/base.css">
    <?php if (!isset($folder)): ?> 
        <link rel="stylesheet" href="/assets/css/home/home.css"> 
    <?php elseif ($folder === 'stories'): ?>
        <link rel="stylesheet" href="/assets/css/stories/card.css"> 
        <link rel="stylesheet" href="/assets/css/components/cards.css">
        <link rel="stylesheet" href="/assets/css/stories/stories.css"> 
        <script src="/assets/js/programme-stories.js" defer></script>
        <script src="/assets/js/toasts.js" defer></script>
        <?php if (isset($page) && $page === 'landingpage'): ?>
            <link rel="stylesheet" href="/assets/css/stories/schedule.css"> 
            <script src="/assets/js/card-slider.js" defer></script>
        <?php elseif (isset($page) && $page === 'detailpage'): ?>
            <link rel="stylesheet" href="/assets/css/stories/detailpage.css"> 
        <?php elseif (isset($page) && $page === 'ticket'): ?>
            <link rel="stylesheet" href="/assets/css/stories/ticketpage.css"> 
            <script src="/assets/js/stories-tickets.js" defer></script>
        <?php endif; ?> 
    <?php elseif ($folder === 'home' || !isset($folder)): ?> 
        <link rel="stylesheet" href="/assets/css/home/home.css"> 
        <link rel="stylesheet" href="/assets/css/home/locations.css"> 
        <link rel="stylesheet" href="/assets/css/home/agenda.css"> 
        <link rel="stylesheet" href="/assets/css/components/cards.css"> 
        <script src="/assets/js/card-slider.js" defer></script>
        <script src="/assets/js/event-locations-filter.js"></script>
        <script src="/assets/js/agenda-toggle.js"></script>
    <?php elseif ($folder === 'shoppingcart'): ?>
        <link rel="stylesheet" href="/assets/css/shoppingcart/shoppingcart.css">
        <script src="/assets/js/toasts.js" defer></script>
    <?php elseif ($folder === 'login'): ?>
        <link rel="stylesheet" href="/assets/css/login/login.css">
    <?php elseif ($folder === 'payment'): ?>
        <link href="/assets/css/payment/payment.css" rel="stylesheet">
    <?php elseif ($folder === 'jazz'): ?> 
        <link rel="stylesheet" href="/assets/css/jazz/navbar-footer.css"> 
    <?php elseif ($folder === 'dance'): ?>
            <link rel="stylesheet" href="/assets/css/dance/DanceStylesheet.css">
    <?php elseif ($folder === 'personalProgram'): ?>
        <link rel="stylesheet" href="/assets/css/personalProgram/personalProgram.css">
    <?php elseif ($folder === 'history'): ?>
        <link rel="stylesheet" href="/assets/css/history/historybase.css">
        <link rel="stylesheet" href="/assets/css/components/cards.css">
        <!-- defer zorgt dat de JavaScript pas wordt uitgevoerd nadat de hele HTML pagina geladen is -->
        <script src="/assets/js/history/history-card-slider.js" defer></script>
        <script src="/assets/js/history/tour-day-filter.js"></script>
        <?php if (isset($page) && $page === 'landingpage'): ?>
            <link rel="stylesheet" href="/assets/css/history/landingpage.css">
            <link rel="stylesheet" href="/assets/css/history/tour-schedule.css">
        <?php elseif (isset($page) && $page === 'detailpage'): ?>
            <link rel="stylesheet" href="/assets/css/history/detailpage.css">
        <?php elseif (isset($page) && $page === 'bookingpage'): ?>
            <link rel="stylesheet" href="/assets/css/history/bookingpage.css">
        <?php elseif (isset($page) && $page === 'ticketpage'): ?>
            <link rel="stylesheet" href="/assets/css/history/ticketpage.css">
            <script src="/assets/js/history/ticket-quantity.js"></script>
            <script src="/assets/js/toasts.js" defer></script>
        <?php endif; ?>
    <?php endif; ?>
</head>
<body class="d-flex flex-column min-vh-100">
    
<header class="header">
    <nav class="w-100 navbar navbar-expand-lg px-2 py-0 align-items-center">
  
        <!-- Logo -->
        <a href="/" class="navbar-brand text-decoration-none">
            <img src="/assets/images/logo.png" alt="Haarlem Festival" height="78px">
        </a>

        <!-- Hamburgermenu -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarMenu">
            <div class="d-flex align-items-center">
            <!-- Menu -->
            <ul class="navbar-nav">
                <li class="nav-item"><a href="/" class="nav-link home-nav">Home</a></li>
                <li class="nav-item"><a href="/jazz" class="nav-link jazz-nav">Jazz</a></li>
                <li class="nav-item"><a href="/dance" class="nav-link dance-nav">DANCE!</a></li>
                <li class="nav-item"><a href="/history-landingpage" class="nav-link history-nav">History</a></li>
                <li class="nav-item"><a href="/stories" class="nav-link stories-nav">Stories</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a href="/personalProgram" class="nav-link personalProgram-nav">My Program</a></li>
                <?php endif; ?>
                
                <!-- Shoppingcart icoon-->
                <li class="nav-item shopping-nav">
                    <a href="/shoppingCart" class="position-relative">
                        <i class="cart-icon bi bi-cart-fill text-dark fs-4"></i>
                        <?php if (!empty($_SESSION['shoppingCart'])): ?>
                            <span class="cart-count"><?= count($_SESSION['shoppingCart']) ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if ($_SESSION['user_role'] === UserRole::Administrator->value): ?>
                    <li class="nav-item"><a href="/admin" class="nav-link admin-nav">Admin Panel</a></li>
                <?php endif; ?>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a href="/login" class="nav-link login-nav">login</a></li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="/users/settings" class="btn login-nav"><?= htmlspecialchars($_SESSION['username']) ?></a>
                        <a href="/users/settings" class="lang-flag me-4">
                            <img
                                src="<?= $avatar ?>"
                                alt="Profile picture"
                                class="flag-icon"
                            >
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Talen -->
            <li class="nav-item d-flex align-items-center gap-2">
                <a class="lang-flag"><img src="/assets/images/uk-flag.jpg" alt="English" class="flag-icon"></a>
                <span class="vr"></span>
                <a class="lang-flag"><img src="/assets/images/nl-flag.jpg" alt="Dutch" class="flag-icon"></a>
            </li>
            </ul>
        </div>
    </nav>
</header>
