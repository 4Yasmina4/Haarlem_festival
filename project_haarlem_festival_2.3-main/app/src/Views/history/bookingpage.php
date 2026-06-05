<!-- Hero afbeelding -->
<section class="hero">
    <img src="/assets/images/history/bookingpage/hero_image.png"
         class="hero-image"
         alt="Group of people walking on a sunny day in the woods.">
</section>

<!-- Titel en breadcrumbs --> 
<section class="mt-4">
    <div class="title-wrapper">
        <!-- Rij 1: linker lijn met bredcrumbs eronder-->
        <div class="d-flex flex-column">
            <div class="title-line"></div>
            <nav class="breadcrumb-nav" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/history-landingpage">A walk through history</a>
                    </li>
                    <li class="breadcrumb-item active">
                        Booking Tickets
                    </li>
                </ol>
            </nav>  
        </div>

        <!-- Titel -->
        <div class="text-yale-blue">
            Book Your Haarlem City Walk
        </div>

        <!-- Rechterlijn -->
        <div class="title-line"></div>
    </div>
</section>

<!-- Introductie sectie-->
<section class="booking-intro-section justify-content-start">
    <h2 class="booking-intro-title">Reserve your guided walk through Haarlem’s historic highlights</h2>
    <p class="booking-intro-text mb-5">Secure your spot for a guided walk through Haarlem’s historic courtyards, churches, and landmarks.</p>
    <p class="booking-intro-text mb-5">Each tour lasts approximately 2.5 hours, including a short break with refreshments at the Jopenkerk. 
       All tours start at the Church of St. Bavo and are guided by experienced storytellers who bring Haarlem’s history to life.</p>
    <p class="booking-intro-text mb-5">
        With <strong>limited seats available</strong> (12 participants per group), <strong>reservations are mandatory.</strong>
        Choose your preferred time slot and ticket type, and join us for an unforgettable walk through Haarlem’s past.
    </p>

    <!-- Book now knop -->
    <a href="/history-landingpage/booking/tickets" class="booking-btn">Book Now</a>
</section>

<!-- Ticket & Reservations sectie-->
<section class="ticket-reservation-section justify-content-start">
    <h2 class="ticket-reservation-title">Ticket & Reservations</h2>

    <div class="d-flex flex-column mt-4 gap-4 booking-cards-container">
        <!-- Kaart 1: ticket types -->
        <?php
        $cardClass = 'booking-info-card-sm';
        $cardInnerClass = 'booking-info-card-inner-sm';
        $cardTitle = 'Ticket Types';
        $bulletPoints = [
            'Regular ticket: ' . $historyBookingViewModel->getFormattedRegularPrice(),
            'Family ticket (max. 4 persons): ' . $historyBookingViewModel->getFormattedFamilyPrice(),
            'Includes one drink per person during the break'
        ];
        unset($textLines);
        include __DIR__ . '/../components/history/booking-info-card.php';
        ?>

        <!-- Kaart 2: belangrijke informatie -->
        <?php
        $cardClass = 'booking-info-card-md';
        $cardInnerClass = 'booking-info-card-inner-md';
        $cardTitle = 'Important Information';
        $bulletPoints = [
            'Starting point: ' . $historyBookingViewModel->getStartMonument()->getMonumentName(),
            'Duration: approx. 2.5 hours',
            'Minimum age: 12 years old',
            'No strollers allowed',
            'Groups: 12 participants + 1 guide',
            'Break location: ' . $historyBookingViewModel->getStartMonument()->getMonumentName()
        ];
        unset($textLines);
        include __DIR__ . '/../components/history/booking-info-card.php';
        ?>

        <!-- Kaart 3: Beschikbare tijdsloten -->
        <?php
        $cardClass = 'booking-info-card-lg';
        $cardInnerClass = 'booking-info-card-inner-lg';
        $cardTitle = 'Available Time Slots - Last Weekend of July';
        $textLines = [];
        foreach ($historyBookingViewModel->getFormattedGroupedTimeSlots() as $date => $times)
        {
            $textLines[] = '<strong>' . htmlspecialchars($date) . '</strong>';
            $textLines[] = $times;
        }

        unset($bulletPoints);
        include __DIR__ . '/../components/history/booking-info-card.php';
        ?>
    </div>
</section>

<!-- Locations section -->
<section class="booking-location-section">
    <h2 class="booking-location-title">Locations</h2>
    
    <div class="d-flex mt-4 gap-5 booking-cards-container">
        <!-- Kaart 1: Start locatie --> 
        <?php
        $locationTitle = 'Starting Point';
        $locationName = $historyBookingViewModel->getStartMonument()->getMonumentName();
        $locationAddress = $historyBookingViewModel->getStartMonument()->getMonumentLocation();
        include __DIR__ . '/../components/history/booking-location-card.php';
        ?>

        <!-- Kaart 2: Pauzeer locatie --> 
        <?php
        $locationTitle = 'Break Point';
        $locationName = $historyBookingViewModel->getBreakMonument()->getMonumentName();
        $locationAddress = $historyBookingViewModel->getBreakMonument()->getMonumentLocation();
        include __DIR__ . '/../components/history/booking-location-card.php';
        ?>
    </div>

    <div class="mt-4 booking-cards-container">
        <!-- Kaart abeelding -->
        <?php
            $image = '/assets/images/history/bookingpage/start_break_points_image.jpg';
            $alt = 'Start and break points of the city walk';
            $isLight = false;
            $showHover = false;
            include __DIR__ . '/../components/history/monument-map-card.php';
        ?>

        <!-- Book now knop -->
        <a href="/history-landingpage/booking/tickets" class="booking-btn mt-5 mb-5">Book Now</a>
    </div>
</section>