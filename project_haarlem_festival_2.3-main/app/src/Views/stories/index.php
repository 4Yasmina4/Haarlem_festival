<?php include __DIR__ . '/../partials/alerts.php'; ?>

<!-- Hero -->
    <header class="header-hero d-flex align-items-center justify-content-center flex-nowrap py-4">
        <h1 class="hero-title text-white d-flex align-items-center gap-md-4 mb-0 text-nowrap">Stories in Haarlem</h1>
    </header>

    <div class="hero-images position-relative">
        <img src="/assets/images/stories/hero/hero-image-1.png" alt="Haarlem Festival" class="w-100 img-fluid hero-image-1 active">
        <img src="/assets/images/stories/hero/hero-image-2.png" alt="Haarlem Festival" class="w-100 img-fluid hero-image-2 position-absolute top-0 start-0">
        <img src="/assets/images/stories/hero/hero-image-3.png" alt="Haarlem Festival" class="w-100 img-fluid hero-image-3 position-absolute top-0 start-0">

        <div class="position-absolute bottom-0 start-50 translate-middle-x mb-4">
            <a href="#schedule" class="btn hero-btn">
                Check the schedule <i class="bi bi-chevron-down"></i>
            </a>
        </div>
    </div>

    
<!-- Intro tekst -->
<section class="intro-section mb-4">
    <h4 class="intro-text mb-3">
        Stories in Haarlem is a weekend of storytelling and live podcasts across the city. 
    </h4>
    <p class="intro-text">
        Over four days, audiences are invited to discover powerful voices, intimate histories, and creative conversations that bring people together. 
        From hidden corners to touching stories like the Ten Boom family’s legacy, each story highlights courage and the joy of shared experience.
    </p>
</section>


<!-- Cards -->
<?php include __DIR__ . '/../components/cards/cards-stories.php'; ?>

<!-- Schedule -->
<?php include __DIR__ . '/schedule.php'; ?>

<!-- Explore more events sectie -->
<div class="explore-section mt-5 p-4">
    <div class="container">
        <h2 class="text-center mb-4">Explore more events</h2>
        
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <!-- history -->
                <a href="/history-landingpage" class="card history-explore-card position-relative text-decoration-none">
                    <div class="card-default">
                        <img src="/assets/images/home/history.png" class="card-img" alt="History event">
                        <div class="card-body text-center">
                            <button class="btn default-btn card-btn-wrapper d-flex justify-content-center gap-2">
                                Explore History <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- hover -->
                    <div class="card-hover">
                        <div class="card-body text-center">
                            <h3 class="text-white fw-bold mb-2">History</h3>
                            <p class="text-white">Discover the past that shaped Haarlem, where hidden stories and historic places come to life!</p>
                            <button class="btn hover-btn mt-3 card-btn-wrapper d-flex justify-content-center gap-2">
                                Explore History <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Prices sectie -->
<div class="prices-section">
    <h2 class="text-center mb-4">Prices</h2>

    <div class="prices-cards">
        <div class="price-card">
            <h3>Prices variation</h3>
            <ul>
                <li>Prices vary depending on acts en venues.</li>
                <li>Some venues have fixed ticket prices.</li>
                <li>Discounts available with HaarlemPas</li>
                <li>Check the full programme for detailed prices.</li>
            </ul>
        </div>
        
        <div class="price-card">
            <h3>Pay as you like</h3>
            <ul>
                <li>Some events are pay as you like to keep the festival accesible.</li>
                <li>Haarlempas holders receive additional reduction.</li>
            </ul>
        </div>
    </div>

</div>
