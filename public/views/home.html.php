<?php
/**
 * Pantry dashboard. All data comes from DefaultController::index().
 *
 * - $stats    — header counters (total, use_soon, expired, low),
 * - $items    — pantry rows for the active tab/search/sort,
 * - $lowItems — items at or below their low-stock threshold,
 * - $tab, $query, $sort — active list filters,
 * - $units, $storages, $categories — add-ingredient form options,
 * - $success / $error — flash messages from adding an item.
 */

$activeNav = 'home';
require __DIR__ . '/partials/layout-start.html.php';

$today = new DateTimeImmutable('today');

/** Compact quantity: 2.00 -> 2, 0.50 -> 0.5, 300.00 -> 300. */
$formatQuantity = static function (float|string $value): string {
    return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
};

/** "Dec 2" this year, "Mar 2027" otherwise, em dash when there is no date. */
$formatExpiry = static function (?string $date): string {
    if ($date === null) {
        return '—';
    }
    $expiry = new DateTimeImmutable($date);

    return $expiry->format('Y') === (new DateTimeImmutable())->format('Y')
        ? $expiry->format('M j')
        : $expiry->format('M Y');
};

/** Badge class and label for an expiry date. */
$statusFor = static function (?string $date) use ($today): array {
    if ($date === null) {
        return ['badge--ok', 'In stock'];
    }
    $days = (int) $today->diff(new DateTimeImmutable($date))->format('%r%a');
    if ($days < 0) {
        return ['badge--danger', 'Expired'];
    }
    if ($days === 0) {
        return ['badge--danger', 'Today'];
    }
    if ($days === 1) {
        return ['badge--warn', '1 day left'];
    }
    if ($days <= 2) {
        return ['badge--warn', $days . ' days left'];
    }

    return ['badge--ok', 'Fresh'];
};

/** Keeps the current sort when switching tabs. */
$tabUrl = static function (string $target) use ($sort): string {
    $params = array_filter(['tab' => $target, 'sort' => $sort]);

    return '/' . ($params === [] ? '' : '?' . http_build_query($params));
};

$tabs = [
    'all' => 'All items',
    'soon' => 'Use soon',
    'low' => 'Low stock',
];
?>
                    <header class="page-head">
                        <div>
                            <p class="page-eyebrow">YOUR KITCHEN / PANTRY</p>
                            <h1 class="page-title">Good things in store.</h1>
                            <p class="page-sub">
                                A little care for what you have. A little inspiration for what's next.
                            </p>
                        </div>
                    </header>

                    <section class="stats" aria-label="Pantry summary">
                        <div class="stat">
                            <div class="stat-body">
                                <span class="stat-value"><?= (int) $stats['total'] ?></span>
                                <span class="stat-label">Ingredients</span>
                            </div>
                            <span class="stat-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5z"></path>
                                    <path d="M4 8.5 12 13l8-4.5M12 13v7"></path>
                                </svg>
                            </span>
                        </div>
                        <div class="stat">
                            <div class="stat-body">
                                <span class="stat-value"><?= (int) $stats['use_soon'] ?></span>
                                <span class="stat-label">Use this week</span>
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
                                <span class="stat-value"><?= (int) $stats['expired'] ?></span>
                                <span class="stat-label">Expired item<?= $stats['expired'] === 1 ? '' : 's' ?></span>
                            </div>
                            <span class="stat-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="8.5"></circle>
                                    <path d="M12 7.5V13M12 16.5v.5"></path>
                                </svg>
                            </span>
                        </div>
                    </section>

                    <div class="section">
                        <div class="recipe-banner">
                            <span class="recipe-banner-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 4c-9 0-15 4-15 11 0 3 2 5 5 5 7 0 10-8 10-16z"></path>
                                    <path d="M5 20c2-6 6-9 11-11"></path>
                                </svg>
                            </span>
                            <span class="recipe-banner-text">
                                <span class="recipe-banner-title">Baby spinach is on its last day</span>
                                <span class="recipe-banner-sub">Make lemon &amp; spinach pasta — it uses up 5 things you already have.</span>
                                <span class="recipe-banner-disclaimer">Demo only — smart recipe recommendations based on your pantry are coming later.</span>
                            </span>
                            <a class="btn btn--white" href="/recipes">View recipe</a>
                        </div>
                    </div>

                    <div class="section split">
                        <section class="card" id="pantry">
                            <div class="card-head">
                                <div class="tabs">
<?php foreach ($tabs as $tabId => $tabLabel): ?>
                                    <a class="tab<?= $tab === $tabId ? ' is-active' : '' ?>" href="<?= htmlspecialchars($tabUrl($tabId)) ?>">
                                        <?= htmlspecialchars($tabLabel) ?> <span class="tab-count"><?= (int) $tabCounts[$tabId] ?></span>
                                    </a>
