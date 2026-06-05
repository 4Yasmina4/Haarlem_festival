<!-- Hero -->
<header class="header-hero d-flex align-items-center justify-content-center flex-nowrap py-4">
    <h1 class="hero-title text-white d-flex align-items-center gap-md-4 mb-0 text-nowrap">Stories Tickets</h1>
</header>


<!-- Breadcrumb -->
<nav class="breadcrumb-nav" aria-label="breadcrumb">    
    <ol class="breadcrumb mt-4 ms-4">
        <li class="breadcrumb-item">
            <a href="/">Home </a>
        </li>
        <li class="breadcrumb-item">
            <a href="/stories">Stories </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            Stories Tickets
        </li>
    </ol>
</nav>

<!-- Info block -->
<section class="tickets-info-section py-3">
    <div class="container">
        <div class="tickets-info-wrapper mx-auto p-3">
            <h2 class="mb-4">Tickets Information</h2>

            <p>
                Explore the available acts and choose the tickets that fit your interests.
                Prices vary per act and venue. Some sessions are regular paid events,
                while others follow a Pay As You Like model to keep the festival accessible for everyone.
            </p>
            <p>
                To complete your booking, we only ask for the information needed to deliver your tickets
                and keep you informed about your reservation. Your personal details are used solely for this purpose.
            </p>
    </div>
</section>
 
<!-- Toastmelding -->
<?php include __DIR__ . '/../partials/alerts.php'; ?>

<!-- Koop Ticket -->
<section class="ticket-wrapper p-5">
    <h1 class="ticket-heading mb-2">Ticket</h1>
    <p class="ticket-subtext mb-4">Choose the number of tickets and proceed to payment.</p>

    <!-- Ticket kaart -->
    <div class="ticket-card mb-4">

        <!-- Sessie naam -->
        <p class="ticket-name mb-2"><?= htmlspecialchars($session->getSessionName()) ?></p>

        <!-- Tijd en taal -->
        <div class="ticket-details mb-2">
            <div class="ticket-details-item">
                <i class="bi bi-clock"></i>
                <span><?= $session->getStartTime()->format('d M, H:i') ?> – <?= $session->getEndTime()->format('H:i') ?></span>
            </div>
            <div class="ticket-details-item">
                <i class="bi bi-globe"></i>
                <span><?= htmlspecialchars($act->getLanguage()) ?></span>
            </div>
        </div>

        <hr class="ticket-divider">

        <!-- Hoeveelheid en prijs -->
        <div class="ticket-bottom">

            <!-- Selecteer ticket hoeveelheid -->
            <div class="ticket-quantity">
                <span class="ticket-quantity-label">Ticket amount</span>
                <div class="ticket-quantity-controls">
                    <button type="button" class="quantity-minus">−</button>
                    <span class="quantity-count">0</span>
                    <button type="button" class="quantity-plus" data-max="8">+</button>
                </div>
            </div>

            <!-- Prijs per ticket -->
            <div class="ticket-price">
                <p class="ticket-amount">€<?= number_format($session->getPrice(), 2) ?></p>
                <p class="per-ticket">per ticket</p>
            </div>
        </div>
    </div>

    <!-- Totale prijs -->
    <div class="ticket-total mb-3">
        <span><strong>Your total:</strong> <span class="total-amount">€0.00</span></span>
    </div>

    <!-- Ticket in shoppingcart toevoegen-->
    <form id="addToCartForm" action="/stories/ticket/add" method="post">
        <input type="hidden" name="sessionId" value="<?= $session->getSessionId() ?>">
        <input type="hidden" name="quantity" id="quantityInput" value="0">
        
        <div class="shopping-cart">
            <button type="submit" class="shopping-cart-btn mt-4">Add to cart</button>
        </div>
    </form>
</section>