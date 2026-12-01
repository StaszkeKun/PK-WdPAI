<?php
/**
 * Application sidebar. Uses the $activeNav variable set by the view.
 */
$activeNav = $activeNav ?? '';
?>
<aside class="sidebar">
    <nav aria-label="Your kitchen">
        <p class="nav-label">Your kitchen</p>
        <ul class="nav-list">
            <li>
                <a class="nav-link<?= $activeNav === 'home' ? ' is-active' : '' ?>" href="/">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="5" y="8" width="14" height="12" rx="2"></rect>
                        <path d="M4 4.5h16"></path>
                    </svg>
                    <span>Kitchen</span>
                </a>
            </li>
            <li>
                <a class="nav-link<?= $activeNav === 'recipes' ? ' is-active' : '' ?>" href="/recipes">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="5" y="3.5" width="14" height="17" rx="2"></rect>
                        <path d="M9 8h6M9 12h6M9 16h3"></path>
                    </svg>
                    <span>Recipes</span>
                </a>
            </li>
            <li>
                <span class="nav-link nav-link--muted" title="Sample item — page not built yet">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="8.5"></circle>
                        <path d="m15.5 8.5-2 5-5 2 2-5z"></path>
                    </svg>
                    <span>Discover recipes</span>
                </span>
            </li>
            <li>
                <span class="nav-link nav-link--muted" title="Sample item — page not built yet">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="6" width="16" height="14" rx="2"></rect>
                        <path d="M4 10h16M8 3.5V7M16 3.5V7"></path>
                    </svg>
                    <span>Cooking planner</span>
                </span>
            </li>
            <li>
                <span class="nav-link nav-link--muted" title="Sample item — page not built yet">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 8h14l-1.4 11H6.4z"></path>
                        <path d="M9 8V6a3 3 0 0 1 6 0v2"></path>
                    </svg>
                    <span>Shopping list</span>
                    <span class="nav-count">5</span>
                </span>
            </li>
        </ul>
    </nav>

    <div class="sidebar-foot">
        <div class="sidebar-card">
            <span class="sidebar-card-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 4c-9 0-15 4-15 11 0 3 2 5 5 5 7 0 10-8 10-16z"></path>
                    <path d="M5 20c2-6 6-9 11-11"></path>
                </svg>
            </span>
            <p class="sidebar-card-title">A thoughtful kitchen</p>
            <p class="sidebar-card-text">Start with what you have. Make something lovely.</p>
        </div>
    </div>
</aside>
