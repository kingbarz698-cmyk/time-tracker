<?php

class AuthController
{
    private UserModel $user;

    public function __construct()
    {
        $this->user = new UserModel();
    }

    public function showLogin(): void
    {
        Auth::guest();
        require __DIR__ . '/../views/auth/login.php';
    }

    public function showRegister(): void
    {
        Auth::guest();
        require __DIR__ . '/../views/auth/register.php';
    }

    public function login(): void
    {
        Auth::guest();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?page=login');
        }

        if (!csrf_verify()) {
            flash('error', 'Token tidak valid. Silakan coba lagi.');
            redirect('?page=login');
        }

        $identifier = trim($_POST['identifier'] ?? '');
        $password   = $_POST['password'] ?? '';

        if (empty($identifier) || empty($password)) {
            flash('error', 'Email/No HP dan password wajib diisi.');
            redirect('?page=login');
        }

        $account = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? $this->user->findByEmail($identifier)
            : $this->user->findByPhone($identifier);

        if (!$account || !$this->user->verifyPassword($password, $account['password'])) {
            flash('error', 'Email/No HP atau password salah.');
            redirect('?page=login');
        }

        Auth::login($account);
        flash('success', 'Selamat datang kembali, ' . $account['full_name'] . '!');
        redirect('?page=dashboard');
    }

    public function register(): void
    {
        Auth::guest();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('?page=register');
        }

        if (!csrf_verify()) {
            flash('error', 'Token tidak valid.');
            redirect('?page=register');
        }

        $data = [
            'full_name'  => trim($_POST['full_name'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'phone'      => trim($_POST['phone'] ?? ''),
            'password'   => $_POST['password'] ?? '',
            'university' => trim($_POST['university'] ?? ''),
            'major'      => trim($_POST['major'] ?? ''),
            'company'    => trim($_POST['company'] ?? ''),
            'job_title'  => trim($_POST['job_title'] ?? ''),
        ];

        if (empty($data['full_name']) || empty($data['email']) || empty($data['password'])) {
            flash('error', 'Nama, email, dan password wajib diisi.');
            redirect('?page=register');
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Format email tidak valid.');
            redirect('?page=register');
        }

        if (strlen($data['password']) < 8) {
            flash('error', 'Password minimal 8 karakter.');
            redirect('?page=register');
        }

        if ($this->user->findByEmail($data['email'])) {
            flash('error', 'Email sudah terdaftar.');
            redirect('?page=register');
        }

        $userId = $this->user->create($data);
        $account = $this->user->findById($userId);
        Auth::login($account);

        flash('success', 'Akun berhasil dibuat. Selamat datang!');
        redirect('?page=dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('?page=login');
    }
}
