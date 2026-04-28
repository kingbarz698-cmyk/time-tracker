<?php

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function sanitize(string $input): string
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function clean(mixed $val): mixed
{
    if (is_array($val)) {
        return array_map('clean', $val);
    }
    return htmlspecialchars(strip_tags((string)$val), ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function flash(string $key, string $message = ''): ?string
{
    if ($message) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function format_duration(int $seconds): string
{
    if ($seconds <= 0) return '0 detik';
    $h = (int) floor($seconds / 3600);
    $m = (int) floor(($seconds % 3600) / 60);
    $s = (int) ($seconds % 60);

    if ($h > 0 && $m > 0) return "{$h} jam {$m} menit";
    if ($h > 0)            return "{$h} jam";
    if ($m > 0 && $s > 0)  return "{$m} menit {$s} detik";
    if ($m > 0)            return "{$m} menit";
    return "{$s} detik";
}

function format_time(string $time): string
{
    return date('H:i', strtotime($time));
}

function format_date(string $date, string $format = 'd M Y'): string
{
    $months = [
        'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr',
        'May' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Agu',
        'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des',
    ];
    $formatted = date($format, strtotime($date));
    foreach ($months as $en => $id) {
        $formatted = str_replace($en, $id, $formatted);
    }
    return $formatted;
}

function priority_badge(string $priority): string
{
    return match ($priority) {
        'high'   => '<span class="badge badge-high">Tinggi</span>',
        'medium' => '<span class="badge badge-medium">Sedang</span>',
        'low'    => '<span class="badge badge-low">Rendah</span>',
        default  => ''
    };
}

function status_badge(string $status): string
{
    return match ($status) {
        'pending'     => '<span class="badge badge-pending">Pending</span>',
        'in_progress' => '<span class="badge badge-progress">In Progress</span>',
        'done'        => '<span class="badge badge-done">Selesai</span>',
        default       => ''
    };
}

function category_color(string $category): string
{
    return match ($category) {
        'kuliah'  => '#3b82f6',
        'kerja'   => '#10b981',
        'pribadi' => '#f59e0b',
        default   => '#6b7280'
    };
}

function active_page(string $page): string
{
    $current = $_GET['page'] ?? 'dashboard';
    return $current === $page ? 'active' : '';
}

function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
