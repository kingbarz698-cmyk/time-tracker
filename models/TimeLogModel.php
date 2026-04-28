<?php

class TimeLogModel extends BaseModel
{
    public function getActive(int $userId): ?array
    {
        return $this->fetchOne(
            'SELECT tl.*, c.name as category_name, c.color, c.label as category_label,
                    UNIX_TIMESTAMP(tl.started_at) as started_at_unix
             FROM time_logs tl
             JOIN categories c ON tl.category_id = c.id
             WHERE tl.user_id = ? AND tl.ended_at IS NULL
             ORDER BY tl.started_at DESC LIMIT 1',
            [$userId]
        );
    }

    public function getRecent(int $userId, int $limit = 10): array
    {
        return $this->fetchAll(
            'SELECT tl.*, c.name as category_name, c.color, c.label as category_label
             FROM time_logs tl
             JOIN categories c ON tl.category_id = c.id
             WHERE tl.user_id = ? AND tl.ended_at IS NOT NULL
             ORDER BY tl.id DESC LIMIT ' . (int)$limit,
            [$userId]
        );
    }

    public function getTodayTotal(int $userId): array
    {
        return $this->fetchAll(
            'SELECT c.name as category_name, c.label, c.color, SUM(tl.duration) as total_seconds
             FROM time_logs tl
             JOIN categories c ON tl.category_id = c.id
             WHERE tl.user_id = ? AND DATE(tl.started_at) = CURDATE() AND tl.ended_at IS NOT NULL
             GROUP BY tl.category_id',
            [$userId]
        );
    }

    public function getWeeklyStats(int $userId): array
    {
        return $this->fetchAll(
            'SELECT DATE(started_at) as log_date, c.name as category_name, c.label, c.color,
                    SUM(duration) as total_seconds
             FROM time_logs
             JOIN categories c ON category_id = c.id
             WHERE user_id = ?
               AND started_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
               AND ended_at IS NOT NULL
             GROUP BY DATE(started_at), category_id
             ORDER BY log_date ASC',
            [$userId]
        );
    }

    public function getMonthlyStats(int $userId, int $year, int $month): array
    {
        return $this->fetchAll(
            'SELECT c.name as category_name, c.label, c.color,
                    SUM(duration) as total_seconds,
                    COUNT(*) as session_count
             FROM time_logs
             JOIN categories c ON category_id = c.id
             WHERE user_id = ? AND YEAR(started_at) = ? AND MONTH(started_at) = ?
               AND ended_at IS NOT NULL
             GROUP BY category_id',
            [$userId, $year, $month]
        );
    }

    public function start(int $userId, int $categoryId, string $activity, ?string $notes = null): int
    {
        // Stop any active session first
        $this->stopActive($userId);

        $this->query(
            'INSERT INTO time_logs (user_id, category_id, activity, started_at, notes)
             VALUES (?, ?, ?, NOW(), ?)',
            [$userId, $categoryId, $activity, $notes]
        );
        return (int) $this->lastId();
    }

    public function stop(int $id, int $userId, ?int $elapsedSeconds = null): bool
    {
        // Jika client mengirim elapsed time, gunakan itu untuk akurasi
        // Otherwise, hitung dari server (dengan TIMESTAMPDIFF)
        if ($elapsedSeconds !== null && $elapsedSeconds >= 0) {
            // Client-side elapsed time adalah yang paling akurat
            $stmt = $this->query(
                'UPDATE time_logs
                 SET ended_at = NOW(),
                     duration = ?
                 WHERE id = ? AND user_id = ? AND ended_at IS NULL',
                [$elapsedSeconds, $id, $userId]
            );
        } else {
            // Fallback ke server-side calculation jika client tidak mengirim
            $stmt = $this->query(
                'UPDATE time_logs
                 SET ended_at = NOW(),
                     duration = TIMESTAMPDIFF(SECOND, started_at, NOW())
                 WHERE id = ? AND user_id = ? AND ended_at IS NULL',
                [$id, $userId]
            );
        }
        return $stmt->rowCount() > 0;
    }

    public function stopActive(int $userId): void
    {
        $active = $this->getActive($userId);
        if ($active) {
            $this->stop($active['id'], $userId);
        }
    }

    public function delete(int $id, int $userId): void
    {
        $this->query('DELETE FROM time_logs WHERE id = ? AND user_id = ?', [$id, $userId]);
    }
}
