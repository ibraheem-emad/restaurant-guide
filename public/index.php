<?php

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/open_now.php';
require __DIR__ . '/../app/models/restaurant_model.php';
require __DIR__ . '/../app/controllers/restaurant_controller.php';
require __DIR__ . '/../app/models/user_model.php';
require __DIR__ . '/../app/controllers/auth_controller.php';
require __DIR__ . '/../app/controllers/admin_controller.php';
require __DIR__ . '/../app/models/admin_model.php';
require __DIR__ . '/../app/models/event_model.php';
require __DIR__ . '/../app/controllers/event_controller.php';
require __DIR__ . '/../app/models/stats_model.php';
require __DIR__ . '/../app/controllers/owner_controller.php';
require __DIR__ . '/../app/models/review_model.php';
require __DIR__ . '/../app/controllers/review_controller.php';
require __DIR__ . '/../app/models/favorite_model.php';
require __DIR__ . '/../app/controllers/favorite_controller.php';
require __DIR__ . '/../app/models/profile_model.php';
require __DIR__ . '/../app/controllers/profile_controller.php';
require __DIR__ . '/../app/models/choose_model.php';
require __DIR__ . '/../app/controllers/choose_controller.php';

session_start();
date_default_timezone_set('Asia/Hebron');

define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = substr($path, strlen(BASE_URL));
$path = rtrim($path, '/');
$method = $_SERVER['REQUEST_METHOD'];


if ($method == 'POST' && !str_starts_with($path, '/event/')) {
    check_csrf();
}

