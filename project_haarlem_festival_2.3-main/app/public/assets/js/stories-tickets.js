document.addEventListener('DOMContentLoaded', function () {

    // haal de ui elementen op
    const minusBtn = document.querySelector('.quantity-minus');
    const plusBtn = document.querySelector('.quantity-plus');
    const countEl = document.querySelector('.quantity-count');
    const totalEl = document.querySelector('.total-amount');
    const quantityInput = document.getElementById('quantityInput');
    const shoppingCartBtn = document.querySelector('.shopping-cart-btn');

    // prijs per ticket ophalen
    const price = parseFloat(document.querySelector('.ticket-amount').textContent.replace('€', '').trim());

    // Maximum aantal tickets
    const maxAmount = parseInt(plusBtn.dataset.max, 10);

    // huidige hoeveelheid tickets
    let count = 0;

    // UI updaten als hoeveelheid veranderd
    function updateUI() {
        countEl.textContent = count;
        quantityInput.value = count;
        totalEl.textContent = '€' + (count * price).toFixed(2);

        // knoppen disablen
        minusBtn.disabled = count <= 0;
        plusBtn.disabled = count >= maxAmount;
    }

    // plus
    plusBtn.addEventListener('click', () => {
        if (count < maxAmount) {
            count++;
            updateUI();
        }
    });

    // min
    minusBtn.addEventListener('click', () => {
        if (count > 0) {
            count--;
            updateUI();
        }
    });

    // formulier versturen
    shoppingCartBtn.addEventListener('click', () => {
        document.getElementById('addToCartForm').submit();
    });


    updateUI();
});
