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

// Signed-in user for the avatar and its popover; 'Alex' is the pre-auth
// placeholder kept for any page that still renders the layout without login.
$userName = trim((string) ($_SESSION['user_name'] ?? 'Alex'));
if ($userName === '') {
    $userName = 'Alex';
}
$nameParts = preg_split('/\s+/', $userName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
$initials = mb_strtoupper(mb_substr($nameParts[0] ?? 'A', 0, 1)
    . mb_substr($nameParts[count($nameParts) - 1] ?? '', 0, 1));
$userEmail = (string) ($_SESSION['user_email'] ?? '');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= htmlspecialchars((string) $pageTitle) ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <script>
        // Apply the saved preferences before the first paint.
        try {
            var saved = localStorage.getItem('thyme-theme');
            if (saved === 'dark' || saved === 'light') {
                document.documentElement.dataset.theme = saved;
            }
            if (localStorage.getItem('thyme-contrast') === 'high') {
                document.documentElement.dataset.contrast = 'high';
            }
        } catch (e) {}
    </script>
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
                <button class="theme-toggle" type="button" aria-label="Toggle dark theme" title="Toggle dark theme" aria-pressed="false">
                    <svg class="theme-icon theme-icon--moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 14.5A8 8 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"></path>
                    </svg>
                    <svg class="theme-icon theme-icon--sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 3.5v2M12 18.5v2M3.5 12h2M18.5 12h2M6 6l1.4 1.4M16.6 16.6 18 18M18 6l-1.4 1.4M7.4 16.6 6 18"></path>
                    </svg>
                </button>
                <button class="theme-toggle theme-toggle--a11y" type="button" aria-label="Toggle WCAG high-contrast mode" title="Toggle WCAG high-contrast mode" aria-pressed="false">
                    <svg class="theme-icon theme-icon--a11y" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="4.5" r="1.8"></circle>
                        <path d="M5 8.5h14M12 8.5v5.5M12 14l-3.5 6M12 14l3.5 6"></path>
                    </svg>
                </button>
                <div class="profile-menu" data-profile-menu>
                    <button class="avatar avatar--button" type="button"
                            aria-haspopup="true" aria-expanded="false"
                            title="<?= htmlspecialchars($userName) ?>'s profile"
                            data-profile-toggle>
                        <?= htmlspecialchars($initials) ?>
                    </button>
                    <div class="profile-popover" data-profile-popover role="menu" hidden>
                        <span class="profile-popover-avatar" aria-hidden="true">
                            <?= htmlspecialchars($initials) ?>
                        </span>
                        <span class="profile-popover-name"><?= htmlspecialchars($userName) ?></span>
<?php if ($userEmail !== ''): ?>
                        <span class="profile-popover-email"><?= htmlspecialchars($userEmail) ?></span>
<?php endif; ?>
                        <a class="btn btn--danger btn--block" role="menuitem" href="/logout">Log out</a>
                    </div>
                </div>
            </div>
        </header>

        <div class="app-shell">
            <?php require __DIR__ . '/sidebar.html.php'; ?>

            <div class="app-main">
                <main class="page">
                    <div class="page-inner">
