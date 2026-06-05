<!-- Hero afbeelding -->
<section class="hero">
    <img src="<?= $event->getFeaturedImageUrl() ?>"  alt="<?= $event->getEventName() ?>" class="hero-image">
</section>
    
<!-- Titel -->
<section class="title-section mt-4">
    <div class="title-wrapper">
        <div class="title-line"></div>
        <div class="text-yale-blue">Walk through history, feel the city</div>
        <div class="title-line"></div>
    </div>
</section>

<!-- Info sectie -->
<section class="info-section d-flex justify-content-center mt-4">
    <!-- Aandachttrekkende zin + Bekijk schema knop -->
    <div class="ps-5">
        <h2 class="introduction-title fs-3 fs-md-2">Take a Stroll Through Haarlem</h2>
        <a href="#tour-schedule" class="btn ghost-white-button fw-bold d-flex align-items-center justify-content-center mt-5">
            View Schedule
        </a>
    </div>

<!-- Korte introductie -->
<div class="pe-5">
        <h3 class="introduction-title fs-4 fs-md-3">Ready to discover Haarlem?</h3>
        <p class="introduction-text">At VVV Haarlem you’ll find walking routes to explore on <br> your own,
        as well as unique guided tours where a local <br> expert reveals the city’s hidden gems. 
        Choose your favorite <br> route and experience Haarlem in a truly special way.</p>
    </div>
</section>

<!-- Monumenten kaarten sectie -->
<section class="monuments-cards-container mt-5 mb-5">
    <h2 class="text-center text-yale-blue fw-semibold">Explore the Monuments Along the Walk</h2>
    
    <!-- History kaart slider  -->
    <div class="position-relative history-card-slider mt-5">
        <!-- Vorige knop -->
        <button class="slider-previous position-absolute top-50 start-0 translate-middle-y d-flex align-items-center justify-content-center ms-3">
            <i class="bi bi-arrow-left-short"></i>
        </button>

        <!-- Monument kaarten -->
        <div class="container-xl">
            <div class="card-slider">
                <!-- Monument kaarten worden ingeladen vanuit cards-history.php -->
                <?php include __DIR__ . '/../components/cards/cards-history.php'; ?>
            </div>
        </div>

        <!-- Volgende knop -->
        <button class="slider-next position-absolute top-50 end-0 translate-middle-y d-flex align-items-center justify-content-center me-3">
            <i class="bi bi-arrow-right-short"></i>
        </button>

        <!-- Navigatie stippen onder de kaarten -->
        <div class="d-flex justify-content-center gap-2 mt-3 mb-4">
            <span class="slider-dot active"></span>
            <span class="slider-dot"></span>
            <span class="slider-dot"></span>
        </div>
    </div>
</section>

<!-- Tour informatie sectie -->
<section class="tour-information-section mt-5 mb-5">
    <!-- Subkop en basis informatie -->
    <div class="mt-0">
        <h3 class="subheading-black mt-4">Walk With Us in English, Dutch or Chinese</h3>
        <p class="mt-4 mb-2">Our guided city walk is available in Dutch, English, and <br>
        Chinese. Choose the language that suits you best and enjoy <br>
        Haarlem’s highlights with a local guide.</p>
    </div>

    <!-- Tour informatie en startlocatie kaarten -->
    <div class="d-flex justify-content-between mt-4">
        <div class="left-col">
            <!-- Tour informatie kaart aanroepen -->
            <?php include __DIR__ . '/../components/history/tour-information-card.php'; ?>
        </div>

        <div class="right-col">
            <!-- Startlocatie kaart -->
            <?php
            $image = "/assets/images/history/landingpage/startpunt_stadswandeling.jpg";
            $alt = "Startlocatie stadswandeling";
            include __DIR__ .'/../components/history/info-card.php';
            ?>
        </div>
    </div>
</section>

<!-- Stadswandeling map sectie --> 
<section class="walking-route-section mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-stretch">
        <!-- Linkerkant: route kaart -->
        <div class="left-col me-4">
            <h3 class="fw-semibold mt-3">The Walking Route</h3>
            <p class="mt-4 mb-2">Explore the historic highlights of Haarlem</p>
        
         
            <?php
            $image = "/assets/images/history/landingpage/route_stadswandeling.jpg";
            $alt = "Stadswandeling route genummerd en met doorgetrokken lijn.";
            include __DIR__ .'/../components/history/info-card.php';
            ?>
        </div>

        <!-- Rechterkant: Venues & Addresses kaart --> 
        <div class="right-col">
            <?php include __DIR__ . '/../components/history/venues-card.php'; ?>
        </div>
    </div>
</section>

<!-- Schema wandeling sectie -->
<section id="tour-schedule" class="tour-schedule-section mt-5 mb-5">
    <?php include __DIR__ . '/../components/history/tour-schedule.php'; ?>
</section>

<!-- Andere evenementen ontdekken sectie -->
<section class="explore-more-events-section mt-5 mb-5 ps-5 pe-5">
    <h3 class="mb-4">Explore More Events</h3>
    
    <div class="row g-4">
        <!-- Event kaart 1 -->
        <div class="col-md-3 d-flex event-col">
            <?php
            $image = "/assets/images/stories/hero/hero-image-1.png";
            $alt = "Stories in Haarlem event";
            $title = "Stories in Haarlem";
            $description = "Discover the stories that shape Haarlem, where imagination, history, and local voices come alive across the city.";
            $link = "/stories";
            include __DIR__ . '/../components/history/explore-events-card.php'; 
            ?>
        </div>

        <!-- Event kaart 2 -->
        <div class="col-md-3 d-flex event-col">
            <?php
            $image = "/assets/images/jazz/landingPage/hero-image-2.png";
            $alt = "Haarlem Jazz event";
            $title = "Haarlem Jazz";
            $description = "Experience Haarlem Jazz, where returning festival artists bring the city to life with vibrant performances across town.";
            $link = "/jazz";
            include __DIR__ . '/../components/history/explore-events-card.php'; 
            ?>
        </div>
    </div>
</section>

<!-- Prijs informatie sectie --> 
<section class="price-information-section mt-5 ps-5 pe-5">
    <h3 class="mb-4">Prices</h3>

    <div class="d-flex gap-4">
        <!-- Kaart 1 --> 
        <?php
        $title = "Price Information";
        $items = [
            "Prices vary depending on tour times and availability.",
            "Some departures have fixed ticket rates.",
            "HaarlemPas holders receive a discount",
            "Check the full programme for detailed pricing"
        ];
        include __DIR__ . '/../components/history/price-card.php';
        ?>

        <!-- Kaart 2 --> 
        <?php
        $title = "Digital Souvenir";
        $items = [
            "Participants receive a free digital keepsake after the tour.",
            "Designed to capture the highlights of Haarlem’s history.",
            "HaarlemPas holders receive an additional exclusive element.",
            "A simple way to revisit your tour and the places you discovered."
        ];
        include __DIR__ . '/../components/history/price-card.php';
        ?>
    </div>
</section>