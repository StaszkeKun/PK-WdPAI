<?php

$activeNav = 'recipes';
require __DIR__ . '/partials/layout-start.html.php';
?>
                    <header class="page-head">
                        <div>
                            <p class="page-eyebrow">Recipe / #<?= htmlspecialchars((string) $recipeId) ?></p>
                            <h1 class="page-title">Lemon &amp; spinach pasta</h1>
                            <p class="meta-line mt-3">
                                <span>20 min</span>
                                <span>Easy</span>
                                <span>4 servings</span>
                            </p>
                            <p class="page-sub">
                                A bright, green pasta built around spinach and feta that are already
                                waiting in the fridge.
                            </p>
                        </div>
                        <div class="page-actions">
                            <a class="btn btn--ghost" href="#">Share</a>
                            <a class="btn btn--primary" href="#">Save recipe</a>
                        </div>
                    </header>

                    <div class="split">
                        <div class="stack">
                            <div class="media media--wide">Dish photo</div>

                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Ingredients</h2>
                                    <span class="card-hint">4 servings</span>
                                </div>
                                <div class="card-body card-body--flush">
                                    <table class="table table--ingredients">
                                        <thead>
                                            <tr>
                                                <th class="col-amount">Amount</th>
                                                <th>Ingredient</th>
                                                <th>Notes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="is-nowrap cell-strong">250 g</td>
                                                <td class="cell-title">Penne pasta</td>
                                                <td class="cell-muted">from the dry cupboard</td>
                                            </tr>
                                            <tr>
                                                <td class="is-nowrap cell-strong">200 g</td>
                                                <td class="cell-title">Baby spinach</td>
                                                <td class="cell-muted">washed, tough stems removed</td>
                                            </tr>
                                            <tr class="row--attention">
                                                <td class="is-nowrap cell-strong">150 g</td>
                                                <td class="cell-title">Feta cheese</td>
                                                <td class="cell-muted">crumbled — expires this week</td>
                                            </tr>
                                            <tr>
                                                <td class="is-nowrap cell-strong">1</td>
                                                <td class="cell-title">Lemon</td>
                                                <td class="cell-muted">zest and juice</td>
                                            </tr>
                                            <tr>
                                                <td class="is-nowrap cell-strong">2 cloves</td>
                                                <td class="cell-title">Garlic</td>
                                                <td class="cell-muted">thinly sliced</td>
                                            </tr>
                                            <tr>
                                                <td class="is-nowrap cell-strong">2 tbsp</td>
                                                <td class="cell-title">Olive oil</td>
                                                <td class="cell-muted">&nbsp;</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-foot">
                                    <span>Makes enough for four</span>
                                    <a class="link" href="#">Add missing to list</a>
                                </div>
                            </section>

                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Method</h2>
                                    <span class="card-hint">about 20 minutes</span>
                                </div>
                                <div class="card-body">
                                    <ol class="steps">
                                        <li>
                                            <div>
                                                <strong>Cook the pasta</strong>
                                                Boil it in well-salted water until al dente, then keep a cup
                                                of the cooking water before draining.
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <strong>Wilt the spinach</strong>
                                                Warm the olive oil, add the garlic for thirty seconds, then the
                                                spinach until it has just collapsed.
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <strong>Bring it together</strong>
                                                Toss the pasta with the spinach, lemon zest and juice, loosening
                                                the sauce with a splash of the cooking water.
                                            </div>
                                        </li>
                                        <li>
                                            <div>
                                                <strong>Finish and serve</strong>
                                                Fold through the feta, season to taste and eat straight away
                                                while the spinach is still bright.
                                            </div>
                                        </li>
                                    </ol>
                                </div>
                            </section>
                        </div>

                        <aside class="stack">
                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Add to plan</h2>
                                </div>
                                <div class="card-body stack stack--sm">
                                    <div class="field">
                                        <label class="field-label" for="plan-day">Day</label>
                                        <select class="select" id="plan-day">
                                            <option>Monday</option>
                                            <option>Tuesday</option>
                                            <option>Wednesday</option>
                                            <option>Thursday</option>
                                        </select>
                                    </div>
                                    <div class="field-row">
                                        <div class="field">
                                            <label class="field-label" for="plan-meal">Meal</label>
                                            <select class="select" id="plan-meal">
                                                <option>Dinner</option>
                                                <option>Lunch</option>
                                            </select>
                                        </div>
                                        <div class="field">
                                            <label class="field-label" for="plan-servings">Servings</label>
                                            <input class="input" id="plan-servings" type="text" value="4">
                                        </div>
                                    </div>
                                    <button class="btn btn--primary btn--block" type="button">Add to plan</button>
                                </div>
                            </section>

                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Details</h2>
                                </div>
                                <div class="card-body">
                                    <dl class="meta-list">
                                        <div>
                                            <dt>Prep</dt>
                                            <dd>10 min</dd>
                                        </div>
                                        <div>
                                            <dt>Cook</dt>
                                            <dd>15 min</dd>
                                        </div>
                                        <div>
                                            <dt>Serves</dt>
                                            <dd>4</dd>
                                        </div>
                                        <div>
                                            <dt>Difficulty</dt>
                                            <dd>Easy</dd>
                                        </div>
                                    </dl>
                                </div>
                            </section>

                            <section class="card">
                                <div class="card-head">
                                    <h2 class="card-title">Good to know</h2>
                                </div>
                                <div class="card-body stack stack--sm text-sm muted">
                                    <p>
                                        Uses the spinach and feta that are closest to their date — no
                                        extra shopping needed.
                                    </p>
                                    <div class="chips mt-3">
                                        <span class="chip">weeknight</span>
                                        <span class="chip">vegetarian</span>
                                        <span class="chip">leftovers</span>
                                    </div>
                                </div>
                                <div class="card-foot">
                                    <a class="link" href="/recipes">Back to recipe book</a>
                                </div>
                            </section>
                        </aside>
                    </div>
<?php require __DIR__ . '/partials/layout-end.html.php'; ?>
