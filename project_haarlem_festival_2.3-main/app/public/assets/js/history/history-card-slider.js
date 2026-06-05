// History card slider container selecteren
const historyCardSlider = document.querySelector('.history-card-slider');

// Alle rijen met kaarten selecteren binnen de history card slider container
const rows = historyCardSlider.querySelectorAll('.slider-row');

// Alle navigatie stippen binnen de history card slider container selecteren
const dots = historyCardSlider.querySelectorAll('.slider-dot');

// De vorige en volgende knoppen selecteren
const previousButton = historyCardSlider.querySelector('.slider-previous');
const nextButton = historyCardSlider.querySelector('.slider-next');

// Bijhouden welk rij kaarten actief is (beginnen bij 0 = eerste rij met kaarten)
let currentRow = 0;

// Functie om knoppen te updaten op basis van de huidige rij
function updateCardButtons() {
    const isFirstRow = currentRow === 0;
    const isLastRow = currentRow === rows.length - 1;

    // Vorige knop: uitschakelen op eerste rij
    previousButton.disabled = isFirstRow;
    previousButton.classList.toggle('inactive', isFirstRow);

    // Volgende knop: uitschakelen op laatste rij 
    nextButton.disabled = isLastRow;
    nextButton.classList.toggle('inactive', isLastRow); 
}

// Functie om naar een bepaalde rij te gaan op basis van het rijnummer
function goToRow(rowNumber) {
    // De actieve klasse verwijderen van de huidige rij
    rows[ currentRow ].classList.remove('active');

    // De actieve klasse verwijderen van de huidige stip
    dots[ currentRow ].classList.remove('active');

    // Nieuwe rij opslaan als de huidige rij
    currentRow = rowNumber;

    // Actieve klasse toevoegen aan de nieuwe rij
    rows[ currentRow ].classList.add('active');

    // Actieve klasse toevoegen aan de bijbehorende stip
    dots[ currentRow ].classList.add('active');

    // Knoppen updaten na elke rij wisseling
    updateCardButtons();
}

// Volgende knop: alleen klikbaar als niet op laatste rij
nextButton.addEventListener('click', () => {
    if (!nextButton.disabled)
    {
        goToRow(currentRow + 1);
    }
});

// Vorige knop: alleen klikbaar als niet op eerste rij
previousButton.addEventListener('click', () => {
    if (!previousButton.disabled) {
        goToRow(currentRow - 1);
    }
});

// Knoppen correct zetten bij het laden van de pagina
updateCardButtons();