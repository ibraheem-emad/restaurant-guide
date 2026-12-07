<?php /* Photos  ·  URL: /admin/photos/{id}   Data: $error, $restaurant, $photos [{photo_id, file_name, is_cover, sort_order, source?}] */
$pid = (int) $restaurant['place_id']; ?>
<div class="rg-page-head">
    <div>
        <nav aria-label="مسار التنقل"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= url('/admin/restaurants') ?>">المطاعم</a></li><li class="breadcrumb-item"><a href="<?= url('/admin/edit-restaurant/' . $pid) ?>"><?= e($restaurant['place_name']) ?></a></li><li class="breadcrumb-item active" aria-current="page">الصور</li></ol></nav>
        <h1>صور <?= e($restaurant['place_name']) ?></h1>
        <div class="text-muted small">الصورة الأولى المختارة كغلاف تظهر في بطاقة المطعم. رتّب الباقي بالأسهم.</div>
    </div>
</div>

<?php flash_alerts(['saved' => 'تم رفع الصورة.', 'deleted' => 'تم حذف الصورة.']); ?>
<?php error_alert($error ?? ''); ?>

<div class="row g-4">
    <div class="col-xl-8">
        <?php if (!$photos): ?>
            <?= empty_state('لا توجد صور بعد', 'ارفع صورة للواجهة أو لأشهر طبق.', 'image') ?>
        <?php else: ?>
            <div class="row g-3">
                <?php $count = count($photos); foreach ($photos as $i => $photo): $phid = (int) $photo['photo_id']; ?>
                    <div class="col-6 col-md-4">
                        <div class="rg-photo-card<?= $photo['is_cover'] ? ' cover' : '' ?>">
                            <img src="<?= e(cover_url($photo['file_name'])) ?>" alt="صورة <?= $i + 1 ?> من <?= e($restaurant['place_name']) ?>" loading="lazy">
                            <div class="p-2">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <?php if ($photo['is_cover']): ?>
                                        <span class="status-pill status-published">✓ الغلاف</span>
                                    <?php else: ?>
                                        <form method="post" action="<?= url('/admin/photo-cover/' . $phid) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success" type="submit">اجعلها الغلاف</button></form>
                                    <?php endif; ?>
                                    <?php if (($photo['source'] ?? '') == 'google'): ?><span class="badge badge-from-google">Google</span><?php endif; ?>
                                </div>
                                <div class="d-flex gap-1">
                                    <form method="post" action="<?= url('/admin/photo-up/' . $phid) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-light" type="submit" <?= $i == 0 ? 'disabled' : '' ?> aria-label="تقديم الصورة <?= $i + 1 ?>"><?= icon('back') ?></button></form>
                                    <form method="post" action="<?= url('/admin/photo-down/' . $phid) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-light" type="submit" <?= $i == $count - 1 ? 'disabled' : '' ?> aria-label="تأخير الصورة <?= $i + 1 ?>"><?= icon('next') ?></button></form>
                                    <form class="ms-auto" method="post" action="<?= url('/admin/delete-photo/' . $phid) ?>" data-confirm="هل تريد حذف هذه الصورة؟"><?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" type="submit" aria-label="حذف الصورة <?= $i + 1 ?>"><?= icon('trash') ?></button></form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-xl-4">
        <div class="rg-panel">
            <h2 class="h6">رفع صورة</h2>
            <form method="post" action="<?= url('/admin/photos/' . $pid) ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <label class="form-label" for="photo">اختر صورة</label>
                <input class="form-control mb-1" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-help" required>
                <div class="form-text mb-2" id="photo-help">JPG أو PNG أو WEBP، حتى 2 ميغابايت.</div>
                <div id="rg-photo-preview" class="mb-2"></div>
                <button class="btn btn-primary btn-icon" type="submit"><?= icon('upload') ?>رفع الصورة</button>
            </form>
        </div>
    </div>
</div>
