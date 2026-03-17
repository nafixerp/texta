<?php
/**
 * Authentication Controller
 * Handles login, logout, and session management
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class AuthController
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            Helper::redirect('/dashboard');
        }

        View::render('auth.login', [
            'pageTitle' => 'Login',
        ], 'auth');
    }

    public function login(): void
    {
        if (!Helper::verifyCsrf()) {
            Helper::redirect('/login', 'Invalid request. Please try again.', 'error');
        }

        $email = Helper::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            Helper::redirect('/login', 'Email and password are required.', 'error');
        }

        if (Auth::attempt($email, $password)) {
            Helper::redirect('/dashboard', 'Welcome back!');
        }

        Helper::redirect('/login', 'Invalid email or password.', 'error');
    }

    public function logout(): void
    {
        Auth::logout();
        Helper::redirect('/login', 'You have been logged out.');
    }
}
