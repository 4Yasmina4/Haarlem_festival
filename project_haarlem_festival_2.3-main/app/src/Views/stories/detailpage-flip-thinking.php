<!-- Titel -->
<section class="detail-title-section">
    <div class="detail-title-wrapper">
        <div class="detail-title-line"></div>
        <h1 class="detail-title">
            <?= htmlspecialchars($viewModel->getSession()->getSessionName()) ?>
        </h1>
        <div class="detail-title-line"></div>
    </div>
</section>

<!-- Intro tekst -->
<section class="intro-section mb-4">
    <p class="intro-text">
        <?= htmlspecialchars($viewModel->getIntroText()) ?>
    </p>
</section>

<!-- Afbeeldingen -->
 <?php $images = $viewModel->getActImages(); ?>
<section class="detail-images-section">
    <div class="detail-images-grid">
       <img src="<?= htmlspecialchars($images[0]->getImageUrl()) ?>" 
            alt="Detail image" class="detail-image">

        <img src="<?= htmlspecialchars($images[1]->getImageUrl()) ?>" 
            alt="Detail image" class="detail-image">

        <img src="<?= htmlspecialchars($images[2]->getImageUrl()) ?>" 
            alt="Detail image" class="detail-image">
    </div>
</section>

<!-- Breadcrumb -->
<nav class="breadcrumb-nav" aria-label="breadcrumb">
    <div class="breadcrumb-line mb-4"></div>
    
    <ol class="breadcrumb ms-4">
        <li class="breadcrumb-item">
            <a href="/">Home </a>
        </li>
        <li class="breadcrumb-item">
            <a href="/stories">Stories </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            <?= htmlspecialchars($viewModel->getSession()->getSessionName()) ?>
        </li>
    </ol>
</nav>


<!-- Career Highlights (hardcoded) -->
<section class="detail-highlights-section">
    <h2 class="detail-highlights-title">Career Highlights</h2>
    <div class="detail-highlights-grid">
        <div class="highlight-card">
            <div class="highlight-card-header">
                <i class="bi bi-book highlight-card-icon"></i>
                <h3>Bestseller Author</h3>
            </div>
            <p>Berthold Gunster wrote 13 bestselling books, including "Flip Thinking," inspiring millions worldwide.</p>
        </div>
        <div class="highlight-card">
            <div class="highlight-card-header">
                <i class="bi bi-mic highlight-card-icon"></i>
                <h3>Podcast Creator</h3>
            </div>
            <p>Founder of the Flip Thinking Podcast, where guests explore dilemmas and discover new perspectives.</p>
        </div>
        <div class="highlight-card">
            <div class="highlight-card-header">
                <i class="bi bi-emoji-smile highlight-card-icon"></i>
                <h3>Theater Roots</h3>
            </div>
            <p>Former director and writer, bringing his theater background into the development of "omdenken."</p>
        </div>
        <div class="highlight-card">
            <div class="highlight-card-header">
                <i class="bi bi-globe highlight-card-icon"></i>
                <h3>International Reach</h3>
            </div>
            <p>His work has been translated into multiple languages and embraced by audiences across Europe and beyond.</p>
        </div>
    </div>
</section>

<!-- Important Episodes -->
<section class="detail-episodes-section">
    <h2 class="detail-episodes-title">Important Episode</h2>
    <div class="detail-episodes-list">
        <?php foreach ($viewModel->getEpisodes() as $episode): ?>
        <div class="episode-card">
            <div class="episode-card-image">
               <img src="<?= htmlspecialchars($episode->getEpisodeImageUrl()) ?>"
                     alt="<?= htmlspecialchars($episode->getTitle()) ?>">
            </div>
            <div class="episode-card-content">
                <p class="episode-card-title">
                    <?= htmlspecialchars($episode->getTitle()) ?>
                </p>
                <p class="episode-card-theme">
                    Theme: <?= htmlspecialchars($episode->getTheme()) ?>
                </p>
                <p class="episode-card-description">
                    <?= htmlspecialchars($episode->getDescription() ?? '') ?>
                </p>
                <p class="episode-card-number">
                    Episode <?= htmlspecialchars($episode->getEpisodeNumber() ?? '') ?> 
                    '<?= htmlspecialchars($episode->getEpisodeTitle() ?? '') ?>'
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Programma-schema -->
<section class="detail-schedule-section">
    <h2 class="detail-schedule-title">Programma-Schema</h2>

     <?php foreach ($viewModel->getSessions() as $session): ?>
        <div class="schedule-card mb-4">
            <div class="schedule-date">
                <span class="schedule-day">
                    <?= $session->getStartTime()->format('d') ?>
                </span>
                <span class="schedule-month">
                    <?= strtoupper($session->getStartTime()->format('M')) ?>
                </span>
            </div>
            <div class="schedule-info">
                <p class="schedule-name">
                    <?= htmlspecialchars($session->getSessionName()) ?>
                </p>
                <p class="schedule-age">Age: <?= htmlspecialchars($viewModel->getAct()->getAgeCategory()) ?></p>
                <p class="schedule-language">Language: <?= htmlspecialchars($viewModel->getAct()->getLanguage()) ?></p>
            </div>
            <div class="schedule-time-location">
                <div class="schedule-time">
                    <i class="bi bi-clock me-2"></i>
                    <?= $session->getStartTime()->format('H:i') ?> –
                    <?= $session->getEndTime()->format('H:i') ?>
                </div>
                <div class="schedule-location">
                    <i class="bi bi-geo-alt me-2"></i>
                    <?= htmlspecialchars($session->getLocation()) ?>
                </div>
            </div>
            <a href="/stories/ticket?sessionId=<?= $session->getSessionId() ?>" class="schedule-ticket-btn">
                <span>Buy</span> 
                <span>Ticket</span>
            </a>
        </div>
    <?php endforeach; ?>
</section>
