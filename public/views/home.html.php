<?php

$activeNav = 'home';
require __DIR__ . '/partials/layout-start.html.php';
?>
                    <header class="page-head">
                        <div>
                            <p class="page-eyebrow">YOUR KITCHEN / PANTRY</p>
                            <h1 class="page-title">Good things in store.</h1>
                            <p class="page-sub">
                                A little care for what you have. A little inspiration for what's next.
                            </p>
                        </div>
                        <div class="page-actions">
                            <a class="btn btn--primary" href="#">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                    <path d="M12 5v14M5 12h14"></path>
                                </svg>
                                Add item
                            </a>
                        </div>
                    </header>

                    <section class="stats" aria-label="Pantry summary">
                        <div class="stat">
                            <div class="stat-body">
                                <span class="stat-value">24</span>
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
                                <span class="stat-value">5</span>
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
                                <span class="stat-value">1</span>
                                <span class="stat-label">Expired item</span>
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
                            </span>
                            <a class="btn btn--white" href="/recipes/1">View recipe</a>
                        </div>
                    </div>

                    <div class="section split">
                        <section class="card" id="pantry">
                            <div class="card-head">
                                <div class="tabs">
                                    <button class="tab is-active" type="button">All items <span class="tab-count">24</span></button>
                                    <button class="tab" type="button">Use soon <span class="tab-count">5</span></button>
                                    <button class="tab" type="button">Low stock <span class="tab-count">3</span></button>
                                </div>
                                <div class="card-tools">
                                    <div class="search-inline">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                                            <circle cx="11" cy="11" r="7"></circle>
                                            <path d="m16.5 16.5 4 4"></path>
                                        </svg>
                                        <input type="search" placeholder="Search ingredients" aria-label="Search ingredients">
                                    </div>
                                    <select class="select select--inline" aria-label="Sort items">
                                        <option>Sort: soonest expiry</option>
                                        <option>Sort: name</option>
                                        <option>Sort: category</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-body card-body--flush">
                                <table class="table table--pantry">
                                    <thead>
                                        <tr>
                                            <th class="col-check"><input type="checkbox" aria-label="Select all items"></th>
                                            <th>Item</th>
                                            <th>Category</th>
                                            <th>Quantity</th>
                                            <th>Expires</th>
                                            <th>Status</th>
                                            <th class="col-actions"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="row--attention">
                                            <td><input type="checkbox" aria-label="Select Greek yogurt"></td>
                                            <td>
                                                <span class="cell-title">Greek yogurt</span>
                                                <span class="cell-sub">Top shelf</span>
                                            </td>
                                            <td class="cell-muted">Dairy</td>
                                            <td class="is-nowrap">2 tubs</td>
                                            <td class="is-nowrap">Dec 2</td>
                                            <td><span class="badge badge--danger"><span class="badge-dot"></span>Today</span></td>
                                            <td class="is-right"><button class="icon-btn" type="button" aria-label="More options"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="6" cy="12" r="1.6"></circle><circle cx="12" cy="12" r="1.6"></circle><circle cx="18" cy="12" r="1.6"></circle></svg></button></td>
                                        </tr>
                                        <tr>
                                            <td><input type="checkbox" aria-label="Select baby spinach"></td>
                                            <td>
                                                <span class="cell-title">Baby spinach</span>
                                                <span class="cell-sub">Bottom shelf</span>
                                            </td>
                                            <td class="cell-muted">Produce</td>
                                            <td class="is-nowrap">1 bag</td>
                                            <td class="is-nowrap">Dec 3</td>
                                            <td><span class="badge badge--warn"><span class="badge-dot"></span>1 day left</span></td>
                                            <td class="is-right"><button class="icon-btn" type="button" aria-label="More options"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="6" cy="12" r="1.6"></circle><circle cx="12" cy="12" r="1.6"></circle><circle cx="18" cy="12" r="1.6"></circle></svg></button></td>
                                        </tr>
                                        <tr>
                                            <td><input type="checkbox" aria-label="Select sourdough bread"></td>
                                            <td>
                                                <span class="cell-title">Sourdough bread</span>
                                                <span class="cell-sub">Bread bin</span>
                                            </td>
                                            <td class="cell-muted">Bakery</td>
                                            <td class="is-nowrap">½ loaf</td>
                                            <td class="is-nowrap">Dec 4</td>
                                            <td><span class="badge badge--warn"><span class="badge-dot"></span>2 days left</span></td>
                                            <td class="is-right"><button class="icon-btn" type="button" aria-label="More options"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="6" cy="12" r="1.6"></circle><circle cx="12" cy="12" r="1.6"></circle><circle cx="18" cy="12" r="1.6"></circle></svg></button></td>
                                        </tr>
                                        <tr>
                                            <td><input type="checkbox" aria-label="Select cherry tomatoes"></td>
                                            <td>
                                                <span class="cell-title">Cherry tomatoes</span>
                                                <span class="cell-sub">Fridge</span>
                                            </td>
                                            <td class="cell-muted">Produce</td>
                                            <td class="is-nowrap">300 g</td>
                                            <td class="is-nowrap">Dec 5</td>
                                            <td><span class="badge badge--ok"><span class="badge-dot"></span>Fresh</span></td>
                                            <td class="is-right"><button class="icon-btn" type="button" aria-label="More options"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="6" cy="12" r="1.6"></circle><circle cx="12" cy="12" r="1.6"></circle><circle cx="18" cy="12" r="1.6"></circle></svg></button></td>
                                        </tr>
                                        <tr>
                                            <td><input type="checkbox" aria-label="Select feta cheese"></td>
                                            <td>
                                                <span class="cell-title">Feta cheese</span>
                                                <span class="cell-sub">Top shelf</span>
                                            </td>
                                            <td class="cell-muted">Dairy</td>
                                            <td class="is-nowrap">150 g</td>
                                            <td class="is-nowrap">Dec 6</td>
                                            <td><span class="badge badge--ok"><span class="badge-dot"></span>Fresh</span></td>
                                            <td class="is-right"><button class="icon-btn" type="button" aria-label="More options"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="6" cy="12" r="1.6"></circle><circle cx="12" cy="12" r="1.6"></circle><circle cx="18" cy="12" r="1.6"></circle></svg></button></td>
                                        </tr>
                                        <tr>
                                            <td><input type="checkbox" aria-label="Select penne pasta"></td>
                                            <td>
                                                <span class="cell-title">Penne pasta</span>
                                                <span class="cell-sub">Dry cupboard</span>
                                            </td>
                                            <td class="cell-muted">Pantry</td>
                                            <td class="is-nowrap">500 g</td>
                                            <td class="is-nowrap">Mar 2027</td>
                                            <td><span class="badge badge--ok"><span class="badge-dot"></span>In stock</span></td>
                                            <td class="is-right"><button class="icon-btn" type="button" aria-label="More options"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="6" cy="12" r="1.6"></circle><circle cx="12" cy="12" r="1.6"></circle><circle cx="18" cy="12" r="1.6"></circle></svg></button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-foot">
                                <span>Showing 6 of 24 items</span>
                                <a class="link" href="#pantry">View all</a>
                            </div>
                        </section>

                        <aside class="stack">
                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Quick add</h2>
                                </div>
                                <div class="card-body stack stack--sm">
                                    <div class="field">
                                        <label class="field-label" for="item-name">Item name</label>
                                        <input class="input" id="item-name" type="text" placeholder="e.g. Greek yogurt">
                                    </div>
                                    <div class="field-row">
                                        <div class="field">
                                            <label class="field-label" for="item-qty">Quantity</label>
                                            <input class="input" id="item-qty" type="text" value="1">
                                        </div>
                                        <div class="field">
                                            <label class="field-label" for="item-unit">Unit</label>
                                            <select class="select" id="item-unit">
                                                <option>pcs</option>
                                                <option>g</option>
                                                <option>kg</option>
                                                <option>pack</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label class="field-label" for="item-expiry">Expiration date</label>
                                        <input class="input" id="item-expiry" type="date">
                                    </div>
                                    <div class="field-row">
                                        <div class="field">
                                            <label class="field-label" for="item-storage">Storage</label>
                                            <select class="select" id="item-storage">
                                                <option>Fridge</option>
                                                <option>Freezer</option>
                                                <option>Pantry</option>
                                                <option>Bread bin</option>
                                            </select>
                                        </div>
                                        <div class="field">
                                            <label class="field-label" for="item-category">Category</label>
                                            <select class="select" id="item-category">
                                                <option>Produce</option>
                                                <option>Dairy</option>
                                                <option>Bakery</option>
                                                <option>Pantry</option>
                                                <option>Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <button class="btn btn--primary btn--block" type="button">Add to pantry</button>
                                </div>
                            </section>

                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Running low</h2>
                                    <a class="link" href="#">See all</a>
                                </div>
                                <div class="card-body card-body--soft">
                                    <div class="item-row">
                                        <span class="item-row-text">
                                            <span class="item-row-title">Olive oil</span>
                                            <span class="item-row-sub">about 100 ml left</span>
                                        </span>
                                        <span class="badge badge--warn">Low</span>
                                    </div>
                                    <div class="item-row">
                                        <span class="item-row-text">
                                            <span class="item-row-title">Basmati rice</span>
                                            <span class="item-row-sub">about 150 g left</span>
                                        </span>
                                        <span class="badge badge--warn">Low</span>
                                    </div>
                                    <div class="item-row">
                                        <span class="item-row-text">
                                            <span class="item-row-title">Eggs</span>
                                            <span class="item-row-sub">2 left</span>
                                        </span>
                                        <span class="badge badge--warn">Low</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <button class="btn btn--soft btn--block" type="button">Add to shopping list</button>
                                </div>
                            </section>
                        </aside>
                    </div>
<?php require __DIR__ . '/partials/layout-end.html.php'; ?>
