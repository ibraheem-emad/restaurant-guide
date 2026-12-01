<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url($path)
{
    return BASE_URL . $path;
}

function view($name, $data = [])
{
    extract($data);
    require __DIR__ . '/views/header.php';
    require __DIR__ . '/views/' . $name . '.php';
    require __DIR__ . '/views/footer.php';
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

function require_role($role)
{
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }

    if ($_SESSION['role'] != $role) {
        redirect('/');
    }
}

function not_found()
{
    http_response_code(404);
    view('404', ['title' => 'الصفحة غير موجودة']);
}

function json_response($data)
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function day_name($day)
{
    $days = ['الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];
    return $days[$day];
}

function price_label($price_range)
{
    $labels = ['low' => 'اقتصادي', 'medium' => 'متوسط', 'high' => 'مرتفع'];
    return $labels[$price_range] ?? '';
}

function status_label($status)
{
    $labels = ['draft' => 'مسودة', 'published' => 'منشور', 'hidden' => 'مخفي'];
    return $labels[$status] ?? '';
}

function csrf_token()
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function check_csrf()
{
    if (!isset($_POST['csrf']) || !hash_equals(csrf_token(), $_POST['csrf'])) {
        http_response_code(403);
        exit('انتهت صلاحية الصفحة. ارجع وحدّث الصفحة ثم حاول مرة أخرى.');
    }
}