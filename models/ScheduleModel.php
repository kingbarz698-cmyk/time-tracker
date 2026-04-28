<?php

class ScheduleModel extends BaseModel
{
    public function getByDate(int $userId, string $date): array
    {
        return $this->fetchAll(
            'SELECT s.*, c.name as category_name, c.color, c.label as category_label
             FROM schedules s
             JOIN categories c ON s.category_id = c.id
             WHERE s.user_id = ? AND s.date = ?
             ORDER BY s.start_time ASC',
            [$userId, $date]
        );
    }

    public function getByMonth(int $userId, int $year, int $month): array
    {
        return $this->fetchAll(
            'SELECT s.*, c.name as category_name, c.color, c.label as category_label
             FROM schedules s
             JOIN categories c ON s.category_id = c.id
             WHERE s.user_id = ? AND YEAR(s.date) = ? AND MONTH(s.date) = ?
             ORDER BY s.date ASC, s.start_time ASC',
            [$userId, $year, $month]
        );
    }

    public function getUpcoming(int $userId, int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT s.*, c.name as category_name, c.color, c.label as category_label
             FROM schedules s
             JOIN categories c ON s.category_id = c.id
             WHERE s.user_id = ? AND (s.date > CURDATE() OR (s.date = CURDATE() AND s.end_time > CURTIME()))
             ORDER BY s.date ASC, s.start_time ASC
             LIMIT ' . (int)$limit,
            [$userId]
        );
    }

    public function findById(int $id, int $userId): ?array
    {
        return $this->fetchOne(
            'SELECT s.*, c.name as category_name FROM schedules s JOIN categories c ON s.category_id = c.id
             WHERE s.id = ? AND s.user_id = ?',
            [$id, $userId]
        );
    }

    public function checkOverlap(int $userId, string $date, string $startTime, string $endTime, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM schedules
                WHERE user_id = ? AND date = ?
                AND start_time < ? AND end_time > ?';
        $params = [$userId, $date, $endTime, $startTime];

        if ($excludeId) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $stmt = $this->query($sql, $params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $this->query(
            'INSERT INTO schedules (user_id, category_id, title, date, start_time, end_time, location, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['user_id'],
                $data['category_id'],
                $data['title'],
                $data['date'],
                $data['start_time'],
                $data['end_time'],
                $data['location'] ?? null,
                $data['notes'] ?? null,
            ]
        );
        return (int) $this->lastId();
    }

    public function update(int $id, int $userId, array $data): void
    {
        $this->query(
            'UPDATE schedules SET category_id = ?, title = ?, date = ?, start_time = ?, end_time = ?, location = ?, notes = ?, updated_at = NOW()
             WHERE id = ? AND user_id = ?',
            [
                $data['category_id'],
                $data['title'],
                $data['date'],
                $data['start_time'],
                $data['end_time'],
                $data['location'] ?? null,
                $data['notes'] ?? null,
                $id,
                $userId,
            ]
        );
    }

    public function delete(int $id, int $userId): void
    {
        $this->query('DELETE FROM schedules WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public function getCategories(): array
    {
        return $this->fetchAll('SELECT * FROM categories ORDER BY id ASC');
    }
}
