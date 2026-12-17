<?php
/* Lookup: occasions  ·  URL: /admin/occasions   Data: $error, $occasions [{occasion_id, occasion_name}] */
$lk = [
    'items' => $occasions, 'key' => 'occasion', 'title' => 'المناسبات', 'singular' => 'مناسبة',
    'hint' => 'مثل: عائلة، أصدقاء، موعد، وجبة سريعة. تُستخدم في الفلاتر وفي «ساعدني أختار».',
    'add_url' => '/admin/occasions', 'edit_prefix' => '/admin/edit-occasion/', 'delete_prefix' => '/admin/delete-occasion/',
    'delete_msg' => 'سيتم حذف هذه المناسبة من كل المطاعم. هل أنت متأكد؟',
    'google_key' => 'occasion_icon', 'google_label' => 'الرمز (إيموجي)',
    'google_hint' => 'إيموجي واحد يظهر بجانب المناسبة. لفتح لوحة الإيموجي: في Windows اضغط مفتاح Windows ومفتاح النقطة معاً، وفي Mac اضغط Control و Command والمسافة معاً.',];
require __DIR__ . '/partials/lookup_list.php';
