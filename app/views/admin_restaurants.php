<?php
/*
 * Admin restaurants list  ·  URL: /admin/restaurants?status=&q=
 * Data: $status, $restaurants [{place_id, place_name, price_range|price_level, status, area_name?, google_place_id?, review_count?}]
 */
$q = trim($_GET['q'] ?? '');
$tabs = ['' => 'الكل', 'published' => 'منشور', 'draft' => 'مسودة', 'hidden' => 'مخفي'];
?>
<div class="rg-page-head">
    <h1>المطاعم</h1>
    <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-primary btn-icon" href="<?= url('/admin/add-restaurant') ?>"><?= icon('plus') ?>إضافة مطعم</a>
    </div>
</div>

<?php flash_alerts(['saved' => 'تم حفظ التعديلات.', 'imported' => 'تم استيراد المطعم.']); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <nav class="rg-chips" aria-label="تصفية حسب الحالة">
        <?php foreach ($tabs as $key => $label): ?>
            <a class="rg-chip rg-chip-sm<?= $status == $key ? ' active" aria-current="page' : '' ?>" href="<?= url('/admin/restaurants' . ($key ? '?status=' . $key : '')) ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </nav>
    <form class="d-flex gap-2" method="get" action="<?= url('/admin/restaurants') ?>" role="search">
        <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
        <label class="visually-hidden" for="admin-q">ابحث بالاسم</label>
        <input class="form-control form-control-sm" type="search" id="admin-q" name="q" value="<?= e($q) ?>" placeholder="ابحث بالاسم">
        <button class="btn btn-sm btn-outline-secondary" type="submit">بحث</button>
    </form>
</div>

<?php if (!$restaurants): ?>
    <?= empty_state('لا توجد مطاعم هنا', 'أضف أول مطعم.', 'store', '<a class="btn btn-primary" href="' . url('/admin/add-restaurant') . '">إضافة مطعم</a>') ?>
<?php else: ?>
    <div class="rg-table table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th scope="col">الاسم</th><th scope="col">الأسعار</th><th scope="col">الحالة</th><th scope="col"><span class="visually-hidden">إجراءات</span></th></tr>
            </thead>
            <tbody>
            <?php foreach ($restaurants as $r): $pid = (int) $r['place_id']; ?>
                <tr>
                    <td>
                        <div class="fw-600"><?= e($r['place_name']) ?></div>
                        <div class="small text-muted">
                            <?= e($r['area_name'] ?? '') ?>
                            <?php if (!empty($r['google_place_id'])): ?><span class="badge badge-from-google">Google</span><?php endif; ?>
                        </div>
                    </td>
                    <td><?= price_dots($r['price_level'] ?? $r['price_range']) ?></td>
                    <td><span class="status-pill status-<?= e($r['status']) ?>"><?= status_label($r['status']) ?></span></td>
                    <td class="text-nowrap text-start">
                        <a class="btn btn-sm btn-outline-primary" href="<?= url('/admin/edit-restaurant/' . $pid) ?>">تعديل</a>
                        <a class="btn btn-sm btn-light" href="<?= url('/admin/menu/' . $pid) ?>">المنيو</a>
                        <a class="btn btn-sm btn-light" href="<?= url('/admin/photos/' . $pid) ?>">الصور</a>
                        <a class="btn btn-sm btn-light" href="<?= url('/restaurant/' . $pid) ?>" target="_blank" rel="noopener" aria-label="عرض <?= e($r['place_name']) ?> في الموقع"><?= icon('eye') ?></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
