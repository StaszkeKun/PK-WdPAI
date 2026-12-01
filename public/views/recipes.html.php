<?php

$activeNav = 'recipes';
require __DIR__ . '/partials/layout-start.html.php';
?>
                    <header class="page-head">
                        <div>
                            <p class="page-eyebrow">From pantry to possibility</p>
                            <h1 class="page-title page-title--xl">What's cooking?</h1>
                            <p class="page-sub">
                                A little inspiration, starting with what's already in your kitchen.
                            </p>
                        </div>
                    </header>

                    <section class="discover" aria-label="Find a recipe">
                        <div class="search-lg">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m16.5 16.5 4 4"></path>
                            </svg>
                            <input type="search" placeholder="Search recipes, ingredients or moods" aria-label="Search recipes, ingredients or moods">
                            <kbd aria-hidden="true">&#8984; K</kbd>
                        </div>

                        <div class="filter-bar">
                            <div class="pills" role="group" aria-label="Recipe filters">
                                <button class="pill is-active" type="button" aria-pressed="true">For your pantry</button>
                                <button class="pill" type="button" aria-pressed="false">Quick &amp; easy</button>
                                <button class="pill" type="button" aria-pressed="false">Vegetarian</button>
                                <button class="pill" type="button" aria-pressed="false">One-pot</button>
                                <button class="pill" type="button" aria-pressed="false">All recipes</button>
                            </div>

                            <label class="toggle">
                                <input type="checkbox" checked>
                                <span class="toggle-track" aria-hidden="true"></span>
                                <span>Prioritize use-soon ingredients</span>
                            </label>
                        </div>
                    </section>

                    <article class="hero-card">
                        <div class="hero-media">
                            <div class="media">Dish photo</div>
                        </div>
                        <div class="hero-body">
                            <p class="page-eyebrow">Tonight's idea</p>
                            <h2 class="hero-title">Lemon &amp; spinach pasta</h2>
                            <p class="hero-text">
                                Spinach on its last day, a lemon in the drawer and half a block of feta —
                                dinner is already halfway there.
                            </p>
                            <p class="meta-line">
                                <span>20 min</span>
                                <span>Easy</span>
                                <span>4 servings</span>
                                <span>Uses 5 pantry items</span>
                            </p>
                            <a class="btn btn--primary" href="/recipes/1">
                                View recipe &amp; plan
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h13M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>
                    </article>

                    <section class="section section--lg">
                        <div class="section-head">
                            <h2 class="section-title">More from your pantry</h2>
                            <a class="link" href="/recipes">See all recipes</a>
                        </div>

                        <div class="recipe-grid">
                            <article class="tile">
                                <div class="tile-cover">
                                    <div class="media">Dish photo</div>
                                    <button class="media-action" type="button" aria-label="Save recipe">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 4h10v16l-5-4-5 4z"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="tile-body">
                                    <h3 class="tile-title">Roasted tomato soup</h3>
                                    <p class="meta-line">
                                        <span>35 min</span>
                                        <span>Easy</span>
                                        <span>4 servings</span>
                                    </p>
                                    <div class="tile-foot">
                                        <span class="text-xs muted">Uses 6 pantry items</span>
                                        <a class="link" href="/recipes/2">Open</a>
                                    </div>
                                </div>
                            </article>

                            <article class="tile">
                                <div class="tile-cover">
                                    <div class="media">Dish photo</div>
                                    <button class="media-action" type="button" aria-label="Save recipe">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 4h10v16l-5-4-5 4z"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="tile-body">
                                    <h3 class="tile-title">Zucchini &amp; feta bake</h3>
                                    <p class="meta-line">
                                        <span>45 min</span>
                                        <span>Medium</span>
                                        <span>6 servings</span>
                                    </p>
                                    <div class="tile-foot">
                                        <span class="text-xs muted">Uses 4 pantry items</span>
                                        <a class="link" href="/recipes/3">Open</a>
                                    </div>
                                </div>
                            </article>

                            <article class="tile">
                                <div class="tile-cover">
                                    <div class="media">Dish photo</div>
                                    <button class="media-action" type="button" aria-label="Save recipe">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 4h10v16l-5-4-5 4z"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="tile-body">
                                    <h3 class="tile-title">Apple &amp; oat crumble</h3>
                                    <p class="meta-line">
                                        <span>30 min</span>
                                        <span>Easy</span>
                                        <span>4 servings</span>
                                    </p>
                                    <div class="tile-foot">
                                        <span class="text-xs muted">Uses 5 pantry items</span>
                                        <a class="link" href="/recipes/4">Open</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </section>

                    <p class="page-footnote">
                        Recipes are a starting point, not a rulebook — swap in whatever needs using first.
                    </p>
<?php require __DIR__ . '/partials/layout-end.html.php'; ?>
