document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.day-btn').forEach(btn => {
        btn.addEventListener('click', e => {
            e.preventDefault();

            const day = btn.dataset.day;

            const url = new URL(window.location.href);
            url.searchParams.set('day', day);
            
            window.history.pushState({}, '', url);

            const scrollY = window.scrollY;

            location.reload();

            window.scrollTo(0, scrollY);
        });
    });
});

