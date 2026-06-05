<?php
$folder = '/assets/images/jazz/sessions/' . $session->getSessionName() . '/gallery/';

$files = array_merge(
    glob($_SERVER['DOCUMENT_ROOT'] . $folder . '*.png') ?: [],
    glob($_SERVER['DOCUMENT_ROOT'] . $folder . '*.jpg') ?: [],
    glob($_SERVER['DOCUMENT_ROOT'] . $folder . '*.JPG') ?: [],
    glob($_SERVER['DOCUMENT_ROOT'] . $folder . '*.jpeg') ?: [],
    glob($_SERVER['DOCUMENT_ROOT'] . $folder . '*.webp') ?: [],
);

$images = array_map(fn($f) => $folder . basename($f), $files);
$imagesJson = json_encode($images);
?>

<div id="gallery">
    <h1>Gallery</h1>
    <div>
        <div class="carousel-wrapper">
            <button class="carousel-arrow left" onclick="carousel.prev()">&larr;</button>
            <div class="carousel-track">
                <img class="carousel-img" id="img-0" src="" alt="Photo 1">
                <img class="carousel-img" id="img-1" src="" alt="Photo 2">
                <img class="carousel-img" id="img-2" src="" alt="Photo 3">
            </div>
            <button class="carousel-arrow right" onclick="carousel.next()">&rarr;</button>
        </div>
        <div class="carousel-dots" id="carousel-dots"></div>
    </div>
</div>
<script>const carouselImages = <?= $imagesJson ?>;</script>
<script src="/assets/js/jazz/carousel.js"></script>