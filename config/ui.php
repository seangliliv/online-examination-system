<?php

function ui_escape(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function ui_page_start(string $title, string $role, string $active, string $basePath = '../../'): void
{
    $displayRole = ucfirst($role);
    $name = ui_escape($_SESSION['name'] ?? $displayRole);
    $dashboardPath = match ($role) {
        'Admin' => $basePath . 'Admin/page/dashboard.php',
        'Teacher' => $basePath . 'teacher/page/t_homepage.php',
        default => $basePath . 'student/page/s_homepage.php',
    };

    $items = match ($role) {
        'Admin' => [
            ['Dashboard', 'dashboard', $dashboardPath],
            ['Departments', 'departments', $basePath . 'Admin/page/departments.php'],
            ['Majors', 'majors', $basePath . 'Admin/page/majors.php'],
            ['Subjects', 'subjects', $basePath . 'Admin/page/subjects.php'],
            ['Teachers', 'teachers', $basePath . 'Admin/page/teacher.php'],
            ['Students', 'students', $basePath . 'Admin/page/students.php'],
        ],
        'Teacher' => [
            ['Dashboard', 'dashboard', $dashboardPath],
            ['Subjects', 'subjects', $basePath . 'teacher/page/subjects.php'],
            ['Examinations', 'exams', $basePath . 'teacher/page/exam.php'],
            ['Students', 'students', $basePath . 'teacher/page/manageExamer.php'],
            ['Results', 'results', $basePath . 'teacher/page/results.php'],
        ],
        default => [
            ['Dashboard', 'dashboard', $dashboardPath],
            ['My Subjects', 'subjects', $basePath . 'student/page/subjects.php'],
            ['Examinations', 'exams', $basePath . 'student/page/exams.php'],
            ['Results', 'results', $basePath . 'student/page/results.php'],
        ],
    };

    echo '<!DOCTYPE html>';
    echo '<html lang="en">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>' . ui_escape($title) . ' | Online Examination</title>';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">';
    echo '<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">';
    echo '<link rel="stylesheet" href="' . $basePath . 'Assets/Style/app.css">';
    echo '</head>';
    echo '<body class="portal-body">';
    echo '<aside class="portal-sidebar" id="portal-sidebar">';
    echo '<a class="portal-brand" href="' . $dashboardPath . '"><span class="brand-mark">OE</span><span>Online Exam</span></a>';
    echo '<nav class="portal-menu" aria-label="' . $displayRole . ' navigation">';

    foreach ($items as [$label, $key, $href]) {
        $class = $key === $active ? ' active' : '';
        echo '<a class="' . $class . '" href="' . ui_escape($href) . '">';
        echo '<i class="bx bx-grid-alt"></i><span>' . ui_escape($label) . '</span></a>';
    }

    echo '</nav>';
    echo '<a class="portal-logout" href="' . $basePath . 'login/logout.php"><i class="bx bx-log-out"></i><span>Sign out</span></a>';
    echo '</aside>';
    echo '<div class="portal-shell">';
    echo '<header class="portal-topbar">';
    echo '<button class="icon-button" id="sidebar-toggle" type="button" aria-label="Toggle navigation"><i class="bx bx-menu"></i></button>';
    echo '<div><p class="eyebrow">' . ui_escape($displayRole) . ' portal</p><h1>' . ui_escape($title) . '</h1></div>';
    echo '<div class="profile-chip"><span class="avatar">' . ui_escape(substr($name, 0, 1)) . '</span><span><strong>' . $name . '</strong><small>' . ui_escape($displayRole) . '</small></span></div>';
    echo '</header>';
    echo '<main class="portal-main">';
}

function ui_page_end(string $basePath = '../../'): void
{
    echo '</main></div>';
    echo '<script src="' . $basePath . 'Assets/JS/app.js"></script>';
    echo '</body></html>';
}

function ui_stat_card(string $label, int|string $value, string $icon, string $tone = 'blue'): string
{
    return '<article class="stat-card">'
        . '<span class="stat-icon ' . ui_escape($tone) . '"><i class="bx ' . ui_escape($icon) . '"></i></span>'
        . '<div><p>' . ui_escape($label) . '</p><strong>' . ui_escape($value) . '</strong></div>'
        . '</article>';
}

function ui_alert(string $message, string $type = 'success'): string
{
    $safeType = in_array($type, ['success', 'error', 'info'], true) ? $type : 'info';
    return '<div class="alert alert-' . $safeType . '" role="alert">' . ui_escape($message) . '</div>';
}

function ui_score(mixed $score, mixed $maxScore): string
{
    if ($score === null || $maxScore === null) {
        return '-';
    }

    $format = static fn(mixed $value): string => rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    return $format($score) . '/' . $format($maxScore);
}
