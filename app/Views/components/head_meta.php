<?php
$pageTitle   = ($meta_title ?? 'Sistem Identitas Digital') . ' | ' . ($meta_suffix ?? 'Sistem Identitas Digital');
$pageDesc    = $meta_description ?? 'Sistem Identitas Digital & Sertifikat Elektronik Pemerintah Kabupaten Sinjai';
$pageRobots  = $meta_robots ?? 'noindex, follow';
$pageUrl     = current_url();
$pageImage   = $meta_image ?? base_url('meta.png');
$pageType    = $meta_type ?? 'website';
$fontWeights = $meta_font_weights ?? '400;500;600;700';
$iconUrl     = base_url('logo.png');
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1e293b">
    <meta name="robots" content="<?= esc($pageRobots, 'attr') ?>">
    <title><?= esc($pageTitle) ?></title>

    <meta name="description" content="<?= esc($pageDesc, 'attr') ?>">
    <link rel="canonical" href="<?= esc($pageUrl, 'attr') ?>">

    <!-- Meta Tags -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Sistem Identitas Digital Sinjai">
    <meta property="og:title" content="<?= esc($pageTitle, 'attr') ?>">
    <meta property="og:description" content="<?= esc($pageDesc, 'attr') ?>">
    <meta property="og:url" content="<?= esc($pageUrl, 'attr') ?>">
    <meta property="og:image" content="<?= esc($pageImage, 'attr') ?>">
    <meta property="og:image:width" content="1640">
    <meta property="og:image:height" content="924">
    <meta property="og:image:alt" content="Sistem Identitas Digital Pemerintah Kabupaten Sinjai">
    <meta property="og:type" content="<?= esc($pageType, 'attr') ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($pageTitle, 'attr') ?>">
    <meta name="twitter:description" content="<?= esc($pageDesc, 'attr') ?>">
    <meta name="twitter:image" content="<?= esc($pageImage, 'attr') ?>">

    <link rel="icon" type="image/png" href="<?= esc($iconUrl, 'attr') ?>">
    <link rel="apple-touch-icon" href="<?= esc($iconUrl, 'attr') ?>">
    <link href="<?= esc(base_url('css/output.css') . '?v=' . (@filemtime(FCPATH . 'css/output.css') ?: '1'), 'attr') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="<?= esc('https://fonts.googleapis.com/css2?family=Inter:wght@' . $fontWeights . '&display=swap', 'attr') ?>" rel="stylesheet">
