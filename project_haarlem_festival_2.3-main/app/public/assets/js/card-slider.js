const rows = document.querySelectorAll('.slider-row');
const dots = document.querySelectorAll('.slider-dot');
let currentRow = 0;

function isMobile() {
    return window.innerWidth < 1200;
}

function goToRow(index) {
    if (isMobile()) return;
    rows[currentRow].classList.remove('active');
    dots[currentRow].classList.remove('active');
    currentRow = index;
    rows[currentRow].classList.add('active');
    dots[currentRow].classList.add('active');
}

function handleResize() {
    if (isMobile()) {
        rows.forEach(row => row.classList.add('active'));
        
    } else {
        rows.forEach((row, i) => {
            row.classList.toggle('active', i === currentRow);
        });
        document.querySelector('.slider-prev').style.display = '';
        document.querySelector('.slider-next').style.display = '';
        document.querySelector('.slider-dot').parentElement.style.display = '';
    }
}

document.querySelector('.slider-next').addEventListener('click', () => {
    goToRow((currentRow + 1) % rows.length);
});

document.querySelector('.slider-prev').addEventListener('click', () => {
    goToRow((currentRow - 1 + rows.length) % rows.length);
});

window.addEventListener('resize', handleResize);
handleResize();