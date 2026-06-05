<?php
use App\ViewModels\Home\ProgramSlotViewModel;

/** @var ProgramSlotViewModel[] $programSlots */

// ProgramSlots groeperen op datum en eventId
$programSlotsByDate = [];
foreach ($programSlots as $programSlotViewModel)
{
    $date = $programSlotViewModel->getFormattedDate();
    $eventId = $programSlotViewModel->getEvent()->getEventId();

    $programSlotsByDate[$date][$eventId][] = $programSlotViewModel;
}

// Array sorteren op basis van de key datum
ksort($programSlotsByDate);
?>

<div class="agenda-container">
    <?php foreach ($programSlotsByDate as $date => $dateSlots):
        // Eerste eventtype groep pakken
        $firstEventType = reset($dateSlots);
        // Eerste tijdslot pakken
        $firstSlot = $firstEventType[0];

        $dayId = 'agenda-day-' . $date;
    ?>

        <!-- Dag blok bovenaan -->
        <div class="agenda-day-header" data-target="<?= $dayId ?>">
            <span class="agenda-day-date"><?= $firstSlot->getFormattedDay() ?></span>
            <span class="agenda-toggle-icon">∨</span>
        </div>

        <!-- Event blokken -->
        <div class="agenda-events" id="<?= $dayId ?>">

            <!-- Vorm met eventnaam -->
            <?php foreach ($dateSlots as $eventTypeSlots): ?>
                <div class="agenda-event-card">
                    <div class="agenda-event-pentagon">
                        <span><?= htmlspecialchars($eventTypeSlots[0]->getLabel()) ?></span>
                    </div>

                    <!-- Informate event -->
                    <div class="agenda-event-info">
                        <div class="agenda-event-items">
                            <i class="bi bi-clock-fill"></i>
                            
                            <?php foreach ($eventTypeSlots as $slot): ?>
                                <span><?= $slot->getFormattedTimeRange() ?></span>
                            <?php endforeach; ?>
                        </div>
                        <p><?= htmlspecialchars($eventTypeSlots[0]->getProgramSlotDescription()) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Dag blok onderaan -->
        <div class="agenda-day-bottom agenda-day-header" data-target="<?= $dayId ?>">
            <span class="agenda-day-date"><?= $firstSlot->getFormattedDay() ?></span>
            <span class="agenda-toggle-icon">∨</span>
        </div>

    <?php endforeach; ?>
</div>