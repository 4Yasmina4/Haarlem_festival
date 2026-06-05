// JavaScript voor het weergeven van Bootstrap toastnotificaties

// Wacht tot de volledige HTML-pagina is geladen voordat de code wordt uitgevoerd.
document.addEventListener('DOMContentLoaded', () => {

    // Zoek alle HTML-elementen met de klasse '.toast' en plaats ze in een NodeList.
    const toastElList = document.querySelectorAll('.toast');
    
    // Loop elk onderdeel van de toast door
    toastElList.forEach(toastEl => {
        // Maak een toast-variabele aan; Bootstrap gebruikt deze voor animaties en timing.
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true, // Verberg de toast automatisch na de vertraging
            delay: 3000 // Verberg de toast na 3 seconden
        });

        // Toon direct na het laden van de pagina een toastbericht.
        toast.show();
    });
});

document.addEventListener('DOMContentLoaded', () => {
    // Zoek de alert die moet verdwijnen
    const alert = document.querySelector('.alert-message');

    if (alert) {

        // wacht voordat fade-out begint
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';

            // Wacht tot de fade-out klaar is en verwijder de alert
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 3000); 
    }
});
