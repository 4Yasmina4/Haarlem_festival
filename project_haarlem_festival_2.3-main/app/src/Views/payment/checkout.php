<?php use app\enums\PaymentMethod;?>

    <h1 id="title">Checkout</h1>

<div id="infoDisplay">
    <h4>Order #<?= $order->getOrderId() ?></h4>

    <p>Order created on: <?= $order->getOrderDate()->format('d/m/Y') ?></p>
    <p>Total price: €<?= number_format($order->getTotalPrice(), 2, ',', '.') ?></p>

    <h4>Tickets</h4>

    <table>
        <tr>
            <th>Price</th>
            <th>Date and time</th>
            <th>Session</th>
        </tr>

        <?php foreach ($order->getTickets() as $ticket): ?>
            <tr>
                <td>€<?= number_format($ticket->getPrice(), 2, ',', '.') ?></td>
                <td><?= $ticket->getSession()->getStartTime()->format('Y-m-d | H:i') ?></td>
                <td><?= $ticket->getSession()->getSessionName() ?></td>
            </tr>
        <?php endforeach; ?>

    </table>
<div>

<h4>Select Payment Method</h4>

<form method="POST" action="/payment/process">
    <input type="hidden" name="orderId" value="<?= $order->getOrderId() ?>">

    <div class="col-3">
        <select class="form-select" id="paymentMethod" name="paymentMethod">
            <option value="<?= PaymentMethod::card->value() ?>">Credit Card</option>
            <option value="<?= PaymentMethod::ideal->value()?>">Ideal</option>
            <option value="<?= PaymentMethod::paypal->value() ?>">Paypal</option>
        </select>
    </div>

    <button id="payButton" type="submit">Proceed to Payment</button>
</form>
<a href="/shoppingCart" id="backButton">Back to shopping cart</a>

