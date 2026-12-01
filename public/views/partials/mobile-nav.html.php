<?php
/**
 * Bottom navigation for small screens. Mirrors the sidebar and is included
 * automatically by layout-end.html.php, so every page gets it for free.
 */
$activeNav = $activeNav ?? '';
?>
<nav class="mobile-nav" aria-label="Main menu">
    <a class="mobile-nav-item<?= $activeNav === 'home' ? ' is-active' : '' ?>" href="/">
        <span class="mobile-nav-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="5" y="8" width="14" height="12" rx="2"></rect>
                <path d="M4 4.5h16"></path>
            </svg>
        </span>
        <span>Kitchen</span>
    </a>
    <a class="mobile-nav-item<?= $activeNav === 'recipes' ? ' is-active' : '' ?>" href="/recipes">
        <span class="mobile-nav-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="5" y="3.5" width="14" height="17" rx="2"></rect>
                <path d="M9 8h6M9 12h6M9 16h3"></path>
            </svg>
        </span>
        <span>Recipes</span>
    </a>
    <span class="mobile-nav-item mobile-nav-item--muted" title="Sample item — page not built yet">
        <span class="mobile-nav-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="8.5"></circle>
                <path d="m15.5 8.5-2 5-5 2 2-5z"></path>
            </svg>
        </span>
        <span>Discover recipes</span>
    </span>
    <span class="mobile-nav-item mobile-nav-item--muted" title="Sample item — page not built yet">
        <span class="mobile-nav-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="4" y="6" width="16" height="14" rx="2"></rect>
                <path d="M4 10h16M8 3.5V7M16 3.5V7"></path>
            </svg>
        </span>
        <span>Cooking planner</span>
    </span>
    <span class="mobile-nav-item mobile-nav-item--muted" title="Sample item — page not built yet">
        <span class="mobile-nav-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 8h14l-1.4 11H6.4z"></path>
                <path d="M9 8V6a3 3 0 0 1 6 0v2"></path>
            </svg>
            <span class="mobile-nav-count">5</span>
        </span>
        <span>Shopping list</span>
    </span>
</nav>
