document.addEventListener("DOMContentLoaded", () => {
    const filterButtons = document.querySelectorAll(".day-filter-btn");
    const daySections = document.querySelectorAll(".day-section");

    filterButtons.forEach(button => {
        button.addEventListener("click", () => {
            const selectedDay = button.getAttribute("data-day");

            // Actieve klasse op knoppen resetten
            filterButtons.forEach(btn => btn.classList.remove("active"));
            button.classList.add("active");

            // Juiste dag tonen
            daySections.forEach(tourDaySection => {
                if (tourDaySection.getAttribute("data-day") === selectedDay)
                {
                    tourDaySection.classList.add("active");
                } else {
                    tourDaySection.classList.remove("active");
                }
            });
        });
    });
});