if ($path == '') {
    home_page($pdo);
} elseif ($path == '/restaurants') {
    restaurants_page($pdo);
} elseif ($path == '/api/restaurants') {
    restaurants_api($pdo);
} elseif (preg_match('#^/restaurant/(\d+)$#', $path, $match)) {
    restaurant_page($pdo, (int) $match[1]);
} elseif ($path == '/search') {
    search_page($pdo);
} elseif (preg_match('#^/review/add/(\d+)$#', $path, $match) && $method == 'POST') {
    add_review_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/review/edit/(\d+)$#', $path, $match) && $method == 'POST') {
    edit_review_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/review/delete/(\d+)$#', $path, $match) && $method == 'POST') {
    delete_review_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/review/report/(\d+)$#', $path, $match) && $method == 'POST') {
    report_review_submit($pdo, (int) $match[1]);
} elseif ($path == '/favorites') {
    favorites_page($pdo);
} elseif (preg_match('#^/favorites/toggle/(\d+)$#', $path, $match) && $method == 'POST') {
    toggle_favorite_submit($pdo, (int) $match[1]);
} elseif ($path == '/profile') {
    profile_page($pdo);
} elseif ($path == '/profile/name' && $method == 'POST') {
    profile_name_submit($pdo);
} elseif ($path == '/profile/password' && $method == 'POST') {
    profile_password_submit($pdo);
} elseif ($path == '/help-me-choose') {
    help_page($pdo);
} elseif ($path == '/help-me-choose/results') {
    help_results_page($pdo);
} elseif ($path == '/register' && $method == 'GET') {
    register_page();
} elseif ($path == '/register' && $method == 'POST') {
    register_submit($pdo);
} elseif ($path == '/login' && $method == 'GET') {
    login_page();
} elseif ($path == '/login' && $method == 'POST') {
    login_submit($pdo);
} elseif ($path == '/logout') {
    logout();
} elseif ($path == '/admin') {
    admin_page($pdo);
} elseif ($path == '/admin/restaurants') {
    admin_restaurants_page($pdo);
} elseif ($path == '/admin/add-restaurant' && $method == 'GET') {
    add_restaurant_page($pdo);
} elseif ($path == '/admin/add-restaurant' && $method == 'POST') {
    add_restaurant_submit($pdo);
} elseif (preg_match('#^/admin/edit-restaurant/(\d+)$#', $path, $match) && $method == 'GET') {
    edit_restaurant_page($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/edit-restaurant/(\d+)$#', $path, $match) && $method == 'POST') {
    edit_restaurant_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/menu/(\d+)$#', $path, $match) && $method == 'GET') {
    menu_page($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/menu/(\d+)$#', $path, $match) && $method == 'POST') {
    add_meal_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/menu-bulk/(\d+)$#', $path, $match) && $method == 'POST') {
    bulk_menu_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/meal-up/(\d+)$#', $path, $match) && $method == 'POST') {
    move_meal_submit($pdo, (int) $match[1], 'up');
} elseif (preg_match('#^/admin/meal-down/(\d+)$#', $path, $match) && $method == 'POST') {
    move_meal_submit($pdo, (int) $match[1], 'down');
} elseif (preg_match('#^/admin/delete-meal/(\d+)$#', $path, $match) && $method == 'POST') {
    delete_meal_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/edit-meal/(\d+)$#', $path, $match) && $method == 'GET') {
    edit_meal_page($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/edit-meal/(\d+)$#', $path, $match) && $method == 'POST') {
    edit_meal_submit($pdo, (int) $match[1]);
} elseif ($path == '/admin/categories' && $method == 'GET') {
    categories_page($pdo);
} elseif ($path == '/admin/categories' && $method == 'POST') {
    add_category_submit($pdo);
} elseif (preg_match('#^/admin/edit-category/(\d+)$#', $path, $match) && $method == 'POST') {
    edit_category_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/delete-category/(\d+)$#', $path, $match) && $method == 'POST') {
    delete_category_submit($pdo, (int) $match[1]);
} elseif ($path == '/admin/attributes' && $method == 'GET') {
    attributes_page($pdo);
} elseif ($path == '/admin/attributes' && $method == 'POST') {
    add_attribute_submit($pdo);
} elseif (preg_match('#^/admin/edit-attribute/(\d+)$#', $path, $match) && $method == 'POST') {
    edit_attribute_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/delete-attribute/(\d+)$#', $path, $match) && $method == 'POST') {
    delete_attribute_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/photos/(\d+)$#', $path, $match) && $method == 'GET') {
    photos_page($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/photos/(\d+)$#', $path, $match) && $method == 'POST') {
    upload_photo_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/photo-cover/(\d+)$#', $path, $match) && $method == 'POST') {
    set_cover_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/photo-up/(\d+)$#', $path, $match) && $method == 'POST') {
    move_photo_submit($pdo, (int) $match[1], 'up');
} elseif (preg_match('#^/admin/photo-down/(\d+)$#', $path, $match) && $method == 'POST') {
    move_photo_submit($pdo, (int) $match[1], 'down');
} elseif (preg_match('#^/admin/delete-photo/(\d+)$#', $path, $match) && $method == 'POST') {
    delete_photo_submit($pdo, (int) $match[1]);
} elseif ($path == '/admin/users' && $method == 'GET') {
    users_page($pdo);
} elseif (preg_match('#^/admin/user-role/(\d+)$#', $path, $match) && $method == 'POST') {
    change_role_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/link-owner/(\d+)$#', $path, $match) && $method == 'POST') {
    link_owner_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/block-user/(\d+)$#', $path, $match) && $method == 'POST') {
    block_user_submit($pdo, (int) $match[1]);
} elseif ($path == '/admin/areas' && $method == 'GET') {
    areas_page($pdo);
} elseif ($path == '/admin/areas' && $method == 'POST') {
    add_area_submit($pdo);
} elseif (preg_match('#^/admin/edit-area/(\d+)$#', $path, $match) && $method == 'POST') {
    edit_area_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/delete-area/(\d+)$#', $path, $match) && $method == 'POST') {
    delete_area_submit($pdo, (int) $match[1]);
} elseif ($path == '/admin/occasions' && $method == 'GET') {
    occasions_page($pdo);
} elseif ($path == '/admin/occasions' && $method == 'POST') {
    add_occasion_submit($pdo);
} elseif (preg_match('#^/admin/edit-occasion/(\d+)$#', $path, $match) && $method == 'POST') {
    edit_occasion_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/delete-occasion/(\d+)$#', $path, $match) && $method == 'POST') {
    delete_occasion_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/event/call/(\d+)$#', $path, $match) && $method == 'POST') {
    event_submit($pdo, (int) $match[1], 'call');
} elseif (preg_match('#^/event/map/(\d+)$#', $path, $match) && $method == 'POST') {
    event_submit($pdo, (int) $match[1], 'map');
} elseif ($path == '/owner') {
    owner_page($pdo);
} elseif (preg_match('#^/owner/reply/(\d+)$#', $path, $match) && $method == 'POST') {
    owner_reply_submit($pdo, (int) $match[1]);
} elseif ($path == '/admin/reports') {
    reports_page($pdo);
} elseif (preg_match('#^/admin/report-keep/(\d+)$#', $path, $match) && $method == 'POST') {
    keep_report_submit($pdo, (int) $match[1]);
} elseif (preg_match('#^/admin/report-remove/(\d+)$#', $path, $match) && $method == 'POST') {
    remove_report_submit($pdo, (int) $match[1]);
} elseif ($path == '/admin/settings' && $method == 'GET') {
    weights_page($pdo);
} elseif ($path == '/admin/settings' && $method == 'POST') {
    weights_submit($pdo);
} else {
    not_found();
}