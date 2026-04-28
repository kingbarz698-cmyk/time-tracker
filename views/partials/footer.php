        </div><!-- /.page-content -->
    </main>
</div><!-- /.app-shell -->

<!-- Toast Notification -->
<div class="toast-container" id="toastContainer"></div>

<!-- Modal Overlay -->
<div class="modal-overlay" id="modalOverlay"></div>

<!-- OneSignal Push Notification SDK -->
<script src="https://cdn.onesignal.com/sdks/OneSignalSDK.js" async=""></script>
<script>
  window.OneSignal = window.OneSignal || [];
  OneSignal.push(function() {
    OneSignal.init({
      appId: "YOUR_ONESIGNAL_APP_ID",  // Ganti dengan App ID dari dashboard OneSignal Anda
      safari_web_id: "YOUR_SAFARI_WEB_ID",  // Opsional, jika support Safari
      notifyButton: {
        enable: true,  // Tampilkan tombol subscribe jika diperlukan
      },
      welcomeNotification: {
        title: "Selamat Datang di TMS",
        message: "Anda akan menerima notifikasi reminder tugas dan jadwal.",
      },
      promptOptions: {
        slidedown: {
          enabled: true,
          actionMessage: "Ingin menerima notifikasi reminder?",
          acceptButtonText: "Ya",
          cancelButtonText: "Nanti",
        },
      },
    });
  });
</script>

<?php $baseUrl = strpos(APP_URL, 'localhost') !== false ? APP_URL : ''; ?>
<?php $cacheVer = time(); ?>
<script>window.APP_URL = "<?= $baseUrl ?>";</script>
<script src="<?= $baseUrl ?>/assets/js/app.js?v=<?= $cacheVer ?>"></script>
<script src="<?= $baseUrl ?>/assets/js/reminder.js?v=<?= $cacheVer ?>"></script>
<?php if (isset($extraJs)): foreach ($extraJs as $js): ?>
<script src="<?= $baseUrl ?>/assets/js/<?= $js ?>?v=<?= $cacheVer ?>"></script>
<?php endforeach; endif; ?>
</body>
</html>
