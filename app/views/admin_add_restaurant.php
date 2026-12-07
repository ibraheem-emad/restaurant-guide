<?php
/*
 * Add restaurant (manual or pre-filled after a Google import)  ·  URL: /admin/add-restaurant
 * Data: $error, $areas, $categories, $attributes, $occasions
 * After an import (optional): $restaurant (pre-filled values), $google_fields [names], $checked_* , $hours
 */
$restaurant = $restaurant ?? null;
$form_action = url('/admin/add-restaurant');
?>
<div class="rg-page-head">
    <div>
        <h1>إضافة مطعم</h1>
    </div>
</div>

<?php error_alert($error ?? ''); ?>
<?php require __DIR__ . '/partials/restaurant_form.php'; ?>
