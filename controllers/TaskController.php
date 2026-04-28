<?php

class TaskController
{
    private TaskModel $task;
    private ScheduleModel $schedule;

    public function __construct()
    {
        $this->task     = new TaskModel();
        $this->schedule = new ScheduleModel();
    }

    public function index(): void
    {
        Auth::require();
        $userId = Auth::id();

        $filters = [
            'status'      => $_GET['status'] ?? '',
            'priority'    => $_GET['priority'] ?? '',
            'category_id' => (int) ($_GET['category_id'] ?? 0),
        ];

        $tasks      = $this->task->getAll($userId, array_filter($filters));
        $taskCounts = $this->task->countByStatus($userId);
        $categories = $this->schedule->getCategories();

        require __DIR__ . '/../views/tasks/index.php';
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
            'category_id' => (int) ($_POST['category_id'] ?? 1),
            'title'       => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'deadline'    => $_POST['deadline'] ?? '',
            'priority'    => $_POST['priority'] ?? 'medium',
            'status'      => $_POST['status'] ?? 'pending',
        ];

        if (empty($data['title'])) {
            json_response(['success' => false, 'message' => 'Judul task wajib diisi.']);
        }

        $id = $this->task->create($data);
        json_response(['success' => true, 'message' => 'Task berhasil ditambahkan.', 'id' => $id]);
    }

    public function update(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int) ($_POST['id'] ?? 0);

        $data = [
            'category_id' => (int) ($_POST['category_id'] ?? 1),
            'title'       => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'deadline'    => $_POST['deadline'] ?? '',
            'priority'    => $_POST['priority'] ?? 'medium',
            'status'      => $_POST['status'] ?? 'pending',
        ];

        $this->task->update($id, $userId, $data);
        json_response(['success' => true, 'message' => 'Task diperbarui.']);
    }

    public function updateStatus(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if (!in_array($status, ['pending', 'in_progress', 'done'])) {
            json_response(['success' => false, 'message' => 'Status tidak valid.']);
        }

        $this->task->updateStatus($id, $userId, $status);
        json_response(['success' => true, 'message' => 'Status diperbarui.']);
    }

    public function delete(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int) ($_POST['id'] ?? 0);
        $this->task->delete($id, $userId);
        json_response(['success' => true, 'message' => 'Task dihapus.']);
    }

    public function getOne(): void
    {
        Auth::require();
        $id     = (int) ($_GET['id'] ?? 0);
        $userId = Auth::id();
        $task   = $this->task->findById($id, $userId);

        if (!$task) json_response(['success' => false, 'message' => 'Tidak ditemukan.'], 404);
        json_response(['success' => true, 'data' => $task]);
    }

    public function getDeadlineJson(): void
    {
        Auth::require();
        $userId = Auth::id();
        // Ambil task yang belum done dan deadline-nya hari ini atau sudah lewat
        $tasks = $this->task->getDueTasks($userId);
        json_response(['success' => true, 'tasks' => $tasks]);
    }
}
