<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;

final class AuthController extends AppController
{
    public function loginForm(): void
    {
        $this->render('login', [
            'pageTitle' => 'Sign in — Thyme',
            'error' => $this->takeFlash('login_error'),
            'email' => $this->takeFlash('login_email'),
        ]);
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $this->flash('login_error', 'Enter your email and password.');
            $this->flash('login_email', $email);
            $this->redirect('/login');
        }

        $statement = Database::getConnection()->prepare(
            'SELECT id, email, name, password FROM users WHERE email = :email',
        );
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        if ($user === false || !password_verify($password, $user['password'])) {
            $this->flash('login_error', 'Incorrect email or password.');
            $this->flash('login_email', $email);
            $this->redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $this->redirect('/');
    }

    public function registerForm(): void
    {
        $this->render('register', [
            'pageTitle' => 'Create account — Thyme',
            'errors' => $this->takeFlash('register_errors'),
            'values' => $this->takeFlash('register_values'),
        ]);
    }

    public function register(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $errors = [];

        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'Enter your name (max 120 characters).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            $errors[] = 'Enter a valid email address.';
        }
        if (mb_strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }

        if ($errors === []) {
            $existing = Database::getConnection()->prepare(
                'SELECT 1 FROM users WHERE email = :email',
            );
            $existing->execute(['email' => $email]);
            if ($existing->fetchColumn() !== false) {
                $errors[] = 'An account with this email already exists.';
            }
        }

        if ($errors !== []) {
            $this->flash('register_errors', $errors);
            $this->flash('register_values', ['name' => $name, 'email' => $email]);
            $this->redirect('/register');
        }

        $insert = Database::getConnection()->prepare(
            'INSERT INTO users (email, password, name) VALUES (:email, :password, :name)',
        );
        $insert->execute([
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'name' => $name,
        ]);

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) Database::getConnection()->lastInsertId('users_id_seq');
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $this->redirect('/');
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies') !== false) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly'],
            );
        }

        session_destroy();
        $this->redirect('/login');
    }

    private function flash(string $key, mixed $value): void
    {
        $_SESSION['flash'][$key] = $value;
    }

    private function takeFlash(string $key): mixed
    {
        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);

        return $value;
    }

    private function redirect(string $location): never
    {
        header('Location: ' . $location, true, 302);
        exit;
    }
}
