<?php

$activeNav = '';
require __DIR__ . '/partials/layout-start.html.php';
?>
                    <div class="error-page">
                        <div class="card error-card">
                            <p class="page-eyebrow">Error 404</p>
                            <p class="error-code">404</p>
                            <h1 class="page-title">Nothing cooking here.</h1>
                            <p class="page-sub">
                                The page you are looking for does not exist or has moved.
                                Head back to the kitchen or browse your recipes.
                            </p>
                            <div class="cluster cluster--center mt-5">
                                <a class="btn btn--primary" href="/">Back to kitchen</a>
                                <a class="btn btn--ghost" href="/recipes">Recipes</a>
                            </div>
                        </div>
                    </div>
<?php require __DIR__ . '/partials/layout-end.html.php'; ?>
