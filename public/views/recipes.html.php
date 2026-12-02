<?php
/**
 * Recipe discovery page. Data comes from RecipeController::index().
 *
 * The server always returns the full recipe list; every filter below
 * (search, tags, cuisines, main ingredient) runs in the browser with no
 * new request. Only the sort select reloads the page.
 *
 * - $heroRecipe / $gridRecipes — example recipes with pantry-match counts
 *   and tag_slugs / ingredient_names for the client-side filters,
 * - $tags                      — tag filter pills,
 * - $cuisines                  — options for the multi-select cuisine dropdown,
 * - $mainIngredients           — options for the main ingredient dropdown,
 * - $sort                      — active sort ('pantry' | 'time' | 'name').
 */

$activeNav = 'recipes';
require __DIR__ . '/partials/layout-start.html.php';

$matchLine = static function (array $recipe): string {
    $matches = (int) $recipe['pantry_matches'];
    $line = sprintf('You have %d of %d ingredients', $matches, (int) $recipe['total_ingredients']);
    $substitutes = $matches - (int) $recipe['exact_matches'];
    if ($substitutes > 0) {
        $line .= sprintf(' (%d substitute%s)', $substitutes, $substitutes === 1 ? '' : 's');
    }

    return $line;
};

/** Slug → display name for the tags shown on the cards. */
$tagNameBySlug = [];
foreach ($tags as $tag) {
    $tagNameBySlug[$tag['slug']] = $tag['name'];
}

/** Data attributes one recipe card needs for the browser-side filters. */
$cardData = static function (array $recipe): string {
    $cuisine = (string) ($recipe['cuisine_slug'] ?? '');

    return sprintf(
        'data-title="%s" data-cuisines="%s" data-tags="%s" data-ingredients="%s"',
        htmlspecialchars(mb_strtolower($recipe['title'] . ' ' . (string) $recipe['cuisine'])),
        htmlspecialchars($cuisine),
        htmlspecialchars(implode(' ', $recipe['tag_slugs'] ?? [])),
        htmlspecialchars((string) json_encode($recipe['ingredient_names'] ?? [], JSON_UNESCAPED_UNICODE)),
    );
};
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
                            <input type="search" placeholder="Search recipes" aria-label="Search recipes" data-recipe-search>
                        </div>

                        <div class="filter-bar">
                            <div class="pills" role="group" aria-label="Recipe filters">
<?php foreach ($tags as $tag): ?>
                                <button class="pill" type="button" data-tag-pill data-tag="<?= htmlspecialchars($tag['slug']) ?>"><?= htmlspecialchars($tag['name']) ?></button>
<?php endforeach; ?>
                            </div>

                            <div class="filter-controls">
                                <button class="pill filter-trigger" type="button" data-filter-toggle="cuisine" aria-expanded="false">
                                    Cuisine
                                    <span class="filter-count" data-filter-count="cuisine" hidden>0</span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </button>

                                <button class="pill filter-trigger" type="button" data-filter-toggle="ingredient" aria-expanded="false">
                                    Ingredient
                                    <span class="filter-count" data-filter-count="ingredient" hidden>0</span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                </button>

                                <form method="get" action="/recipes">
                                    <select class="select select--inline" name="sort" aria-label="Sort recipes" onchange="this.form.submit()">
                                        <option value="pantry"<?= $sort === 'pantry' ? ' selected' : '' ?>>Sort: best pantry match</option>
                                        <option value="time"<?= $sort === 'time' ? ' selected' : '' ?>>Sort: quickest first</option>
                                        <option value="name"<?= $sort === 'name' ? ' selected' : '' ?>>Sort: name</option>
                                    </select>
                                </form>
                            </div>
                        </div>

                        <div class="filter-panel" data-filter-panel="cuisine" hidden>
                            <div class="filter-panel-grid">
<?php foreach ($cuisines as $cuisine): ?>
                                <label class="filter-option">
                                    <input type="checkbox" value="<?= htmlspecialchars($cuisine['slug']) ?>" data-cuisine-option>
                                    <span><?= htmlspecialchars($cuisine['name']) ?></span>
                                </label>
<?php endforeach; ?>
                            </div>
                        </div>

                        <div class="filter-panel" data-filter-panel="ingredient" hidden>
                            <div class="filter-panel-grid filter-panel-grid--wide">
