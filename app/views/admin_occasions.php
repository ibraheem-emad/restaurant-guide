<?php
/* Lookup: occasions  ·  URL: /admin/occasions   Data: $error, $occasions [{occasion_id, occasion_name}] */
$lk = [
    'items' => $occasions, 'key' => 'occasion', 'title' => 'المناسبات', 'singular' => 'مناسبة',
    'hint' => 'مثل: عائلة، أصدقاء، موعد، وجبة سريعة. تُستخدم في الفلاتر وفي «ساعدني أختار».',
    'add_url' => '/admin/occasions', 'edit_prefix' => '/admin/edit-occasion/', 'delete_prefix' => '/admin/delete-occasion/',
    'delete_msg' => 'سيتم حذف هذه المناسبة من كل المطاعم. هل أنت متأكد؟',
];
require __DIR__ . '/partials/lookup_list.php';
