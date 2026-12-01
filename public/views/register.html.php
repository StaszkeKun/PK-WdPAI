<?php
/**
 * Registration page. Standalone (no sidebar shell) but uses the same
 * stylesheet, design tokens and components as the rest of the app.
 *
 * Variables from AuthController::registerForm():
 * - $errors — list of validation messages,
 * - $values — previously typed ['name' => …, 'email' => …].
 */
$errors = $errors ?? [];
$values = $values ?? [];
$name = (string) ($values['name'] ?? '');
$email = (string) ($values['email'] ?? '');

$themePrePaint = <<<'HTML'
<script>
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
HTML;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= htmlspecialchars((string) $pageTitle) ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <?= $themePrePaint ?>
</head>
<body class="auth-page">
    <div class="auth-shell">
        <a class="brand brand--auth" href="/">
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

        <section class="card auth-card">
            <div class="card-head">
                <h1 class="card-title">Create your account</h1>
                <p class="card-hint">Join thyme and save what you have.</p>
            </div>
            <div class="card-body">
<?php if ($errors !== []): ?>
                <div class="notice notice--warn" role="alert">
                    <span class="notice-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                            <circle cx="12" cy="12" r="8.5"></circle>
                            <path d="M12 7.5V13M12 16.5v.5"></path>
                        </svg>
                    </span>
                    <span class="notice-text">
                        <span class="notice-title">Please fix the following:</span>
                        <ul class="notice-list">
<?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars((string) $error) ?></li>
<?php endforeach; ?>
                        </ul>
                    </span>
                </div>
<?php endif; ?>
                <form method="post" action="/register" novalidate>
                    <div class="field">
                        <label class="field-label" for="register-name">Name</label>
                        <input class="input" type="text" id="register-name" name="name"
                               value="<?= htmlspecialchars($name) ?>"
                               autocomplete="name" required autofocus>
                    </div>
                    <div class="field">
                        <label class="field-label" for="register-email">Email</label>
                        <input class="input" type="email" id="register-email" name="email"
                               value="<?= htmlspecialchars($email) ?>"
                               autocomplete="email" required>
                    </div>
                    <div class="field">
                        <label class="field-label" for="register-password">Password</label>
                        <input class="input" type="password" id="register-password" name="password"
                               autocomplete="new-password" minlength="8" required>
                        <span class="field-hint">At least 8 characters.</span>
                    </div>
                    <button class="btn btn--primary btn--block" type="submit">Create account</button>
                </form>
            </div>
            <div class="card-foot">
                Already have an account? <a class="link" href="/login">Sign in</a>
            </div>
        </section>
    </div>
</body>
</html>
