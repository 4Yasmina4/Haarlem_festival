<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php

use App\Models\Order;
?>

<div class="container mt-4">

    
    <div class="card mb-4">   
        <div class="card-header justify-content-between align-items-center gap-2 row">
            <h4 class="col">Order #<?= $order->getOrderId() ?></h4>
            <a href="/admin/orders" class="btn btn-secondary shadow-sm col">
                <i class="bi bi-arrow-left"></i>&larr; Back to overview
            </a>
            <a href="/admin/orders/<?= $order->getOrderId() ?>/export" class="btn btn-success col">
                Export to CSV
            </a>
        </div>
        <div class="card-body">
            <p><strong>Total Price:</strong> €<?= number_format($order->getTotalPrice(), 2) ?></p>
            <p><strong>Number of Tickets:</strong> <?= count($order->getTickets()) ?></p>
            <p><strong>Invoice Number:</strong> <?= $order->getInvoiceNumber() ?></p>
            <p><strong>Order Date:</strong> <?= $order->getOrderDate()->format('Y-m-d H:i') ?></p>
            <p><strong>Customer name:</strong> <?= $order->getUserName() ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Tickets</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Ticket Type</th>
                        <th>Price (€)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order->getTickets() as $ticket): ?>
                        <tr>
                            <td>
                                <?= $ticket->getTicketType()->value ?>
                            </td>
                            <td>
                                €<?= number_format($ticket->getPrice(), 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>