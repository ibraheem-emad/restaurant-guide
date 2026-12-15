<?php

function show_profile($pdo, $error_name = '', $error_password = '')
{
    // The page does not need the password hash, so it is not sent to it
    $user = get_profile($pdo, $_SESSION['user_id']);
    unset($user['user_password']);

    view('profile', [
        'title' => 'ملفي الشخصي',
        'user' => $user,
        'my_reviews' => get_user_reviews($pdo, $_SESSION['user_id']),
        'error_name' => $error_name,
        'error_password' => $error_password,
    ]);
}

// GET /profile (any logged-in role)
function profile_page($pdo)
{
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }

    show_profile($pdo);
}

// POST /profile/name
function profile_name_submit($pdo)
{
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }

    $username = trim($_POST['username'] ?? '');

    if ($username == '' || mb_strlen($username) > 100) {
        show_profile($pdo, 'اكتب اسماً من 1 إلى 100 حرف.');
        return;
    }

    set_username($pdo, $_SESSION['user_id'], $username);
    $_SESSION['username'] = $username;
    redirect('/profile?name_saved=1');
}

// POST /profile/password: needs the current password, like any good site
function profile_password_submit($pdo)
{
    if (!isset($_SESSION['user_id'])) {
        redirect('/login');
    }

    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $user = get_profile($pdo, $_SESSION['user_id']);

    if (!password_verify($current, $user['user_password'])) {
        show_profile($pdo, '', 'كلمة المرور الحالية غير صحيحة.');
        return;
    }

    if (strlen($new) < 8) {
        show_profile($pdo, '', 'كلمة المرور الجديدة يجب أن تكون 8 أحرف على الأقل.');
        return;
    }

    set_password($pdo, $_SESSION['user_id'], $new);
    session_regenerate_id(true);
    redirect('/profile?password_saved=1');
}
