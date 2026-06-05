<?php
$pxPerMinute = 2; // 1 hour = 120px

function minutesFromStart(DateTime $time, int $startHour): int {
    return ((int)$time->format('H') - $startHour) * 60 + (int)$time->format('i');
}
?>

<div class="text-center text-black p-3" style="background: #0B161E;">
    <div class="w-75 text-center mx-auto" style="background: #FFE299;">
        <h4 class="pt-5" style="font-family: Koulen; font-size: 45px;">Shedule</h4>
        <?php if (isset($days)) : ?>
            <ul class="nav nav-tabs" id="scheduleTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="friday-scheduleTab" data-bs-toggle="tab" data-bs-target="#friday-scheduleTab-pane" type="button" role="tab" aria-controls="friday-scheduleTab-pane" aria-selected="true">Friday</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="saturday-scheduleTab" data-bs-toggle="tab" data-bs-target="#saturday-scheduleTab-pane" type="button" role="tab" aria-controls="saturday-scheduleTab-pane" aria-selected="false">Saturday</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="sunday-scheduleTab" data-bs-toggle="tab" data-bs-target="#sunday-scheduleTab-pane" type="button" role="tab" aria-controls="sunday-scheduleTab-pane" aria-selected="false">Sunday</button>
                </li>
            </ul>
            <div class="tab-content" id="scheduleTabContent" style="background: #FFF8E6;">

                <!-- Friday -->
                <div class="tab-pane fade show active" id="friday-scheduleTab-pane" role="tabpanel" aria-labelledby="friday-scheduleTab" tabindex="0">
                    <?php $schedule = $schedules['2026-07-24'] ?? null; ?>

                    <?php if ($schedule): ?>
                        <?php require __DIR__ . '/scheduleGrid.php'; ?>
                    <?php else: ?>
                        <p>No schedule available for Friday.</p>
                    <?php endif; ?>
                </div>
                <!-- Saturday -->
                <div class="tab-pane fade" id="saturday-scheduleTab-pane" role="tabpanel" aria-labelledby="saturday-scheduleTab" tabindex="0">
                    <?php $schedule = $schedules['2026-07-25'] ?? null; ?>

                    <?php if ($schedule): ?>
                        <?php require __DIR__ . '/scheduleGrid.php'; ?>
                    <?php else: ?>
                        <p>No schedule available for Saturday.</p>
                    <?php endif; ?>
                </div>
                <!--Sunday -->
                <div class="tab-pane fade" id="sunday-scheduleTab-pane" role="tabpanel" aria-labelledby="sunday-scheduleTab" tabindex="0">
                    <?php $schedule = $schedules['2026-07-26'] ?? null; ?>

                    <?php if ($schedule): ?>
                        <?php require __DIR__ . '/scheduleGrid.php'; ?>
                    <?php else: ?>
                        <p>No schedule available for Sunday.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <p>Failed to load schedule</p>
        <?php endif; ?>
    </div>
</div>
