<?php

class ProfileController
{
    private UserModel $user;

    public function __construct()
    {
        $this->user = new UserModel();
    }

    public function index(): void
    {
        Auth::require();
        $profile = $this->user->findById(Auth::id());
        require __DIR__ . '/../views/profile/index.php';
    }

    public function update(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            flash('error', 'Request tidak valid.');
            redirect('?page=profile');
        }

        $userId = Auth::id();
        $data = [
            'full_name'  => trim($_POST['full_name'] ?? ''),
            'phone'      => trim($_POST['phone'] ?? ''),
            'university' => trim($_POST['university'] ?? ''),
            'major'      => trim($_POST['major'] ?? ''),
            'company'    => trim($_POST['company'] ?? ''),
            'job_title'  => trim($_POST['job_title'] ?? ''),
        ];

        if (empty($data['full_name'])) {
            flash('error', 'Nama lengkap wajib diisi.');
            redirect('?page=profile');
        }

        $this->user->updateProfile($userId, $data);
        $_SESSION['user_name'] = $data['full_name'];

        flash('success', 'Profil berhasil diperbarui.');
        redirect('?page=profile');
    }

    public function changePassword(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            flash('error', 'Request tidak valid.');
            redirect('?page=profile');
        }

        $userId      = Auth::id();
        $current     = $_POST['current_password'] ?? '';
        $newPass     = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        $profile = $this->user->findById($userId);

        if (!$this->user->verifyPassword($current, $profile['password'])) {
            flash('error', 'Password lama tidak sesuai.');
            redirect('?page=profile');
        }

        if (strlen($newPass) < 8) {
            flash('error', 'Password baru minimal 8 karakter.');
            redirect('?page=profile');
        }

        if ($newPass !== $confirmPass) {
            flash('error', 'Konfirmasi password tidak cocok.');
            redirect('?page=profile');
        }

        $this->user->updatePassword($userId, $newPass);
        flash('success', 'Password berhasil diperbarui.');
        redirect('?page=profile');
    }
}