<?php endforeach; ?>
                                </div>
                                <div class="card-tools">
                                    <div class="search-inline">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                            <circle cx="11" cy="11" r="7"></circle>
                                            <path d="m16.5 16.5 4 4"></path>
                                        </svg>
                                        <input type="search" placeholder="Search ingredients" aria-label="Search ingredients" data-pantry-search>
                                    </div>
                                    <form method="get" action="/">
                                        <input type="hidden" name="tab" value="<?= htmlspecialchars($tab) ?>">
                                        <select class="select select--inline" name="sort" aria-label="Sort items" onchange="this.form.submit()">
                                            <option value="expiry"<?= $sort === 'expiry' ? ' selected' : '' ?>>Sort: soonest expiry</option>
                                            <option value="name"<?= $sort === 'name' ? ' selected' : '' ?>>Sort: name</option>
                                            <option value="category"<?= $sort === 'category' ? ' selected' : '' ?>>Sort: category</option>
                                        </select>
                                    </form>
                                </div>
                            </div>
<?php if ($success !== null || $error !== null): ?>
                            <div class="card-body">
<?php if ($success !== null): ?>
                                <div class="notice notice--info" role="status">
                                    <span class="notice-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m5 12.5 4.5 4.5L19 7.5"></path>
                                        </svg>
                                    </span>
                                    <span class="notice-text"><?= htmlspecialchars((string) $success) ?></span>
                                </div>
<?php endif; ?>
<?php if ($error !== null): ?>
                                <div class="notice notice--warn" role="alert">
                                    <span class="notice-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                                            <circle cx="12" cy="12" r="8.5"></circle>
                                            <path d="M12 7.5V13M12 16.5v.5"></path>
                                        </svg>
                                    </span>
                                    <span class="notice-text"><?= htmlspecialchars((string) $error) ?></span>
                                </div>
<?php endif; ?>
                            </div>
<?php endif; ?>
                            <div class="card-body card-body--flush">
                                <div class="card-body" data-pantry-empty hidden>
                                    <p class="card-hint">Nothing matches your search.</p>
                                </div>
<?php if ($items === []): ?>
                                <div class="card-body">
                                    <p class="card-hint">Your pantry is empty here — add an item to get started.</p>
                                </div>
<?php else: ?>
                                <table class="table table--pantry">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Category</th>
                                            <th>Quantity</th>
                                            <th>Expires</th>
                                            <th>Status</th>
                                            <th class="col-actions"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
<?php foreach ($items as $item):
    [$statusClass, $statusLabel] = $statusFor($item['expires_on']);
    $isDanger = $statusClass === 'badge--danger';
?>
                                        <tr<?= $isDanger ? ' class="row--attention"' : '' ?> data-pantry-row data-name="<?= htmlspecialchars(mb_strtolower($item['name'])) ?>">
                                            <td>
                                                <span class="cell-title"><?= htmlspecialchars($item['name']) ?></span>
                                                <span class="cell-sub"><?= htmlspecialchars($item['storage']) ?></span>
                                            </td>
                                            <td class="cell-muted"><?= htmlspecialchars($item['category']) ?></td>
                                            <td class="is-nowrap"><?= htmlspecialchars($formatQuantity($item['quantity']) . ' ' . $item['unit']) ?></td>
                                            <td class="is-nowrap"><?= htmlspecialchars($formatExpiry($item['expires_on'])) ?></td>
                                            <td>
                                                <span class="badge <?= $statusClass ?>"><span class="badge-dot"></span><?= htmlspecialchars($statusLabel) ?></span>
                                            </td>
                                            <td class="is-right">
                                                <details class="row-menu" data-row-menu>
                                                    <summary class="icon-btn" aria-label="Item options for <?= htmlspecialchars($item['name']) ?>"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="6" cy="12" r="1.6"></circle><circle cx="12" cy="12" r="1.6"></circle><circle cx="18" cy="12" r="1.6"></circle></svg></summary>
                                                    <div class="row-menu-pop">
                                                        <form class="row-menu-threshold" method="post" action="/ingredients/<?= (int) $item['id'] ?>/threshold">
                                                            <label class="field-label" for="threshold-<?= (int) $item['id'] ?>">Low stock at</label>
                                                            <div class="row-menu-threshold-row">
                                                                <input class="input" id="threshold-<?= (int) $item['id'] ?>" name="threshold" type="number" min="0" step="any"
                                                                       inputmode="decimal" placeholder="off"
                                                                       value="<?= $item['low_stock_threshold'] !== null ? htmlspecialchars($formatQuantity($item['low_stock_threshold'])) : '' ?>">
                                                                <button class="btn btn--soft btn--sm" type="submit">Save</button>
                                                            </div>
                                                        </form>
                                                        <form method="post" action="/ingredients/<?= (int) $item['id'] ?>/delete" onsubmit="return confirm('Delete <?= htmlspecialchars($item['name']) ?> from your pantry?');">
                                                            <button class="btn btn--danger btn--sm btn--block" type="submit">Delete</button>
                                                        </form>
                                                    </div>
                                                </details>
                                            </td>
                                        </tr>
<?php endforeach; ?>
                                    </tbody>
                                </table>
