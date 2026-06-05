<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Scanner</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/ticketScanner/ticketScanner.css">
</head>

<?php 
use App\Enums\TicketStatus; 
use App\Models\Ticket;
?>



<section class="h-100">
  <header class="container h-100">
    <div class="d-flex align-items-center justify-content-center h-100">
      <div class="d-flex flex-column">
        <?php if (!$ticket) : ?>
          <h1 class="text align-self-center p-2"><i class="bi bi-x-circle-fill big-icon"></i></h1>
          <h1 class="text align-self-center p-2">Ticket not found</h1>
          <style type="text/css"> body{background-color: red; }</style>
        <?php elseif ($ticket->getTicketStatus() === TicketStatus::Valid) : ?>          
          <h1 class="text align-self-center p-2"><i class="bi bi-check-circle-fill big-icon"></i></h1>
          <h1 class="text align-self-center p-2">Ticket is valid, access granted</h1>
          <style type="text/css"> body{background-color: green; }</style>
        <?php elseif ($ticket->getTicketStatus() === TicketStatus::Used || $ticket->getTicketStatus() === TicketStatus::Cancelled) : ?>          
          <h1 class="text align-self-center p-2"><i class="bi bi-x-circle-fill big-icon"></i></h1>
          <h1 class="text align-self-center p-2">Ticket has already been used or cancelled</h1>
          <style type="text/css"> body{background-color: red; }</style>
        <?php endif; ?>
        
        <a class="btn btn-lg btn-dark align-self-center p-2" href="/">Go to Haarlem Festival Website</a>
      </div>
    </div>
  </header>
</section>

