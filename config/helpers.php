<?php
// config/helpers.php - General helpers, security, and session management

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/database.php';

function base_url($path = '') {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/';
    $scriptDir = str_replace('\\', '/', dirname($scriptName));
    // Normalize path by stripping subfolders
    $base = rtrim(str_replace(['/student', '/admin', '/api'], '', $scriptDir), '/');
    return ($base ?: '') . '/' . ltrim($path, '/');
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user() {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id'                => $_SESSION['user_id'] ?? null,
        'student_id_number' => $_SESSION['student_id_number'] ?? '',
        'full_name'         => $_SESSION['full_name'] ?? 'User',
        'email'             => $_SESSION['email'] ?? '',
        'role'              => $_SESSION['role'] ?? 'student',
        'office_id'         => $_SESSION['office_id'] ?? null,
        'course'            => $_SESSION['course'] ?? '',
        'year_level'        => $_SESSION['year_level'] ?? '',
    ];
}

function require_login($allowed_roles = []) {
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to continue.');
        header('Location: ' . base_url('login.php'));
        exit;
    }

    if (!empty($allowed_roles)) {
        $user_role = $_SESSION['role'] ?? '';
        if (!in_array($user_role, (array)$allowed_roles)) {
            set_flash('error', 'Unauthorized access.');
            if ($user_role === 'student') {
                header('Location: ' . base_url('student/dashboard.php'));
            } else {
                header('Location: ' . base_url('admin/dashboard.php'));
            }
            exit;
        }
    }
}

function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type'    => $type, // success, error, warning, info
        'message' => $message
    ];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function render_status_badge($status) {
    $status = trim($status);
    switch ($status) {
        case 'Waiting':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-300"><span class="w-1.5 h-1.5 mr-1.5 bg-amber-500 rounded-full animate-pulse"></span>Waiting</span>';
        case 'Now Serving':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300"><span class="w-1.5 h-1.5 mr-1.5 bg-emerald-500 rounded-full animate-ping"></span>Now Serving</span>';
        case 'Completed':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-300">Completed</span>';
        case 'Cancelled':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-300">Cancelled</span>';
        
        // Request statuses
        case 'Pending':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-300">Pending</span>';
        case 'Processing':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800 border border-indigo-300">Processing</span>';
        case 'Approved':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">Approved</span>';
        case 'Rejected':
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-300">Rejected</span>';
        default:
            return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">' . htmlspecialchars($status) . '</span>';
    }
}

function time_ago($datetime) {
    if (!$datetime) return 'N/A';
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' mins ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    return date('M d, Y', $time);
}

