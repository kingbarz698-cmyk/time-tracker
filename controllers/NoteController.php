<?php

class NoteController
{
    private NoteModel $note;
    private TaskModel $task;

    public function __construct()
    {
        $this->note = new NoteModel();
        $this->task = new TaskModel();
    }

    public function index(): void
    {
        Auth::require();
        $userId = Auth::id();
        $search = trim($_GET['q'] ?? '');
        $notes  = $this->note->getAll($userId, $search);
        $tasks  = $this->task->getAll($userId);

        require __DIR__ . '/../views/notes/index.php';
    }

    public function store(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $data = [
            'user_id'   => $userId,
            'task_id'   => $_POST['task_id'] ?? '',
            'title'     => trim($_POST['title'] ?? ''),
            'content'   => trim($_POST['content'] ?? ''),
            'color'     => $_POST['color'] ?? '#6c8cff',
            'is_pinned' => $_POST['is_pinned'] ?? null,
        ];

        if (empty($data['title'])) {
            json_response(['success' => false, 'message' => 'Judul catatan wajib diisi.']);
        }

        $id = $this->note->create($data);
        json_response(['success' => true, 'message' => 'Catatan berhasil disimpan.', 'id' => $id]);
    }

    public function update(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);

        if (!$this->note->findById($id, $userId)) {
            json_response(['success' => false, 'message' => 'Catatan tidak ditemukan.'], 404);
        }

        $data = [
            'task_id'   => $_POST['task_id'] ?? '',
            'title'     => trim($_POST['title'] ?? ''),
            'content'   => trim($_POST['content'] ?? ''),
            'color'     => $_POST['color'] ?? '#6c8cff',
            'is_pinned' => $_POST['is_pinned'] ?? null,
        ];

        if (empty($data['title'])) {
            json_response(['success' => false, 'message' => 'Judul catatan wajib diisi.']);
        }

        $this->note->update($id, $userId, $data);
        json_response(['success' => true, 'message' => 'Catatan diperbarui.']);
    }

    public function pin(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $this->note->togglePin($id, $userId);
        json_response(['success' => true, 'message' => 'Pin diperbarui.']);
    }

    public function delete(): void
    {
        Auth::require();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
            json_response(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $userId = Auth::id();
        $id     = (int)($_POST['id'] ?? 0);
        $this->note->delete($id, $userId);
        json_response(['success' => true, 'message' => 'Catatan dihapus.']);
    }

    public function getOne(): void
    {
        Auth::require();
        $id     = (int)($_GET['id'] ?? 0);
        $userId = Auth::id();
        $note   = $this->note->findById($id, $userId);

        if (!$note) {
            json_response(['success' => false, 'message' => 'Tidak ditemukan.'], 404);
        }

        json_response(['success' => true, 'data' => $note]);
    }
}
