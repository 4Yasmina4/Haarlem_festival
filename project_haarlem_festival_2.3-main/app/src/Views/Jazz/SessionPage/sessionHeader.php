<?php
$name = $session->getSessionName();
$basePath = $_SERVER['DOCUMENT_ROOT'] . "/assets/images/jazz/sessions/{$name}/hero-image.";
$extensions = ['jpg', 'jpeg', 'png', 'webp'];

$heroImage = null;
foreach ($extensions as $ext) {
    if (file_exists($basePath . $ext)) {
        $heroImage = "/assets/images/jazz/sessions/{$name}/hero-image.{$ext}";
        break;
    }
}
?>

<div class="container-fluid">
    <div class="row session-header">
        <div id="left-side" class="col col-6">
            <div id="breadcrumbs">
                <a href="/">Home</a> &gt; 
                <a href="/jazz">Jazz</a> &gt; 
                <span><?= $session->getSessionName(); ?></span>
            </div>
            <div id="session-info">
                <h1><?=  $session->getSessionName(); ?></h1> 
                
                <div class="row">
                <h4><i class="bi bi-calendar-event detail-page-icon"></i> <?= $session->getStartTime()->format('l F jS, H:i'); ?> </h4>
                </div>
                <div class="row">
                    <h4 class="col col-auto">€ <?= number_format($session->getPrice(), 2) ?></h4>
                    <h4 class="col col-auto"><i class="bi bi-geo-alt-fill detail-page-icon"></i> <?= $session->getLocation(); ?></h4>
                </div>

                <p><?= $session->getDescription(); ?></p>
            </div>
        </div>
        <div id="right-side" class="col col-6">
            <?php if ($heroImage): ?>
                <img class="detail-page-image rounded-corner" src="<?= $heroImage ?>" alt="<?= $name ?>">
            <?php endif; ?>
            <?php if ($jazzActDetail): ?>
                <div class="socials">
                    <?php if ($jazzActDetail->getFacebookLink()): ?>
                        <a href="<?= $jazzActDetail->getFacebookLink() ?>">
                            <i class="bi bi-facebook"></i>
                            &nbsp;Facebook
                        </a>
                    <?php endif; ?>

                    <?php if ($jazzActDetail->getWebsiteLink()): ?>
                        <a href="<?= $jazzActDetail->getWebsiteLink() ?>">
                            <i class="bi bi-globe"></i>
                            &nbsp;Website
                        </a>
                    <?php endif; ?>

                    <?php if ($jazzActDetail->getSpotifyLink()): ?>
                        <a href="<?= $jazzActDetail->getSpotifyLink() ?>">
                            <i class="bi bi-spotify"></i>
                            &nbsp;Spotify
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>