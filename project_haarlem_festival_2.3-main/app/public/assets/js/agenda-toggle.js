document.addEventListener("DOMContentLoaded", () => {
    const dayHeaders = document.querySelectorAll(".agenda-day-header");

    dayHeaders.forEach(header => {
        header.addEventListener("click", () => {

            // Alleen top header is klikbaar
            if (header.classList.contains("agenda-day-bottom"))
            {
                return;
            }

            const targetId = header.getAttribute("data-target");
            const eventBlock = document.getElementById(targetId);

            // Toggle open klasse
            const isOpen = eventBlock.classList.toggle("open");

            // Juiste headers pakken
            const topHeader = document.querySelector(`.agenda-day-header[data-target="${targetId}"]:not(.agenda-day-bottom)`);
            const bottomHeader = document.querySelector(`.agenda-day-bottom[data-target="${targetId}"]`);
            
            if (isOpen)
            {
                // Dag wordt geopend
                topHeader.querySelector('.agenda-toggle-icon').textContent = "∧";

                bottomHeader.classList.add("inactive");
                bottomHeader.querySelector('.agenda-toggle-icon').textContent = "∨";
            } else {
                // Dag wordt gesloten
                topHeader.querySelector('.agenda-toggle-icon').textContent = "∨";
                        
                bottomHeader.classList.add("inactive");
                bottomHeader.querySelector('.agenda-toggle-icon').textContent = "∨";
            }
        });
    });
});