<main>
    <h1 id="title">Payment Successful</h1>

    <div id="infoDisplay">
        <p>Your order has been paid.</p>

        <p>Order ID: <?= $order->getOrderId(); ?></p>

        <p>Payment Date: <?= $order->getPaymentDate()->format('d/m/Y') ?></p>

        <p>Total: €<?= $order->getTotalPrice(); ?></p>

        <a href="/personalProgram">View your tickets in your Personal program</a>
    </div>
</main>