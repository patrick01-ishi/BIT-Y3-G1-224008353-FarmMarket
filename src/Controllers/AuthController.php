<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\User;
use App\Models\Farmer;
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, Response, View};
final class AuthController {
    public function registerForm(): void {
        View::render('auth/register', ['title' => 'Register', 'errors' => Flash::get('errors') ?? [], 'old' => fn(string $k, string $d = '') => Flash::old($k, $d)]);
        Flash::clearOld();
    }
    public function register(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/register.php');
        Csrf::require();
        [$d, $errors] = Validator::register($_POST);
        if (!$errors) {
            foreach (User::exists($d['username'], $d['email']) as $row) {
                if (strcasecmp($row['username'], $d['username']) === 0) $errors['username'] = 'Username already taken.';
                if (strcasecmp($row['email'], $d['email']) === 0) $errors['email'] = 'Email already registered.';
            }
        }
        if ($errors) {
            Flash::set('errors', array_values($errors));
            $_SESSION['_old'] = ['username' => $d['username'], 'email' => $d['email'], 'role' => $d['role']];
            Response::redirect('/register.php');
        }
        User::create($d['username'], $d['email'], $d['password'], $d['role']);
        Flash::set('success', 'Account created. Please log in.');
        Response::redirect('/login.php');
    }
    public function loginForm(): void {
        View::render('auth/login', ['title' => 'Login', 'errors' => Flash::get('errors') ?? [], 'success' => Flash::get('success')]);
    }
    public function login(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/login.php');
        Csrf::require();
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $u = $username !== '' ? User::findByUsername($username) : null;
        if (!$u || !password_verify($password, $u['password_hash'])) {
            Flash::set('errors', ['Invalid username or password.']);   // generic: never reveal which part failed
            Response::redirect('/login.php');
        }
        Auth::login($u);
        if ($u['role'] === 'farmer' && !Farmer::findByUser((int)$u['user_id'])) {
            Flash::set('success', 'Welcome! Complete your farmer profile to start listing produce.');
            Response::redirect('/farmer-form.php');
        }
        Flash::set('success', 'Welcome back, ' . $u['username'] . '.');
        Response::redirect('/');
    }
    public function logout(): void {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::redirect('/');
        Csrf::require();
        Auth::logout();
        session_start();
        Flash::set('success', 'Logged out.');
        Response::redirect('/login.php');
    }
}
