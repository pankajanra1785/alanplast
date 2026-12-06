<?php
/**
 * Layout Header Wrapper
 * Variables: $meta_title, $meta_description, $meta_image, $body_class, $header_transparent
 */
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}
require_once BASE_PATH . '/includes/config.php';

$body_class = $body_class ?? '';
$header_transparent = $header_transparent ?? false;
if ($header_transparent) {
    $body_class .= ' header-transparent';
}
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#12151A">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <script>document.documentElement.classList.remove('no-js');document.documentElement.classList.add('js');</script>
    <link rel="icon" href="<?= asset('assets/images/logos/logo-mark.png') ?>" type="image/png">

    <?php include BASE_PATH . '/includes/meta.php'; ?>

    <!-- Brand fonts (TT Octosquares) + fallbacks -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="<?= asset_ver('assets/css/fonts.css') ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 Grid + Utilities -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-grid.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-utilities.min.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css" rel="stylesheet">

    <!-- Main Styles -->
    <link href="<?= asset_ver('assets/css/main.css') ?>" rel="stylesheet">
    <!-- Critical fallback: content visible even if CDN/AOS JS fails on live -->
    <style>
      .no-js [data-aos],
      html.aos-fallback [data-aos] {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
        pointer-events: auto !important;
      }
    </style>
</head>
<body class="<?= e(trim($body_class)) ?>" data-base="<?= e(BASE_URL) ?>" data-whatsapp="https://wa.me/<?= e($config['contact']['whatsapp']) ?>">
<?php include BASE_PATH . '/components/header.php'; ?>
<main id="mainContent">
