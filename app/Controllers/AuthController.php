<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Session;
use App\Core\View;
use App\Services\AuthService;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            header('Location: ' . $this->prefix($this->authService->resolveRedirectByRole(Auth::user())));
            exit;
        }

        View::render('auth.login', [
            'errors' => Session::get('errors', []),
            'old' => Session::get('old', []),
        ]);

        Session::remove('errors');
        Session::remove('old');
    }

    public function login(): void
{
    if (!\App\Core\Csrf::verify($_POST['_csrf_token'] ?? null)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }

    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    try {
        $user = $this->authService->attemptLogin($login, $password);
        \App\Core\Auth::login($user);

        header('Location: /DentalClinic/public' . $this->authService->resolveRedirectByRole($user));
        exit;
    } catch (\Throwable $e) {
        \App\Core\Session::set('errors', [
            'login' => [$e->getMessage()]
        ]);
        \App\Core\Session::set('old', [
            'login' => $login
        ]);

        header('Location: /DentalClinic/public/login');
        exit;
    }
}

    public function showRegister(): void
    {
        if (Auth::check()) {
            header('Location: ' . $this->prefix($this->authService->resolveRedirectByRole(Auth::user())));
            exit;
        }

        View::render('auth.register', [
            'errors' => Session::get('errors', []),
            'old' => Session::get('old', []),
        ]);

        Session::remove('errors');
        Session::remove('old');
    }

    public function register(): void
    {
        if (!Csrf::verify($_POST['_csrf_token'] ?? null)) {
            http_response_code(419);
            exit('Invalid CSRF token.');
        }

        $data = [
            'first_name' => trim((string) ($_POST['first_name'] ?? '')),
            'middle_name' => trim((string) ($_POST['middle_name'] ?? '')),
            'last_name' => trim((string) ($_POST['last_name'] ?? '')),
            'sex' => trim((string) ($_POST['sex'] ?? '')),
            'birth_date' => trim((string) ($_POST['birth_date'] ?? '')),
            'civil_status' => trim((string) ($_POST['civil_status'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
            'occupation' => trim((string) ($_POST['occupation'] ?? '')),
            'contact_number' => trim((string) ($_POST['contact_number'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'username' => trim((string) ($_POST['username'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
            'password_confirmation' => (string) ($_POST['password_confirmation'] ?? ''),
            'emergency_contact_name' => trim((string) ($_POST['emergency_contact_name'] ?? '')),
            'emergency_contact_number' => trim((string) ($_POST['emergency_contact_number'] ?? '')),
        ];

        try {
            $this->authService->registerPatient($data);
            \App\Core\Session::set('success', 'Registration successful. You can now log in.');
            header('Location: ' . $this->prefix('/login'));
            exit;
        } catch (\Throwable $e) {
            \App\Core\Session::set('errors', ['register' => [$e->getMessage()]]);
            \App\Core\Session::set('old', $data);
            header('Location: ' . $this->prefix('/register'));
            exit;
        }
    }

    public function logout(): void
    {
        \App\Core\Auth::logout();
        header('Location: ' . $this->prefix('/login'));
        exit;
    }

    private function prefix(string $path): string
    {
        return '/DentalClinic/public' . $path;
    }
}