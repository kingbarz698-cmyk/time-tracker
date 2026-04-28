<?php

class ScheduleController
{
    private ScheduleModel $schedule;

    public function __construct()
    {
        $this->schedule = new ScheduleModel();
    }

    public function index(): void
    {
        Auth::require();
        $userId     = Auth::id();
        $date       = $_GET['date'] ?? date('Y-m-d');
        $schedules  = $this->schedule->getByDate($userId, $date);
        $categories = $this->schedule->getCategories();

        require __DIR__ . '/../views/schedule/index.php';
    }

    public function store(): void
    {
        Auth::require();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $data = [
            'user_id'     => $userId,
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'title'       => trim($_POST['title'] ?? ''),
            'date'        => $_POST['date'] ?? '',
            'start_time'  => $_POST['start_time'] ?? '',
            'end_time'    => $_POST['end_time'] ?? '',
            'location'    => trim($_POST['location'] ?? ''),
            'notes'       => trim($_POST['notes'] ?? ''),
        ];

        if (empty($data['title']) || empty($data['date']) || empty($data['start_time']) || empty($data['end_time'])) {
            json_response(['success' => false, 'message' => 'Semua field wajib diisi.']);
        }

        if ($data['start_time'] >= $data['end_time']) {
            json_response(['success' => false, 'message' => 'Jam selesai harus lebih besar dari jam mulai.']);
        }

        if ($this->schedule->checkOverlap($userId, $data['date'], $data['start_time'], $data['end_time'])) {
            json_response(['success' => false, 'message' => 'Jadwal bentrok dengan jadwal lain!']);
        }

        $id = $this->schedule->create($data);
        json_response(['success' => true, 'message' => 'Jadwal berhasil ditambahkan.', 'id' => $id]);
    }

    public function update(): void
    {
        Auth::require();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int) ($_POST['id'] ?? 0);

        if (!$this->schedule->findById($id, $userId)) {
            json_response(['success' => false, 'message' => 'Jadwal tidak ditemukan.'], 404);
        }

        $data = [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'title'       => trim($_POST['title'] ?? ''),
            'date'        => $_POST['date'] ?? '',
            'start_time'  => $_POST['start_time'] ?? '',
            'end_time'    => $_POST['end_time'] ?? '',
            'location'    => trim($_POST['location'] ?? ''),
            'notes'       => trim($_POST['notes'] ?? ''),
        ];

        if ($data['start_time'] >= $data['end_time']) {
            json_response(['success' => false, 'message' => 'Jam selesai harus lebih besar dari jam mulai.']);
        }

        if ($this->schedule->checkOverlap($userId, $data['date'], $data['start_time'], $data['end_time'], $id)) {
            json_response(['success' => false, 'message' => 'Jadwal bentrok dengan jadwal lain!']);
        }

        $this->schedule->update($id, $userId, $data);
        json_response(['success' => true, 'message' => 'Jadwal berhasil diperbarui.']);
    }

    public function delete(): void
    {
        Auth::require();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int) ($_POST['id'] ?? 0);

        $this->schedule->delete($id, $userId);
        json_response(['success' => true, 'message' => 'Jadwal dihapus.']);
    }

    public function getOne(): void
    {
        Auth::require();
        $id     = (int) ($_GET['id'] ?? 0);
        $userId = Auth::id();
        $sched  = $this->schedule->findById($id, $userId);

        if (!$sched) {
            json_response(['success' => false, 'message' => 'Tidak ditemukan.'], 404);
        }

        json_response(['success' => true, 'data' => $sched]);
    }

    public function getTodayJson(): void
    {
        Auth::require();
        $userId    = Auth::id();
        $schedules = $this->schedule->getByDate($userId, date('Y-m-d'));
        json_response(['success' => true, 'schedules' => $schedules]);
    }
}
