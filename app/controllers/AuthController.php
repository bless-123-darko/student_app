<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Helpers\Helper;

class AuthController extends Controller
{
    private User   $userModel;
    private Wallet $walletModel;

    public function __construct()
    {
        $this->userModel   = new User();
        $this->walletModel = new Wallet();
    }

    public function showLogin(): void
    {
        if ($this->isLoggedIn()) $this->redirect(Helper::baseUrl('dashboard'));
        $this->view('auth.login', ['title' => 'Login', 'csrf' => Helper::generateCsrfToken()]);
    }

    public function login(): void
    {
        $email    = trim($this->post('email', ''));
        $password = $this->post('password', '');
        $ip       = $_SERVER['REMOTE_ADDR'];

        $config   = require BASE_PATH . '/config/app.php';
        $maxAttempts = $config['rate_limit']['login_attempts'];

        if ($this->userModel->checkRateLimit($ip, $email) >= $maxAttempts) {
            $this->setFlash('error', 'Too many login attempts. Please wait 5 minutes.');
            $this->redirect(Helper::baseUrl('login'));
        }

        $errors = $this->validate(['email' => $email, 'password' => $password], [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($errors) {
            $this->setFlash('error', implode(' ', $errors));
            $this->redirect(Helper::baseUrl('login'));
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $this->userModel->recordLoginAttempt($ip, $email);
            $this->setFlash('error', 'Invalid email or password.');
            $this->redirect(Helper::baseUrl('login'));
        }

        if (!$user['is_active']) {
            $this->setFlash('error', 'Your account has been suspended.');
            $this->redirect(Helper::baseUrl('login'));
        }

        $this->userModel->clearLoginAttempts($ip, $email);

        if (session_status() === PHP_SESSION_NONE) session_start();
        session_regenerate_id(true);
        Helper::rotateCsrfToken(); // Rotate after login to prevent fixation

        $_SESSION['user'] = [
            'id'                  => $user['id'],
            'name'                => $user['name'],
            'email'               => $user['email'],
            'role'                => $user['role'],
            'verification_status' => $user['verification_status'],
            'avatar'              => $user['avatar'],
        ];

        $intended = $_SESSION['intended'] ?? null;
        unset($_SESSION['intended']);

        $this->redirect($intended ?? $this->dashboardUrl($user['role']));
    }

    public function showRegister(): void
    {
        if ($this->isLoggedIn()) $this->redirect(Helper::baseUrl('dashboard'));

        $universities = \App\Helpers\Database::getInstance()->query("SELECT id, name FROM universities WHERE is_active = 1 ORDER BY name")->fetchAll();
        $this->view('auth.register', [
            'title'        => 'Register',
            'csrf'         => Helper::generateCsrfToken(),
            'universities' => $universities,
        ]);
    }

    public function register(): void
    {
        $data = [
            'name'           => trim($this->post('name', '')),
            'email'          => trim($this->post('email', '')),
            'password'       => $this->post('password', ''),
            'password_conf'  => $this->post('password_confirmation', ''),
            'role'           => $this->post('role', 'buyer'),
            'university_id'  => $this->post('university_id') ?: null,
            'phone'          => trim($this->post('phone', '')),
        ];

        $errors = $this->validate($data, [
            'name'     => 'required|min:2|max:150',
            'email'    => 'required|email',
            'password' => 'required|min:8',
            'role'     => 'required',
        ]);

        if ($data['password'] !== $data['password_conf']) {
            $errors['password'] = 'Passwords do not match.';
        }

        if (!in_array($data['role'], ['seller', 'buyer'])) {
            $data['role'] = 'buyer';
        }

        if ($this->userModel->findByEmail($data['email'])) {
            $errors['email'] = 'Email already registered.';
        }

        if ($errors) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect(Helper::baseUrl('register'));
        }

        $insertData = [
            'name'                => $data['name'],
            'email'               => $data['email'],
            'password'            => $data['password'],
            'role'                => $data['role'],
            'phone'               => $data['phone'],
            'university_id'       => $data['university_id'],
            'verification_status' => $data['role'] === 'seller' ? 'pending' : 'approved',
        ];

        // Handle student ID upload for sellers
        if ($data['role'] === 'seller' && isset($_FILES['student_id_document'])) {
            $file = Helper::uploadFile($_FILES['student_id_document'], 'doc');
            if ($file) {
                $insertData['student_id_document'] = $file;
            }
        }

        $userId = $this->userModel->createUser($insertData);
        $this->walletModel->ensureExists($userId);

        $message = $data['role'] === 'seller'
            ? 'Registration successful! Please wait for admin verification before you can sell.'
            : 'Registration successful! Please log in.';

        $this->setFlash('success', $message);
        $this->redirect(Helper::baseUrl('login'));
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        session_start();
        Helper::rotateCsrfToken();
        $this->redirect(Helper::baseUrl('login'));
    }

    private function dashboardUrl(string $role): string
    {
        return match ($role) {
            'admin'  => Helper::baseUrl('admin/dashboard'),
            'seller' => Helper::baseUrl('seller/dashboard'),
            default  => Helper::baseUrl('buyer/dashboard'),
        };
    }
}
