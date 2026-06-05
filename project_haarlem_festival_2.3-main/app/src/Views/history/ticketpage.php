<!-- Titel --> 
<section class="tickets-header">
    <h1 class="tickets-header-title">Tickets</h1>
</section>

<!-- Breadcrumbs --> 
<section class="ps-5 pe-5 mt-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="/history-landingpage">A walk through history</a>
            </li>

            <li class="breadcrumb-item">
                <a href="/history-landingpage/booking">Booking tickets</a>
            </li>

            <li class="breadcrumb-item active">
                Buying Tickets
            </li>
        </ol>
    </nav>
</section>

<!-- Intro sectie -->
<section>
    <div class="d-flex ticket-intro-wrapper">
        <div class="ticket-intro-blue-left"></div>
        <div class="ticket-intro-periwinkle-left"></div>

        
        <div class="ticket-intro-inner">
            <h2 class="ticket-intro-title mt-4">Tickets & Reservations</h2>
            <p class="ticket-intro-text mt-4">
                Choose your preferred date, time, and tour language, then select the tickets for your City Walk.
            </p>
            <p class="ticket-intro-text">
                All tours have fixed prices and limited availability to ensure small, guided groups.  
            </p>
            <p class="ticket-intro-text">
                We only request the information required to deliver your tickets and keep you updated about your reservation. 
                Your details are used exclusively for this purpose.
            </p>
        </div>

        <div class="ticket-intro-periwinkle-right"></div>
        <div class="ticket-intro-blue-right"></div> 
    </div>   
</section>

<!-- Tickets kopen sectie -->
<section class="buy-ticket-section">
    <h2 class="buy-ticket-section-title mt-4">Buy your tickets</h2>

    <!-- Toastmelding -->
    <?php include __DIR__ . '/../partials/alerts.php'; ?>
    
    <div class="buy-ticket-container">
        <div class="d-flex flex-column gap-3">
            <!-- Progress indicator -->
            <div class="d-flex align-items-center gap-3 mb-3 justify-content-center"> 
                <?php
                $currentStep = 1;
                include __DIR__ . '/../components/progressindicator/progress-indicator.php';
                ?>
            </div>

            <h4 class="choose-ticket-tile">Choose Your Ticket</h4>
            <h5 class="mb-5">Select your date, time, language, and ticket type and quantity to continue.</h5>

            <!-- Reguliere ticket -->
            <?php 
            $ticketTypeName = 'Regular ticket';
            $ticketTypeSub = '12+';
            $ticketPriceValue = $historyTicketViewModel->getFormattedRegularPrice();
            $ticketPrice = $historyTicketViewModel->getFormattedRegularPrice();
            $maxQuantity = 12;
            $ticketType = 'regular';
            include __DIR__ . '/../components/history/ticket-row.php';
            ?>

            <!-- Familie ticket -->
            <?php 
            $ticketTypeName = 'Family ticket';
            $ticketTypeSub = '(4 persons)';
            $ticketPriceValue = $historyTicketViewModel->getFormattedFamilyPrice();
            $ticketPrice = $historyTicketViewModel->getFormattedFamilyPrice();
            $maxQuantity = 3;
            $ticketType = 'family';
            include __DIR__ . '/../components/history/ticket-row.php';
            ?>

            <!-- Totale bedrag --> 
            <div class="your-total-section">
                <p class="your-total-label">Your Total</p>
                <p class="your-total-amount">€0.00</p>
            </div>
        </div>
    </div>
</section>