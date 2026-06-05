<?php
/** @var App\ViewModels\History\HistoryTourScheduleCardViewModel $historyTourScheduleCardViewModel */
$historyTourScheduleViewModel = $historyTourScheduleCardViewModel->getHistoryTourScheduleViewModel();
?>

<div class="tour-card">
    <!-- Header -->
    <div class="tour-card-header">
        <div class="tour-language">
            <?= htmlspecialchars($historyTourScheduleViewModel->getTourLanguage()) ?> Tour
        </div>
    </div>

    <!-- Tour kaart inhoud --> 
    <div class="tour-card-info">
        <!-- Beschikbare tours -->
        <p><?= htmlspecialchars($historyTourScheduleCardViewModel->getAvailableTours()) ?> available</p>
        
        <!-- Prijzen -->
        <p>Price:</p>
        <ul class="tour-card-prices-list">
            <li>€<?= htmlspecialchars($historyTourScheduleViewModel->getFormattedRegularPrice()) ?></li>
            <li>€<?= htmlspecialchars($historyTourScheduleViewModel->getFormattedFamilyPrice()) ?></li>
        </ul>

        <!-- Gidsen + aantal plekken -->
        <p>Guide(s): 
            <?= htmlspecialchars($historyTourScheduleViewModel->getGuideName()) ?>
        </p>

        <p>Seats per tour:
            <?= htmlspecialchars($historyTourScheduleViewModel->getNumberOfSeats()) ?>
        </p>

        <!-- Maatregelen -->
        <div class="tour-card-restrictions">
            <?= $historyTourScheduleViewModel->getFormattedRestrictions() ?>
        </div>
    </div>

    <!-- Koop tickets knop --> 
    <div class="tour-card-footer">
        <a href="/history-landingpage/booking" class="tour-card-btn">Buy tickets</a>
    </div>
</div>