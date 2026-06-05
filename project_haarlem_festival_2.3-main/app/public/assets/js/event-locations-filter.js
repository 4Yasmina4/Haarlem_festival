document.addEventListener("DOMContentLoaded", () => {
    const filterButtons = document.querySelectorAll(".locations-filter-btn");
    const eventLocationSections = document.querySelectorAll(".locations-map-section");

    filterButtons.forEach(button => {
        button.addEventListener("click", () => {
            const selectedEvent = button.getAttribute("data-event-type");

            // Actieve klasse op knoppen resetten
            filterButtons.forEach(btn => btn.classList.remove("active"));
            button.classList.add("active");

            // Juiste kaart tonen met bijbehorende locaties van event
            eventLocationSections.forEach(eventLocationSection => {
                if (eventLocationSection.getAttribute("data-event-type") === selectedEvent) {
                    eventLocationSection.classList.add("active");
                } else {
                    eventLocationSection.classList.remove("active");
                }
            });
        });
    });
});