<?php foreach ($mainIngredients as $ingredient): ?>
                                <label class="filter-option">
                                    <input type="checkbox" value="<?= htmlspecialchars($ingredient) ?>" data-ingredient-option>
                                    <span><?= htmlspecialchars($ingredient) ?></span>
                                </label>
<?php endforeach; ?>
                            </div>
                        </div>
                    </section>

<?php if ($heroRecipe !== null): ?>
                    <article class="hero-card" data-recipe-card <?= $cardData($heroRecipe) ?>>
                        <div class="hero-media">
                            <div class="media media--wide">Dish photo</div>
                        </div>
                        <div class="hero-body">
                            <p class="page-eyebrow"><?= htmlspecialchars((string) $heroRecipe['cuisine']) ?> · tonight's idea</p>
                            <h2 class="hero-title"><?= htmlspecialchars($heroRecipe['title']) ?></h2>
                            <p class="hero-text"><?= htmlspecialchars((string) $heroRecipe['description']) ?></p>
                            <p class="meta-line">
                                <span><?= (int) $heroRecipe['time_minutes'] ?> min</span>
<?php foreach ($heroRecipe['tag_slugs'] ?? [] as $tagSlug): ?>
                                <span><?= htmlspecialchars($tagNameBySlug[$tagSlug] ?? $tagSlug) ?></span>
<?php endforeach; ?>
                                <span><?= htmlspecialchars($matchLine($heroRecipe)) ?></span>
                            </p>
                            <a class="btn btn--primary" href="/recipes/<?= (int) $heroRecipe['id'] ?>">
                                View recipe &amp; plan
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h13M13 6l6 6-6 6"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
<?php endif; ?>

                    <section class="section section--lg">
                        <div class="section-head">
                            <h2 class="section-title">More from your pantry</h2>
                            <a class="link" href="/recipes">See all recipes</a>
                        </div>

<?php if ($gridRecipes === [] && $heroRecipe === null): ?>
                        <div class="card">
                            <div class="card-body">
                                <p class="card-hint">No recipes here yet — example recipes are coming soon.</p>
                            </div>
                        </div>
<?php else: ?>
                        <div class="recipe-grid">
<?php foreach ($gridRecipes as $recipe): ?>
                            <article class="tile" data-recipe-card <?= $cardData($recipe) ?>>
                                <div class="tile-cover">
                                    <div class="media">Dish photo</div>
                                    <button class="media-action" type="button" aria-label="Save recipe">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M7 4h10v16l-5-4-5 4z"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="tile-body">
                                    <h3 class="tile-title"><?= htmlspecialchars($recipe['title']) ?></h3>
                                    <p class="meta-line">
                                        <span><?= htmlspecialchars((string) $recipe['cuisine']) ?></span>
<?php foreach ($recipe['tag_slugs'] ?? [] as $tagSlug): ?>
                                        <span><?= htmlspecialchars($tagNameBySlug[$tagSlug] ?? $tagSlug) ?></span>
<?php endforeach; ?>
                                    </p>
                                    <div class="tile-foot">
                                        <span class="text-xs muted"><?= htmlspecialchars((int) $recipe['time_minutes'] . ' min · ' . $matchLine($recipe)) ?></span>
                                        <a class="link" href="/recipes/<?= (int) $recipe['id'] ?>">Open</a>
                                    </div>
                                </div>
                            </article>
<?php endforeach; ?>
                        </div>
