<?php
/**
 * Recipe detail page, rendered from the database.
 *
 * Variables from RecipeController::show():
 * - $recipe      — the recipe row with pantry-match counts,
 * - $ingredients — ingredient rows with a match level (exact/family/category/fuzzy/null),
 * - $steps       — ordered instructions,
 * - $tags        — recipe tags.
 */

$activeNav = 'recipes';
require __DIR__ . '/partials/layout-start.html.php';

$haveCount = 0;
foreach ($ingredients as $ingredient) {
    // Fuzzy "maybe" matches don't count as having the ingredient.
    if ($ingredient['level'] !== null && $ingredient['level'] !== 'fuzzy') {
        $haveCount++;
    }
}

/** Badge class and label for one ingredient's pantry match level. */
$matchBadge = static function (?string $level, ?string $pantryName): array {
    switch ($level) {
        case 'exact':
            return ['badge--ok', 'Have it'];
        case 'family':
            return ['badge--warn', 'Substitute: ' . $pantryName];
        case 'category':
            return ['badge--danger', 'Risky swap: ' . $pantryName];
        case 'fuzzy':
            return ['badge--warn', 'Maybe: ' . $pantryName];
        default:
            return ['', 'Missing'];
    }
};
?>
                    <header class="page-head">
                        <div>
                            <p class="page-eyebrow">RECIPE<?= ($recipe['cuisine'] ?? '') !== '' && $recipe['cuisine'] !== null ? ' · ' . htmlspecialchars($recipe['cuisine']) : '' ?></p>
                            <h1 class="page-title"><?= htmlspecialchars($recipe['title']) ?></h1>
                            <p class="page-sub"><?= htmlspecialchars((string) $recipe['description']) ?></p>
                        </div>
                        <div class="page-actions">
                            <a class="btn btn--soft" href="/recipes">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 6-6 6 6 6"></path>
                                </svg>
                                All recipes
                            </a>
                        </div>
                    </header>

                    <section class="stats" aria-label="Recipe summary">
                        <div class="stat">
                            <div class="stat-body">
                                <span class="stat-value"><?= (int) $recipe['time_minutes'] ?></span>
                                <span class="stat-label">Minutes</span>
                            </div>
                            <span class="stat-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="8.5"></circle>
                                    <path d="M12 7.5V12l3 2"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="stat">
                            <div class="stat-body">
                                <span class="stat-value"><?= (int) $recipe['servings'] ?></span>
                                <span class="stat-label">Servings</span>
                            </div>
                            <span class="stat-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 3h12M7 3v5a5 5 0 0 0 10 0V3M12 13v8M8.5 21h7"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="stat">
                            <div class="stat-body">
                                <span class="stat-value"><?= $haveCount ?>/<?= count($ingredients) ?></span>
                                <span class="stat-label">In your pantry</span>
                            </div>
                            <span class="stat-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5z"></path>
                                    <path d="M4 8.5 12 13l8-4.5M12 13v7"></path>
                                </svg>
                            </span>
                        </div>
                    </section>

                    <div class="section split">
                        <section class="card">
                            <div class="card-head">
                                <h2 class="card-title">Ingredients</h2>
                                <span class="badge badge--ok"><span class="badge-dot"></span><?= $haveCount ?> of <?= count($ingredients) ?> ready</span>
                            </div>
                            <div class="card-body">
                                <div class="check-list">
<?php foreach ($ingredients as $ingredient):
    [$badgeClass, $badgeLabel] = $matchBadge($ingredient['level'], $ingredient['pantry_name']);
    $isHaveIt = $ingredient['level'] !== null && $ingredient['level'] !== 'fuzzy';
?>
                                    <label>
                                        <input type="checkbox"<?= $isHaveIt ? ' checked' : '' ?> disabled>
                                        <span>
                                            <?= htmlspecialchars($ingredient['name']) ?>
<?php if ($ingredient['quantity'] !== null && $ingredient['quantity'] !== ''): ?>
                                            <span class="cell-muted">· <?= htmlspecialchars($ingredient['quantity']) ?></span>
<?php endif; ?>
<?php if ($badgeClass !== ''): ?>
                                            <span class="badge <?= $badgeClass ?>"><span class="badge-dot"></span><?= htmlspecialchars($badgeLabel) ?></span>
<?php else: ?>
                                            <span class="cell-muted"><?= htmlspecialchars($badgeLabel) ?></span>
<?php endif; ?>
                                        </span>
                                    </label>
<?php endforeach; ?>
                                </div>
                            </div>
                        </section>

                        <aside class="stack">
                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Tags</h2>
                                </div>
                                <div class="card-body">
                                    <div class="pills">
<?php foreach ($tags as $tag): ?>
                                        <a class="pill" href="/recipes?tag=<?= htmlspecialchars($tag['slug']) ?>"><?= htmlspecialchars($tag['name']) ?></a>
<?php endforeach; ?>
                                    </div>
                                </div>
                            </section>

                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">How to cook it</h2>
                                </div>
                                <div class="card-body">
                                    <ol class="steps">
<?php foreach ($steps as $step): ?>
                                        <li><?= htmlspecialchars($step['instruction']) ?></li>
<?php endforeach; ?>
                                    </ol>
                                </div>
                            </section>
                        </aside>
                    </div>

                    <p class="page-footnote">
                        Missing something? Swap in whatever you have — recipes are a starting point, not a rulebook.
                    </p>
<?php require __DIR__ . '/partials/layout-end.html.php'; ?>
