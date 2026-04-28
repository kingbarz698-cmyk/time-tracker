<?php

class TaskModel extends BaseModel
{
    public function getAll(int $userId, array $filters = []): array
    {
        $sql = 'SELECT t.*, c.name as category_name, c.color, c.label as category_label
                FROM tasks t
                JOIN categories c ON t.category_id = c.id
                WHERE t.user_id = ?';
        $params = [$userId];

        if (!empty($filters['status'])) {
            $sql .= ' AND t.status = ?';
            $params[] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $sql .= ' AND t.priority = ?';
            $params[] = $filters['priority'];
        }
        if (!empty($filters['category_id'])) {
            $sql .= ' AND t.category_id = ?';
            $params[] = $filters['category_id'];
        }

        $sql .= ' ORDER BY FIELD(t.priority,"high","medium","low"), t.deadline ASC, t.created_at DESC';

        return $this->fetchAll($sql, $params);
    }

    public function getPending(int $userId, int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT t.*, c.name as category_name, c.label as category_label, c.color
             FROM tasks t
             JOIN categories c ON t.category_id = c.id
             WHERE t.user_id = ? AND t.status != "done"
             ORDER BY FIELD(t.priority,"high","medium","low"), t.deadline ASC
             LIMIT ' . (int)$limit,
            [$userId]
        );
    }

    public function findById(int $id, int $userId): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM tasks WHERE id = ? AND user_id = ?',
            [$id, $userId]
        );
    }

    public function countByStatus(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT status, COUNT(*) as total FROM tasks WHERE user_id = ? GROUP BY status',
            [$userId]
        );
        $counts = ['pending' => 0, 'in_progress' => 0, 'done' => 0];
        foreach ($rows as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }
        return $counts;
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO tasks (user_id, category_id, title, description, deadline, priority, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $data['user_id'],
                $data['category_id'],
                $data['title'],
                $data['description'] ?? null,
                !empty($data['deadline']) ? $data['deadline'] : null,
                $data['priority'],
                $data['status'] ?? 'pending',
            ]
        );
        return (int) $this->lastId();
    }

    public function update(int $id, int $userId, array $data): void
    {
        $this->query(
            'UPDATE tasks SET category_id = ?, title = ?, description = ?, deadline = ?, priority = ?, status = ?, updated_at = NOW()
             WHERE id = ? AND user_id = ?',
            [
                $data['category_id'],
                $data['title'],
                $data['description'] ?? null,
                !empty($data['deadline']) ? $data['deadline'] : null,
                $data['priority'],
                $data['status'],
                $id,
                $userId,
            ]
        );
    }

    public function updateStatus(int $id, int $userId, string $status): void
    {
        $this->query(
            'UPDATE tasks SET status = ?, updated_at = NOW() WHERE id = ? AND user_id = ?',
            [$status, $id, $userId]
        );
    }

    public function delete(int $id, int $userId): void
    {
        $this->query('DELETE FROM tasks WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public function getDueTasks(int $userId): array
    {
        return $this->fetchAll(
            "SELECT t.*, c.name as category_name, c.label as category_label, c.color
             FROM tasks t
             JOIN categories c ON t.category_id = c.id
             WHERE t.user_id = ?
               AND t.status != 'done'
               AND t.deadline IS NOT NULL
               AND t.deadline <= DATE_ADD(NOW(), INTERVAL 1 DAY)
             ORDER BY t.deadline ASC",
            [$userId]
        );
    }
}
