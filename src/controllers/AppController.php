<?php

declare(strict_types=1);

namespace App\Controller;

abstract class AppController
{
    /**
     * Blocks the action for guests: redirects to the sign-in page.
     * Call it first in every action that requires a logged-in user.
     */
    protected function requireLogin(): void
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: /login', true, 302);
            exit;
        }
    }

    protected function flash(string $key, mixed $value): void
    {
        $_SESSION['flash'][$key] = $value;
    }

    protected function takeFlash(string $key): mixed
    {
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);

        return $value;
    }

    protected function redirect(string $location): never
    {
        header('Location: ' . $location, true, 302);
        exit;
    }

    protected function render(string $template, array $variables = []): void
    {
        $templatePath = dirname(__DIR__, 2) . '/public/views/' . $template . '.html.php';

        if (!is_file($templatePath)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        extract($variables, EXTR_SKIP);
        require $templatePath;
    }
}