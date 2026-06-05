<?php
namespace App\Views\Jazz\SessionPage;

$days = $viewModel->getDays();
$session = $viewModel->getSession();
$jazzActDetail = $viewModel->getJazzActDetail();
?>

<link rel="stylesheet" href="/assets/css/jazz/JazzDetailPage.css">

    <div id="session-page">
        <div>
            <?php require __DIR__ . '/sessionHeader.php'; ?>
        </div>
        <div>
            <?php require __DIR__ . '/../LandingPage/ticketboard.php'; ?>
        </div>
        <div>
            <?php require __DIR__ . '/gallery.php'; ?>
        </div>
    </div>