<?php endif; ?>
                            </div>
                            <div class="card-foot">
                                <span data-pantry-showing data-pantry-total="<?= (int) $stats['total'] ?>">Showing <?= count($items) ?> of <?= (int) $stats['total'] ?> items</span>
<?php if ($tab !== 'all'): ?>
                                <a class="link" href="<?= htmlspecialchars($tabUrl('all')) ?>">View all</a>
<?php else: ?>
                                <span class="card-hint">Sorted by soonest expiry</span>
<?php endif; ?>
                            </div>
                        </section>

                        <aside class="stack">
                            <section class="card" id="add-ingredient">
                                <div class="card-head">
                                    <h2 class="card-title">Add ingredient</h2>
                                </div>
                                <div class="card-body stack stack--sm">
                                    <form method="post" action="/" novalidate>
                                        <div class="stack stack--sm">
                                            <div class="field">
                                                <label class="field-label" for="item-name">Item name</label>
                                                <input class="input" id="item-name" name="name" type="text" placeholder="e.g. Greek yogurt" required maxlength="120">
                                            </div>
                                            <div class="field-row">
                                                <div class="field">
                                                    <label class="field-label" for="item-qty">Quantity</label>
                                                    <input class="input" id="item-qty" name="quantity" type="text" inputmode="decimal" value="1" required>
                                                </div>
                                                <div class="field">
                                                    <label class="field-label" for="item-unit">Unit</label>
                                                    <select class="select" id="item-unit" name="unit">
<?php foreach ($units as $unit): ?>
                                                        <option><?= htmlspecialchars($unit) ?></option>
<?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="field-row">
                                                <div class="field">
                                                    <label class="field-label" for="item-expiry">Expiration date</label>
                                                    <input class="input" id="item-expiry" name="expires_on" type="date">
                                                </div>
                                                <div class="field">
                                                    <label class="field-label" for="item-low">Low stock at</label>
                                                    <input class="input" id="item-low" name="low_threshold" type="number" min="0" step="any" inputmode="decimal" placeholder="off">
                                                </div>
                                            </div>
                                            <div class="field-row">
                                                <div class="field">
                                                    <label class="field-label" for="item-storage">Storage</label>
                                                    <select class="select" id="item-storage" name="storage">
<?php foreach ($storages as $storage): ?>
                                                        <option><?= htmlspecialchars($storage) ?></option>
<?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="field">
                                                    <label class="field-label" for="item-category">Category</label>
                                                    <select class="select" id="item-category" name="category">
<?php foreach ($categories as $category): ?>
                                                        <option><?= htmlspecialchars($category) ?></option>
<?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <button class="btn btn--primary btn--block" type="submit">Add to pantry</button>
                                        </div>
                                    </form>
                                </div>
                            </section>

                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Running low</h2>
                                    <a class="link" href="<?= htmlspecialchars($tabUrl('low')) ?>">See all</a>
                                </div>
                                <div class="card-body card-body--soft">
<?php if ($lowItems === []): ?>
                                    <p class="card-hint">Nothing is running low right now.</p>
<?php else: ?>
<?php foreach ($lowItems as $lowItem): ?>
                                    <div class="item-row">
                                        <span class="item-row-text">
                                            <span class="item-row-title"><?= htmlspecialchars($lowItem['name']) ?></span>
                                            <span class="item-row-sub">about <?= htmlspecialchars($formatQuantity($lowItem['quantity']) . ' ' . $lowItem['unit']) ?> left</span>
                                        </span>
                                        <span class="badge badge--warn">Low</span>
                                    </div>
<?php endforeach; ?>
<?php endif; ?>
                                </div>
                                <div class="card-body">
                                    <button class="btn btn--soft btn--block" type="button">Add to shopping list</button>
                                </div>
                            </section>
                        </aside>
                    </div>
                    <script>
                        // Instant pantry search: filters the table rows in the
                        // browser as you type, no page reload.
                        (function () {
                            var search = document.querySelector('[data-pantry-search]');
                            var rows = Array.prototype.slice.call(document.querySelectorAll('[data-pantry-row]'));
                            if (!search || rows.length === 0) {
                                return;
                            }

                            var empty = document.querySelector('[data-pantry-empty]');
                            var showing = document.querySelector('[data-pantry-showing]');
                            var total = showing ? parseInt(showing.getAttribute('data-pantry-total'), 10) : rows.length;

                            search.addEventListener('input', function () {
                                var query = search.value.trim().toLowerCase();
                                var visible = 0;

                                rows.forEach(function (row) {
                                    var match = query === '' || row.getAttribute('data-name').indexOf(query) !== -1;
                                    row.hidden = !match;
                                    if (match) {
                                        visible++;
                                    }
                                });

                                if (empty) {
                                    empty.hidden = visible !== 0;
                                }
                                if (showing) {
                                    showing.textContent = 'Showing ' + visible + ' of ' + total + ' items';
                                }
                            });
                        })();
                    </script>
<?php require __DIR__ . '/partials/layout-end.html.php'; ?>
