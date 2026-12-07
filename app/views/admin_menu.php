<?php
/*
 * Menu manager  ·  URL: /admin/menu/{id}
 * Data: $error, $restaurant {place_id, place_name}, $meals [{meal_id, meal_name, price, category_name, is_available?}],
 *       $categories [{category_id, category_name}]
 * Bulk paste posts to /admin/menu-bulk/{id} with field bulk_lines (one item per line: price, item, section).
 * Reorder buttons post to /admin/meal-up/{meal_id} and /admin/meal-down/{meal_id} (shown when meals have sort_order).
 */
$pid = (int) $restaurant['place_id'];
$sections = [];
foreach ($meals as $m) {
    $sections[$m['category_name'] ?: 'بدون قسم'][] = $m;
}
$can_sort = isset($meals[0]) && array_key_exists('sort_order', $meals[0]);
?>
<div class="rg-page-head">
    <div>
        <nav aria-label="مسار التنقل"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= url('/admin/restaurants') ?>">المطاعم</a></li><li class="breadcrumb-item"><a href="<?= url('/admin/edit-restaurant/' . $pid) ?>"><?= e($restaurant['place_name']) ?></a></li><li class="breadcrumb-item active" aria-current="page">المنيو</li></ol></nav>
        <h1>منيو <?= e($restaurant['place_name']) ?></h1>
        <div class="text-muted small"><?= count($meals) ?> صنف في <?= count($sections) ?> قسم. Google لا يوفّر المنيو، لذلك تُكتب هنا.</div>
    </div>
    <a class="btn btn-sm btn-light btn-icon" href="<?= url('/restaurant/' . $pid . '#menu-title') ?>" target="_blank" rel="noopener"><?= icon('eye') ?>كيف تظهر للزوار</a>
</div>

<?php flash_alerts(['saved' => 'تم حفظ الوجبة.', 'deleted' => 'تم حذف الوجبة.', 'bulk' => 'تمت إضافة الأصناف.']); ?>
<?php error_alert($error ?? ''); ?>

<div class="row g-4">
    <div class="col-xl-7">
        <?php if (!$meals): ?>
            <?= empty_state('المنيو فارغ', 'أضف صنفاً واحداً، أو الصق المنيو كله دفعة واحدة.', 'book') ?>
        <?php endif; ?>
        <?php foreach ($sections as $section => $items): ?>
            <div class="rg-table mb-3">
                <table class="table align-middle">
                    <caption class="visually-hidden">قسم <?= e($section) ?></caption>
                    <thead><tr><th scope="col" colspan="3"><?= e($section) ?> <span class="fw-normal">(<?= count($items) ?>)</span></th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $meal): $mid = (int) $meal['meal_id']; ?>
                        <tr class="<?= isset($meal['is_available']) && !$meal['is_available'] ? 'text-muted' : '' ?>">
                            <td>
                                <?= e($meal['meal_name']) ?>
                                <?php if (isset($meal['is_available']) && !$meal['is_available']): ?><span class="status-pill status-hidden">غير متوفر</span><?php endif; ?>
                            </td>
                            <td class="text-nowrap fw-600"><?= e($meal['price']) ?> ₪</td>
                            <td class="text-start text-nowrap" style="width:1%">
                                <?php if ($can_sort): ?>
                                    <form class="d-inline" method="post" action="<?= url('/admin/meal-up/' . $mid) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-light" type="submit" aria-label="تحريك <?= e($meal['meal_name']) ?> لأعلى"><?= icon('up') ?></button></form>
                                    <form class="d-inline" method="post" action="<?= url('/admin/meal-down/' . $mid) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-light" type="submit" aria-label="تحريك <?= e($meal['meal_name']) ?> لأسفل"><?= icon('down') ?></button></form>
                                <?php endif; ?>
                                <a class="btn btn-sm btn-outline-primary" href="<?= url('/admin/edit-meal/' . $mid) ?>" aria-label="تعديل <?= e($meal['meal_name']) ?>"><?= icon('edit') ?></a>
                                <form class="d-inline" method="post" action="<?= url('/admin/delete-meal/' . $mid) ?>" data-confirm="هل تريد حذف هذه الوجبة؟">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="حذف <?= e($meal['meal_name']) ?>"><?= icon('trash') ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="col-xl-5">
        <div class="rg-panel">
            <h2 class="h6">إضافة صنف</h2>
            <form method="post" action="<?= url('/admin/menu/' . $pid) ?>">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label" for="meal_name">اسم الصنف</label>
                    <input class="form-control" type="text" id="meal_name" name="meal_name" placeholder="مثلاً: منسف لحم" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-5">
                        <label class="form-label" for="price">السعر (₪)</label>
                        <input class="form-control" type="text" inputmode="decimal" id="price" name="price" dir="ltr" required>
                    </div>
                    <div class="col-7">
                        <label class="form-label" for="category_id">القسم</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">بدون قسم</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= (int) $c['category_id'] ?>"><?= e($c['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary btn-icon" type="submit"><?= icon('plus') ?>إضافة</button>
            </form>
        </div>

        <div class="rg-panel">
            <h2 class="h6">لصق المنيو دفعة واحدة</h2>
            <form method="post" action="<?= url('/admin/menu-bulk/' . $pid) ?>">
                <?= csrf_field() ?>
                <label class="form-label small" for="bulk_lines">سطر لكل صنف: <span dir="rtl">السعر، اسم الصنف، القسم</span></label>
                <textarea class="form-control mb-2" id="bulk_lines" name="bulk_lines" rows="6" placeholder="42, لحم شقف, مشاوي&#10;35, شيش طاووق, مشاوي&#10;15, حمص, مقبلات"></textarea>
                <div class="mb-2" id="rg-bulk-preview" aria-live="polite"></div>
                <button class="btn btn-outline-primary btn-icon" type="submit"><?= icon('upload') ?>إضافة كل الأصناف</button>
            </form>
        </div>
    </div>
</div>