<?php endif; ?>
                        <div class="card" data-recipe-empty hidden>
                            <div class="card-body">
                                <p class="card-hint">Nothing matches your filters.</p>
                            </div>
                        </div>
                    </section>

                    <p class="page-footnote">
                        Recipes are a starting point, not a rulebook — swap in whatever needs using first.
                    </p>
                    <script>
                        // All recipe filtering happens in the browser: the page
                        // always contains the full list, and search, tags,
                        // cuisines and ingredients narrow it instantly.
                        (function () {
                            var search = document.querySelector('[data-recipe-search]');
                            var cards = Array.prototype.slice.call(document.querySelectorAll('[data-recipe-card]'));
                            if (cards.length === 0) {
                                return;
                            }

                            var empty = document.querySelector('[data-recipe-empty]');
                            var grid = document.querySelector('.recipe-grid');

                            var state = { query: '', tags: [], cuisines: [], ingredients: [] };

                            var hasToken = function (value, token) {
                                return (' ' + value + ' ').indexOf(' ' + token + ' ') !== -1;
                            };

                            function apply() {
                                var query = state.query;
                                var visible = 0;

                                cards.forEach(function (card) {
                                    var ingredients = card.getAttribute('data-ingredients') || '';
                                    var match = (query === '' || card.getAttribute('data-title').indexOf(query) !== -1)
                                        && (state.tags.length === 0 || state.tags.every(function (tag) {
                                            return hasToken(card.getAttribute('data-tags') || '', tag);
                                        }))
                                        && (state.cuisines.length === 0 || state.cuisines.some(function (cuisine) {
                                            return hasToken(card.getAttribute('data-cuisines') || '', cuisine);
                                        }))
                                        && (state.ingredients.length === 0 || state.ingredients.some(function (ingredient) {
                                            return ingredients.indexOf('"' + ingredient.replace(/"/g, '\\"') + '"') !== -1;
                                        }));

                                    card.hidden = !match;
                                    if (match) {
                                        visible++;
                                    }
                                });

                                if (empty) {
                                    empty.hidden = visible !== 0;
                                }
                                if (grid) {
                                    grid.hidden = visible === 0;
                                }
                            }

                            if (search) {
                                search.addEventListener('input', function () {
                                    state.query = search.value.trim().toLowerCase();
                                    apply();
                                });
                            }

                            // Tag pills toggle independently; picking several
                            // shows recipes that have all of them.
                            document.querySelectorAll('[data-tag-pill]').forEach(function (pill) {
                                pill.addEventListener('click', function () {
                                    var tag = pill.getAttribute('data-tag');
                                    var index = state.tags.indexOf(tag);
                                    if (index === -1) {
                                        state.tags.push(tag);
                                        pill.classList.add('is-active');
                                    } else {
                                        state.tags.splice(index, 1);
                                        pill.classList.remove('is-active');
                                    }
                                    apply();
                                });
                            });

                            // Expandable filter panels (cuisine, ingredient).
                            // One panel open at a time; clicking outside or
                            // Escape closes it.
                            function closePanels() {
                                document.querySelectorAll('[data-filter-panel]').forEach(function (panel) {
                                    panel.hidden = true;
                                });
                                document.querySelectorAll('[data-filter-toggle]').forEach(function (trigger) {
                                    trigger.setAttribute('aria-expanded', 'false');
                                    trigger.classList.remove('is-active');
                                });
                            }

                            function refreshCounts() {
                                [['cuisine', state.cuisines.length], ['ingredient', state.ingredients.length]].forEach(function (pair) {
                                    var badge = document.querySelector('[data-filter-count="' + pair[0] + '"]');
                                    if (!badge) {
                                        return;
                                    }
                                    badge.textContent = String(pair[1]);
                                    badge.hidden = pair[1] === 0;
                                    var trigger = document.querySelector('[data-filter-toggle="' + pair[0] + '"]');
                                    if (trigger) {
                                        trigger.classList.toggle('is-active', pair[1] > 0);
                                    }
                                });
                            }

                            document.querySelectorAll('[data-filter-toggle]').forEach(function (trigger) {
                                trigger.addEventListener('click', function () {
                                    var name = trigger.getAttribute('data-filter-toggle');
                                    var panel = document.querySelector('[data-filter-panel="' + name + '"]');
                                    if (!panel) {
                                        return;
                                    }
                                    var willOpen = panel.hidden;
                                    closePanels();
                                    panel.hidden = !willOpen;
                                    trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                                });
                            });

                            document.addEventListener('click', function (event) {
                                var target = event.target;
                                var inside = target.closest && target.closest('[data-filter-toggle], [data-filter-panel]');
                                if (!inside) {
                                    closePanels();
                                }
                            });

                            document.addEventListener('keydown', function (event) {
                                if (event.key === 'Escape') {
                                    closePanels();
                                }
                            });

                            function watchOptions(selector, list) {
                                document.querySelectorAll(selector).forEach(function (checkbox) {
                                    checkbox.addEventListener('change', function () {
                                        var value = checkbox.value;
                                        var index = list.indexOf(value);
                                        if (checkbox.checked && index === -1) {
                                            list.push(value);
                                        }
                                        if (!checkbox.checked && index !== -1) {
                                            list.splice(index, 1);
                                        }
                                        refreshCounts();
                                        apply();
                                    });
                                });
                            }

                            watchOptions('[data-cuisine-option]', state.cuisines);
                            watchOptions('[data-ingredient-option]', state.ingredients);
                        })();
                    </script>
<?php require __DIR__ . '/partials/layout-end.html.php'; ?>
