<?php
$baseUrl = strpos(APP_URL, 'localhost') !== false ? APP_URL : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — TimeSync</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/app.css">
</head>
<body>

<div class="auth-page">
    <div class="auth-box">
        <div class="auth-brand">
            <div class="auth-brand-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <h1>TimeSync</h1>
            <p>Atur waktu kuliah & kerja dengan cerdas</p>
        </div>

        <?php $err = flash('error'); $suc = flash('success'); ?>
        <?php if ($err): ?>
            <div class="alert alert-error" style="margin-bottom:16px">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <?= sanitize($err) ?>
            </div>
        <?php endif; ?>

        <div class="auth-card">
            <h2>Selamat datang kembali</h2>
            <p class="subtitle">Masuk untuk melanjutkan produktivitas Anda</p>

            <form method="POST" action="?page=login">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <div class="form-group">
                    <label for="identifier">Email atau No HP</label>
                    <input
                        type="text"
                        id="identifier"
                        name="identifier"
                        placeholder="email@contoh.com atau 0812..."
                        value="<?= sanitize($_POST['identifier'] ?? '') ?>"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div style="position:relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" id="togglePass" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);color:var(--text-muted);padding:2px">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:4px;padding:10px">
                    Masuk
                </button>
            </form>
        </div>

        <p class="auth-footer">Belum punya akun? <a href="?page=register">Daftar sekarang</a></p>

        <p style="text-align:center;margin-top:20px;font-size:0.72rem;color:var(--text-muted)">
            Demo: <strong style="color:var(--text-secondary)">reza@demo.com</strong> / <strong style="color:var(--text-secondary)">password</strong>
        </p>
    </div>
</div>

<script>
document.getElementById('togglePass')?.addEventListener('click', function() {
    const inp = document.getElementById('password');
    inp.type = inp.type === 'password' ? 'text' : 'password';
});
</script>
</body>
</html>
