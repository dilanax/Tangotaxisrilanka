<?php
declare(strict_types=1);

/**
 * Kaveesha Saloon — Helpers, Auth & Configuration
 */

session_start();

const SALON_CONTACT = [
    'brand' => 'AURELIA SALON',
    'tagline' => 'Your Style. Your Confidence.',
    'address' => 'No. 48, Galle Road, Colombo 03, Sri Lanka',
    'phone' => '+94 11 234 5678',
    'whatsapp' => '94774567890',
    'whatsapp_display' => '+94 77 456 7890',
    'email' => 'concierge@aureliasalon.lk',
    'hours' => [
        'Tue – Fri: 9:30 AM – 8:00 PM',
        'Sat – Sun: 9:00 AM – 8:30 PM',
        'Monday: By Private Bridal Appointment',
    ],
];

function format_lkr(int|float $amount): string
{
    return 'LKR ' . number_format((float)$amount, 0, '.', ',');
}

function format_duration(int $minutes): string
{
    if ($minutes < 60) {
        return $minutes . ' mins';
    }
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;
    return $m === 0 ? "{$h} hr" . ($h > 1 ? 's' : '') : "{$h} hr {$m} mins";
}

function h(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_user_id']) && ($_SESSION['admin_role'] ?? '') === 'admin';
}

function require_admin_api(): void
{
    if (!is_admin_logged_in()) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized. Please sign in as admin.']);
        exit;
    }
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function generate_booking_ref(): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 6; $i++) {
        $code .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return 'KAV-' . $code;
}
