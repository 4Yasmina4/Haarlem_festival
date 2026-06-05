document.addEventListener('DOMContentLoaded', function () {
    // Alle min en plus knoppen ophalen
    const minusBtns = document.querySelectorAll('.ticket-row-btn-minus');
    const plusBtns = document.querySelectorAll('.ticket-row-btn-plus');

    // Min knop
    minusBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const quantityElement = btn.nextElementSibling;
            let count = parseInt(quantityElement.textContent);
            if (count > 0) {
                quantityElement.textContent = count - 1;

                // Hidden input bijwerken
                btn.closest('form').querySelector('.ticket-quantity-input').value = count - 1;
                
                // Prijs wijzigen op basis van aantal
                updateTotalPrice();
            }

            // Min knop en add ticket to cart knop uitschakelen als minimum niet bereikt is
            if (count - 1 <= 0)
            {
                btn.disabled = true;

                const addTicketToCartBtn = btn.closest('form').querySelector('.add-ticket-btn');
                addTicketToCartBtn.disabled = true;

            }

            // Plus knop weer inshakelen
            const plusBtn = quantityElement.nextElementSibling;
            plusBtn.disabled = false;
        });
    });

    // Plus knop
    plusBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const quantityElement = btn.previousElementSibling;
            const maxQuantity = parseInt(btn.getAttribute('data-max'));
            let count = parseInt(quantityElement.textContent);   
            if (count < maxQuantity)
            {
                quantityElement.textContent = count + 1;
                
                // Hidden input bijwerken
                btn.closest('form').querySelector('.ticket-quantity-input').value = count + 1;

                // Prijs wijzigen op basis van aantal
                updateTotalPrice();
            }

            // Min knop en add ticket to cart knop inschakelen als de counter groter dan 1 is
            const minusBtn = quantityElement.previousElementSibling;
            minusBtn.disabled = false;

            const addTicketToCartBtn = btn.closest('form').querySelector('.add-ticket-btn');
            addTicketToCartBtn.disabled = false;

            // Knop uitschakelen als maximum is bereikt
            if (count + 1 >= maxQuantity)
            {
                btn.disabled = true;
            }
        });
    });

    // Totaal bedrag berekenen
    function updateTotalPrice() {
        let totalPrice = 0;

        document.querySelectorAll('.ticket-row').forEach(function (row) {
            const count = parseInt(row.querySelector('.ticket-row-count').textContent);
            const price = parseFloat(row.querySelector('.ticket-row-price-value').getAttribute('data-price').replace('€', ''));
            totalPrice += count * price;
        });

        document.querySelector('.your-total-amount').textContent = '€' + totalPrice.toFixed(2);
    }
})