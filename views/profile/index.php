<?php
$pageTitle = 'Profil Saya';
require __DIR__ . '/../partials/header.php';
?>

<meta name="csrf-token" content="<?= csrf_token() ?>">

<div class="page-header">
    <div class="page-header-left">
        <h2>Profil</h2>
        <p>Kelola informasi akun dan keamanan</p>
    </div>
</div>

<div class="profile-grid" style="display:grid;grid-template-columns:1fr 2fr;gap:20px;align-items:start">

    <!-- Avatar Card -->
    <div class="card" style="text-align:center">
        <div class="card-body" style="padding:32px 20px">
            <div style="width:80px;height:80px;border-radius:var(--radius-lg);background:var(--accent-dim);border:2px solid rgba(108,140,255,0.25);color:var(--accent);font-family:var(--font-display);font-size:1.6rem;font-weight:800;display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                <?= strtoupper(substr($profile['full_name'], 0, 2)) ?>
            </div>
            <h3 style="font-family:var(--font-display);font-size:1.05rem;font-weight:700;letter-spacing:-0.02em"><?= sanitize($profile['full_name']) ?></h3>
            <p style="font-size:0.8rem;color:var(--text-muted);margin-top:4px"><?= sanitize($profile['email']) ?></p>

            <?php if ($profile['job_title'] || $profile['company']): ?>
                <div style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border-subtle)">
                    <?php if ($profile['job_title']): ?>
                        <p style="font-size:0.82rem;color:var(--text-secondary)"><?= sanitize($profile['job_title']) ?></p>
                    <?php endif; ?>
                    <?php if ($profile['company']): ?>
                        <p style="font-size:0.78rem;color:var(--text-muted)"><?= sanitize($profile['company']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($profile['university']): ?>
                <div style="margin-top:10px;padding-top:10px;border-top:1px solid var(--border-subtle)">
                    <p style="font-size:0.82rem;color:var(--text-secondary)"><?= sanitize($profile['major'] ?? '') ?></p>
                    <p style="font-size:0.78rem;color:var(--text-muted)"><?= sanitize($profile['university']) ?></p>
                </div>
            <?php endif; ?>

            <p style="font-size:0.72rem;color:var(--text-muted);margin-top:14px">
                Bergabung <?= format_date($profile['created_at'], 'd M Y') ?>
            </p>
        </div>
    </div>

    <!-- Form Cards -->
    <div style="display:flex;flex-direction:column;gap:16px">

        <!-- Edit Profile -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Informasi Profil</span>
            </div>
            <div class="card-body">
                <form method="POST" action="?page=profile&action=update">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="full_name" value="<?= sanitize($profile['full_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="tel" name="phone" value="<?= sanitize($profile['phone'] ?? '') ?>" placeholder="08xx-xxxx-xxxx">
                        </div>
                    </div>

                    <div style="margin:4px 0 14px">
                        <p style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:12px">Informasi Kuliah</p>
                        <div class="form-row form-row-2">
                            <div class="form-group">
                                <label>Universitas</label>
                                <input type="text" name="university" value="<?= sanitize($profile['university'] ?? '') ?>" placeholder="Nama universitas">
                            </div>
                            <div class="form-group">
                                <label>Jurusan / Prodi</label>
                                <input type="text" name="major" value="<?= sanitize($profile['major'] ?? '') ?>" placeholder="Teknik Informatika">
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom:14px">
                        <p style="font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-muted);margin-bottom:12px">Informasi Pekerjaan</p>
                        <div class="form-row form-row-2">
                            <div class="form-group">
                                <label>Perusahaan</label>
                                <input type="text" name="company" value="<?= sanitize($profile['company'] ?? '') ?>" placeholder="PT. Contoh">
                            </div>
                            <div class="form-group">
                                <label>Jabatan</label>
                                <input type="text" name="job_title" value="<?= sanitize($profile['job_title'] ?? '') ?>" placeholder="Junior Developer">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Ganti Password</span>
            </div>
            <div class="card-body">
                <form method="POST" action="?page=profile&action=password">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                    <div class="form-group">
                        <label>Password Saat Ini</label>
                        <input type="password" name="current_password" placeholder="Password lama" required>
                    </div>

                    <div class="form-row form-row-2">
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="new_password" id="newPass" placeholder="Min. 8 karakter" required>
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" id="confirmNewPass" name="confirm_password" placeholder="Ulangi password baru" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" onclick="return validatePasswordChange()">Ganti Password</button>
                </form>
            </div>
        </div>

        <!-- Account Info -->
        <div class="card">
            <div class="card-header">
                <span class="card-title">Informasi Akun</span>
            </div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                    <div style="background:var(--bg-elevated);border-radius:var(--radius-sm);padding:12px">
                        <div style="font-size:0.72rem;color:var(--text-muted);margin-bottom:4px">Email</div>
                        <div style="font-size:0.85rem;color:var(--text-primary)"><?= sanitize($profile['email']) ?></div>
                    </div>
                    <div style="background:var(--bg-elevated);border-radius:var(--radius-sm);padding:12px">
                        <div style="font-size:0.72rem;color:var(--text-muted);margin-bottom:4px">Bergabung</div>
                        <div style="font-size:0.85rem;color:var(--text-primary)"><?= format_date($profile['created_at']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function validatePasswordChange() {
    const np = document.getElementById('newPass').value;
    const cp = document.getElementById('confirmNewPass').value;
    if (np !== cp) {
        TMS.toast('Password baru dan konfirmasi tidak cocok.', 'error');
        return false;
    }
    return true;
}
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
