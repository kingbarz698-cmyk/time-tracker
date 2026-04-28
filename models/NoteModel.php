<?php

class NoteModel extends BaseModel
{
    public function getAll(int $userId, string $search = ''): array
    {
        $sql    = 'SELECT n.*, t.title as task_title
                   FROM notes n
                   LEFT JOIN tasks t ON n.task_id = t.id
                   WHERE n.user_id = ?';
        $params = [$userId];

        if ($search !== '') {
            $sql    .= ' AND (n.title LIKE ? OR n.content LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= ' ORDER BY n.is_pinned DESC, n.updated_at DESC';
        return $this->fetchAll($sql, $params);
    }

    public function findById(int $id, int $userId): ?array
    {
        return $this->fetchOne(
            'SELECT n.*, t.title as task_title
             FROM notes n
             LEFT JOIN tasks t ON n.task_id = t.id
             WHERE n.id = ? AND n.user_id = ?',
            [$id, $userId]
        );
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO notes (user_id, task_id, title, content, color, is_pinned)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $data['user_id'],
                !empty($data['task_id']) ? (int)$data['task_id'] : null,
                $data['title'],
                $data['content'] ?? null,
                $data['color'] ?? '#6c8cff',
                isset($data['is_pinned']) ? 1 : 0,
            ]
        );
        return (int) $this->lastId();
    }

    public function update(int $id, int $userId, array $data): void
    {
        $this->query(
            'UPDATE notes SET task_id = ?, title = ?, content = ?, color = ?, is_pinned = ?, updated_at = NOW()
             WHERE id = ? AND user_id = ?',
            [
                !empty($data['task_id']) ? (int)$data['task_id'] : null,
                $data['title'],
                $data['content'] ?? null,
                $data['color'] ?? '#6c8cff',
                isset($data['is_pinned']) ? 1 : 0,
                $id,
                $userId,
            ]
        );
    }

    public function togglePin(int $id, int $userId): void
    {
        $this->query(
            'UPDATE notes SET is_pinned = NOT is_pinned WHERE id = ? AND user_id = ?',
            [$id, $userId]
        );
    }

    public function delete(int $id, int $userId): void
    {
        $this->query('DELETE FROM notes WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public function count(int $userId): int
    {
        $row = $this->fetchOne('SELECT COUNT(*) as c FROM notes WHERE user_id = ?', [$userId]);
        return (int)($row['c'] ?? 0);
    }
}
