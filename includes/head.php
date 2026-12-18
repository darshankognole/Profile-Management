<?php
/**
 * includes/head.php — <head> + opening <body>.
 * Expects (optional) before include:  $pageTitle, $extraHead (extra <link>/<script> tags)
 */

// Start or resume the logged-in user's session.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/components.php';
$pageTitle = $pageTitle ?? 'Tradeflow';
?>
<!DOCTYPE html>
<html lang="en" class="group/sb h-full" data-collapsed="false">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> · Tradeflow</title>
  <script>try{if(localStorage.getItem('sb')==='1')document.documentElement.dataset.collapsed='true'}catch(e){}</script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- <link rel="stylesheet" href="css/tailwind.min.css"> -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: {
      fontFamily: { sans: ['"IBM Plex Sans"', 'system-ui', 'sans-serif'] },
      colors: {
        brand: { 50:'#eef7f5', 100:'#d5ece7', 200:'#aed9cf', 500:'#1f8a77', 600:'#0f6b5c', 700:'#0c574b', 800:'#0a463d' },
        ink: '#0e1f1c', gold: '#d9a441', canvas: '#f5f4f0'
      }
    } } };
  </script>
  <link rel="stylesheet" href="css/app.css">
  <?= $extraHead ?? '' ?>
</head>
<body class="h-full bg-canvas font-sans text-stone-800 antialiased">