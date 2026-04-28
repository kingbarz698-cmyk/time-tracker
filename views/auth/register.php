<?php
$baseUrl = strpos(APP_URL, 'localhost') !== false ? APP_URL : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — TimeSync</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/app.css">
</head>
<body>

<div class="auth-page" style="padding:32px 24px;align-items:flex-start">
    <div class="auth-box" style="max-width:480px;margin:0 auto">
        <div class="auth-brand">
            <div class="auth-brand-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <h1>TimeSync</h1>
            <p>Mulai kelola waktu Anda hari ini</p>
        </div>

        <?php $err = flash('error'); ?>
        <?php if ($err): ?>
            <div class="alert alert-error" style="margin-bottom:16px">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <?= sanitize($err) ?>
            </div>
        <?php endif; ?>

        <div class="auth-card">
            <h2>Buat akun baru</h2>
            <p class="subtitle">Isi data diri kamu untuk memulai</p>

            <form method="POST" action="?page=register">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <div class="form-group">
                    <label>Nama Lengkap <span style="color:var(--red)">*</span></label>
                    <input type="text" name="full_name" placeholder="Nama lengkap kamu" value="<?= sanitize($_POST['full_name'] ?? '') ?>" required>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Email <span style="color:var(--red)">*</span></label>
                        <input type="email" name="email" placeholder="email@contoh.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>No HP</label>
                        <input type="tel" name="phone" placeholder="08xx-xxxx-xxxx" value="<?= sanitize($_POST['phone'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Password <span style="color:var(--red)">*</span></label>
                        <input type="password" name="password" placeholder="Min. 8 karakter" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" id="confirmPass" placeholder="Ulangi password">
                    </div>
                </div>

                <div style="height:1px;background:var(--border);margin:16px 0"></div>
                <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:14px;font-weight:500">Informasi Kuliah</p>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Universitas</label>
                        <input type="text" name="university" placeholder="Nama universitas" value="<?= sanitize($_POST['university'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Jurusan / Prodi</label>
                        <input type="text" name="major" placeholder="Teknik Informatika" value="<?= sanitize($_POST['major'] ?? '') ?>">
                    </div>
                </div>

                <div style="height:1px;background:var(--border);margin:16px 0"></div>
                <p style="font-size:0.75rem;color:var(--text-muted);margin-bottom:14px;font-weight:500">Informasi Pekerjaan</p>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label>Perusahaan</label>
                        <input type="text" name="company" placeholder="Nama perusahaan" value="<?= sanitize($_POST['company'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Jabatan</label>
                        <input type="text" name="job_title" placeholder="Junior Developer" value="<?= sanitize($_POST['job_title'] ?? '') ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" id="submitBtn" style="width:100%;justify-content:center;margin-top:8px;padding:10px">
                    Buat Akun
                </button>
            </form>
        </div>

        <p class="auth-footer">Sudah punya akun? <a href="?page=login">Masuk di sini</a></p>
    </div>
</div>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
    const pass    = this.querySelector('[name="password"]').value;
    const confirm = document.getElementById('confirmPass').value;
    if (confirm && pass !== confirm) {
        e.preventDefault();
        alert('Password dan konfirmasi password tidak cocok.');
    }
});
</script>
</body>
</html>
