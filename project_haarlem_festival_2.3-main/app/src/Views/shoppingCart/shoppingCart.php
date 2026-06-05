<section class="container my-5">
    <!-- Titel -->
    <h1 class="mb-4 shopping-cart-title">Shopping Cart</h1>

    <!-- Melding als winkelwagen leeg is -->
    <?php if (empty($tickets)): ?>
        <h5 class="mb-4">Your shopping cart is empty.</h5>
    <?php else: ?>

        <table class="table table-bordered align-middle">
            <thead class="shopping-cart-thead">
                <tr>
                    <th>Event</th>
                    <th>Price per ticket</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($shoppingCartItems as $shoppingCartItem): ?>
                <tr>
                    <td><?= $shoppingCartItem->getFormattedTicketType() ?></td>
                    <td><?= $shoppingCartItem->getFormattedPricePerTicket() ?></td>
                    <td><?= $shoppingCartItem->getQuantity() ?></td>
                    <td><?= $shoppingCartItem->getFormattedSubTotal() ?></td>
                    <td>
                        <form method="POST" action="/shoppingCart/deleteTicket">
                            <input type="hidden" name="ticketId" value="<?= $shoppingCartItem->getTicketId() ?>">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash3"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totale prijs -->
        <div class="text-end mb-3 mt-5">
            <h4>Total amount: € <?= number_format($totalPrice, 2, ',', '.') ?></h4>
        </div>

        <!-- Acties (winkelwagen leegmaken en bestellen)-->
        <div class="d-flex justify-content-between">
            <!-- Winkelwagen leegmaken -->
            <form method="POST" action="/shoppingCart/clear">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <button type="submit" class="btn btn-danger mt-4">
                        <i class="bi bi-cart-x"></i> Empty shoppingcart
                    </button>
            </form>

            <!-- Ticket(s) bestellen -->
            <a href="/checkout" class="btn btn-success mt-4">
                Checkout <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    <?php endif; ?>
</section>
