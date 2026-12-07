<?php
/* Lookup: amenities / attributes  ·  URL: /admin/attributes   Data: $error, $attributes [{attribute_id, attribute_name, google_field?}] */
$lk = [
    'items' => $attributes, 'key' => 'attribute', 'title' => 'المميزات', 'singular' => 'ميزة',
    'hint' => 'مثل: واي فاي، جلسات خارجية، مدخل لكراسي متحركة. يفلتر بها الزوار.',
    'add_url' => '/admin/attributes', 'edit_prefix' => '/admin/edit-attribute/', 'delete_prefix' => '/admin/delete-attribute/',
    'delete_msg' => 'سيتم حذف هذه الميزة من كل المطاعم. هل أنت متأكد؟',
    'google_key' => isset($attributes[0]) && array_key_exists('google_field', $attributes[0]) ? 'google_field' : null,
    'google_label' => 'حقل Google (مثل outdoorSeating)',
];
require __DIR__ . '/partials/lookup_list.php';
