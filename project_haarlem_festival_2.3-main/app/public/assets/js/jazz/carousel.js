const images = carouselImages;
const gallery = document.getElementById('gallery');
if(images.length === 0){
    gallery.classList.add("d-none");
}


const imgs = [
    document.getElementById('img-0'),
    document.getElementById('img-1'),
    document.getElementById('img-2'),
];
const dotsContainer = document.getElementById('carousel-dots');
const VISIBLE = 3;
let offset = 0;

const totalPages = Math.ceil(images.length / VISIBLE);
const dots = Array.from({ length: totalPages }, (_, i) => {
    const d = document.createElement('span');
    d.className = 'carousel-dot';
    d.onclick = () => goTo(i * VISIBLE);
    dotsContainer.appendChild(d);
    return d;
});

function render() {
    imgs.forEach((el, i) => {
        const src = images[offset + i];
        el.src = src ?? '';
        el.style.visibility = src ? 'visible' : 'hidden';
    });
    const activePage = Math.floor(offset / VISIBLE);
    dots.forEach((d, i) => d.classList.toggle('active', i === activePage));
    document.querySelector('.carousel-arrow.left').disabled = offset === 0;
    document.querySelector('.carousel-arrow.right').disabled = offset + VISIBLE >= images.length;
}

function goTo(index) {
    offset = Math.max(0, Math.min(index, images.length - VISIBLE));
    render();
}

window.carousel = {
    prev: () => goTo(offset - VISIBLE),
    next: () => goTo(offset + VISIBLE),
};

goTo(0);