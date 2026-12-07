<?php
/* Lookup: cuisines / categories  ·  URL: /admin/categories   Data: $error, $categories [{category_id, category_name, google_type?}] */
$lk = [
    'items' => $categories, 'key' => 'category', 'title' => 'المطابخ والتصنيفات', 'singular' => 'تصنيف',
    'hint' => 'تظهر كفلاتر وأزرار في الصفحة الرئيسية، وكأقسام في المنيو.',
    'add_url' => '/admin/categories', 'edit_prefix' => '/admin/edit-category/', 'delete_prefix' => '/admin/delete-category/',
    'delete_msg' => 'سيتم حذف هذا التصنيف من كل المطاعم والوجبات. هل أنت متأكد؟',
    'google_key' => isset($categories[0]) && array_key_exists('google_type', $categories[0]) ? 'google_type' : null,
    'google_label' => 'نوع Google (مثل pizza_restaurant)',
];
require __DIR__ . '/partials/lookup_list.php';
