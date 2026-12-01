<?php
/**
 * Opens the shared page layout: <head>, full-width top bar, sidebar and the
 * start of the main content area.
 *
 * Variables set by a view before including this file:
 * - $pageTitle — document title (provided by the controller),
 * - $activeNav — id of the highlighted menu item ('home'|'recipes').
 */
$activeNav = $activeNav ?? '';
$topbarDate = (new DateTimeImmutable('now'))->format('l, j F Y');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= htmlspecialchars((string) $pageTitle) ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="app">
        <header class="topbar">
            <a class="brand" href="/">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 20.8c0-3.4 0-6.3 0-8.4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        <path d="M11.4 13.2C8.7 13 6.7 11.4 6 8.1c2.9 0 5 1.2 6.1 3.7.2.5.3 1 .3 1.4z"></path>
                        <path d="M12.6 12.4c.1-3.3 2-5.5 5.4-6.1-.2 3.3-1.8 5.4-4.9 6.2h-.5z"></path>
                    </svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name">thyme</span>
                    <span class="brand-tagline">a little less waste, a lot more good</span>
                </span>
            </a>

            <div class="topbar-meta">
                <span class="topbar-date"><?= htmlspecialchars($topbarDate) ?></span>
                <span class="avatar" title="Alex's profile">AL</span>
            </div>
        </header>

        <div class="app-shell">
            <?php require __DIR__ . '/sidebar.html.php'; ?>

            <div class="app-main">
                <main class="page">
                    <div class="page-inner">
