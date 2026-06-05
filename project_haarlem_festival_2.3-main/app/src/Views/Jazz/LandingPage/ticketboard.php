<?php 
$daysWithPrice = array_slice($days, 0, -1, true);
$accessPasses = [];
foreach($daysWithPrice as $day => $sessionsOfDay){
    foreach($sessionsOfDay as $sessionOfDay){
        if(in_array($sessionOfDay->getDescription(), ['All-access pass'])){
            $accessPasses[] = $sessionOfDay;
        }
    }
}
?>
<link rel="stylesheet" href="/assets/css/jazz/ticketBoard.css">

<section id='ticket-section'>
    <h2>
        Get your tickets now
    </h2>
    <div id="ticket-display" class="row" >
        <div id="ticket-options" class="col-5 d-flex flex-column gap-3 justify-content-end align-items-end">
            <?php if(isset($session)): ?>
                <label class="row">
                    <?= $session->getSessionName() ?> €<?= number_format($session->getPrice(), 2) ?>
                </label>
            <?php endif; ?>
            <label class="row">
                Day access pass €35,00
            </label>
            <label class="row"> 
                Weekend access pass €80,00
            </label>
        </div>
        <div id="ticket-buttons" class="col d-flex flex-column gap-3 align-items-start">
            <?php if(isset($session)): ?>
                <a href="/jazz/addTickets/<?= $session->getSessionId() ?>" class="ticket-button"><?= $session->getStartTime()->format('l H:i'); ?></a>
            <?php endif; ?>
            <div class="d-flex gap-3">
                <?php foreach($accessPasses as $pass): 
                    if(stripos($pass->getSessionName(), 'Weekend access pass') === false): ?>
                    <a href="/jazz/addTickets/<?= $pass->getSessionId() ?>" class="ticket-button"><?= $pass->getStartTime()->format("l")?></a>
                <?php endif; endforeach; ?>
            </div>
            <div>
                <?php foreach($accessPasses as $pass): 
                    if(stripos($pass->getSessionName(), 'Weekend access pass') !== false): ?>
                    <a href="/jazz/addTickets/<?= $pass->getSessionId() ?>" class="ticket-button"><?= $pass->getStartTime()->format("l")?> - <?= $pass->getEndTime()->format("l") ?></a>
                <?php endif; endforeach; ?>
            </div>
        </div>
    </div>
</section>