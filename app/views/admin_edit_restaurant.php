<?php
/*
 * Edit restaurant  ·  URL: /admin/edit-restaurant/{id}
 * Data: $error, $restaurant, $areas, $categories, $attributes, $occasions,
 *       $checked_categories, $checked_attributes, $checked_occasions, $hours, $google_fields (optional)
 */
$form_action = url('/admin/edit-restaurant/' . (int) $restaurant['place_id']);
$pid = (int) $restaurant['place_id'];
?>
<div class="rg-page-head">
    <div>
        <nav aria-label="مسار التنقل"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= url('/admin/restaurants') ?>">المطاعم</a></li><li class="breadcrumb-item active" aria-current="page">تعديل</li></ol></nav>
        <h1><?= e($restaurant['place_name']) ?> <span class="status-pill status-<?= e($restaurant['status']) ?> fs-6 align-middle"><?= status_label($restaurant['status']) ?></span></h1>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-sm btn-light btn-icon" href="<?= url('/admin/menu/' . $pid) ?>"><?= icon('book') ?>المنيو</a>
        <a class="btn btn-sm btn-light btn-icon" href="<?= url('/admin/photos/' . $pid) ?>"><?= icon('image') ?>الصور</a>
        <a class="btn btn-sm btn-light btn-icon" href="<?= url('/restaurant/' . $pid) ?>" target="_blank" rel="noopener"><?= icon('eye') ?>عرض</a>
    </div>
</div>

<?php error_alert($error ?? ''); ?>
<?php flash_alerts(['refreshed' => 'تم تحديث البيانات من Google.']); ?>
<?php require __DIR__ . '/partials/restaurant_form.php'; ?>
