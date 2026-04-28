<?php

class TrackerController
{
    private TimeLogModel $timeLog;
    private ScheduleModel $schedule;

    public function __construct()
    {
        $this->timeLog  = new TimeLogModel();
        $this->schedule = new ScheduleModel();
    }

    public function index(): void
    {
        Auth::require();
        $userId      = Auth::id();
        $activeTimer = $this->timeLog->getActive($userId);
        $recentLogs  = $this->timeLog->getRecent($userId, 20);
        $todayStats  = $this->timeLog->getTodayTotal($userId);
        $categories  = $this->schedule->getCategories();

        require __DIR__ . '/../views/tracker/index.php';
    }

    public function start(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId     = Auth::id();
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $activity   = trim($_POST['activity'] ?? '');

        if (empty($activity) || !$categoryId) {
            json_response(['success' => false, 'message' => 'Aktivitas dan kategori wajib diisi.']);
        }

        $id      = $this->timeLog->start($userId, $categoryId, $activity);
        $log     = $this->timeLog->getActive($userId);
        
        if (!$log) {
            json_response(['success' => false, 'message' => 'Gagal mengambil data timer'], 400);
        }
        
        // Pastikan timestamp dalam milliseconds dan valid
        $startUnix = (int)$log['started_at_unix'];
        if ($startUnix <= 0) {
            $startUnix = time();
        }
        $startMs = $startUnix * 1000;
        
        json_response([
            'success' => true,
            'message' => 'Timer dimulai.',
            'id' => (int)$id,
            'started_at' => $startMs
        ]);
    }

    public function stop(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int) ($_POST['id'] ?? 0);
        $elapsedSeconds = isset($_POST['elapsed_seconds']) ? (int) $_POST['elapsed_seconds'] : null;

        if ($id <= 0) {
            $activeTimer = $this->timeLog->getActive($userId);
            if (!$activeTimer) {
                json_response(['success' => false, 'message' => 'Tidak ada timer aktif yang bisa dihentikan.'], 400);
            }
            $id = (int) $activeTimer['id'];
        }

        $stopped = $this->timeLog->stop($id, $userId, $elapsedSeconds);
        if (!$stopped) {
            error_log(sprintf('Tracker stop gagal: id=%d user_id=%d', $id, $userId));
            json_response(['success' => false, 'message' => 'Timer tidak ditemukan atau sudah dihentikan.'], 400);
        }

        json_response(['success' => true, 'message' => 'Timer dihentikan.']);
    }

    public function delete(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int) ($_POST['id'] ?? 0);
        $this->timeLog->delete($id, $userId);
        json_response(['success' => true, 'message' => 'Log dihapus.']);
    }

    public function status(): void
    {
        Auth::require();
        $userId = Auth::id();
        $active = $this->timeLog->getActive($userId);
        json_response(['success' => true, 'active' => $active]);
    }
}

