<?php 
/** @var array $groupedTours */
?>

<div class="tour-schedule-container">

    <h2 class="tour-schedule-title">
        Upcoming Tours (Last Weekend of July)
    </h2>
    <!-- Dag filter knoppen -->
    <?php include __DIR__ . '/../../components/filters/history-tour-day-filter.php'; ?>

    <!-- Tour per dag sectie -->
    <?php $firstDay = true; ?>
    <?php foreach ($groupedTours as $tourDate => $timeSlots): ?>
        <div class="day-section <?php if ($firstDay): ?>active<?php endif; ?>" data-day="<?= htmlspecialchars($tourDate) ?>">
            <?php $firstDay = false; ?>
            
            <!-- Tabel header met startlocatie --> 
            <div class="schedule-header">
                Start location - Church of St.Bavo, Grote Markt 22, 2011 RD Haarlem
            </div>

            <!-- Per tijdslot een rij --> 
            <?php foreach ($timeSlots as $timeSlotKey => $tourCards): ?>
                <div class="schedule-row">

                    <!-- Linkerkant: tijdslot --> 
                    <div class="schedule-time">
                        <?php $timeParts = explode('-', $tourCards[0]->getHistoryTourScheduleViewModel()->getFormattedTimeSlot()); ?>
                        <?= htmlspecialchars($timeParts[0]) ?>
                        <br>-</br>
                        <?= htmlspecialchars($timeParts[1]) ?>
                    </div>

                    <!-- Rechterkant: tour kaarten --> 
                    <div class="schedule-cards">
                        <?php foreach ($tourCards as $historyTourScheduleCardViewModel): ?>
                            <?php include __DIR__ . '/tour-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>