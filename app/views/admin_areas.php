<?php
/* Lookup: areas  ·  URL: /admin/areas   Data: $error, $areas [{area_id, area_name}] */
$lk = [
    'items' => $areas, 'key' => 'area', 'title' => 'المناطق', 'singular' => 'منطقة',
    'hint' => 'المدن أو الأحياء. يختار منها الزوار في فلتر المنطقة.',
    'add_url' => '/admin/areas', 'edit_prefix' => '/admin/edit-area/', 'delete_prefix' => '/admin/delete-area/',
    'delete_msg' => 'سيتم إزالة هذه المنطقة من كل المطاعم. هل أنت متأكد؟',
];
require __DIR__ . '/partials/lookup_list.php';
