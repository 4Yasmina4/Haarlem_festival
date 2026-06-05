

<section id="schedule">

<?php $first = true; ?>

<h4 class="fw-bold">Event Schedule</h4>

<div id="dayMenu">
    <?php foreach ($days as $day => $sessionsOfDay): ?>
        <button 
            onclick="showDay('<?= $day ?>', this)"
            class="<?= $first ? 'active' : '' ?>">
            <?= (new DateTime($day))->format("l") ?>
        </button>
    <?php $first = false; endforeach; ?>
</div>

<?php $first = true; ?>
<?php foreach ($days as $day => $sessionsOfDay): ?>
    <div class="daySchedule"
         id="day-<?= $day ?>"
         style="<?= $first ? '' : 'display:none' ?>">
         
        <div class="timeline"></div>

    </div>
<?php $first = false; endforeach; ?>

</section>

<?php
$filteredDays = [];
foreach ($days as $day => $sessionsOfDay) {
    $filteredSessions = [];
    foreach ($sessionsOfDay as $session) {
        if (strtolower(trim($session->getDescription() ?? '')) !== 'all-access pass') {
            $filteredSessions[] = $session;
        }
    }

    $filteredDays[$day] = $filteredSessions;
}
?>

<script>
const allDays = <?= json_encode($filteredDays) ?>;
</script>

<script src="assets/js/jazz/schedule.js"></script>