<?php
/*
 * Shared restaurant editor (used by admin_add_restaurant and admin_edit_restaurant).
 * Expects: $form_action, $restaurant (array or null), $areas, $categories, $attributes, $occasions,
 *          $checked_categories, $checked_attributes, $checked_occasions, $hours (edit only),
 *          $google_fields (optional list of field names that came from Google, shows a badge)
 * Field names match what the controllers read today. New columns (address, description, website)
 * appear automatically once the backend passes them in $restaurant.
 */
$v = fn($k, $d = '') => is_array($restaurant) ? ($restaurant[$k] ?? $d) : $d;
$has = fn($k) => is_array($restaurant) && array_key_exists($k, $restaurant);
$google_fields = $google_fields ?? [];
$gbadge = fn($field, $id) => in_array($field, $google_fields)
    ? ' <span class="badge badge-from-google js-g-badge" data-for="' . $id . '">من Google</span>' : '';
$gattr = fn($field) => in_array($field, $google_fields) ? ' data-from-google' : '';
$checked_categories = $checked_categories ?? [];
$checked_attributes = $checked_attributes ?? [];
$checked_occasions = $checked_occasions ?? [];
$price = $v('price_range', 'medium');
?>
<form method="post" action="<?= $form_action ?>">
    <?= csrf_field() ?>

    <fieldset class="rg-form-section">
        <legend>المعلومات الأساسية</legend>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="place_name">اسم المطعم<?= $gbadge('place_name', 'place_name') ?></label>
                <input class="form-control" type="text" id="place_name" name="place_name" value="<?= e($v('place_name')) ?>" required<?= $gattr('place_name') ?>>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="phone_number">رقم الهاتف<?= $gbadge('phone_number', 'phone_number') ?></label>
                <input class="form-control" type="tel" id="phone_number" name="phone_number" value="<?= e($v('phone_number')) ?>" dir="ltr" placeholder="059xxxxxxx"<?= $gattr('phone_number') ?>>
            </div>
            <?php if ($has('address')): ?>
                <div class="col-12">
                    <label class="form-label" for="address">العنوان<?= $gbadge('address', 'address') ?></label>
                    <input class="form-control" type="text" id="address" name="address" value="<?= e($v('address')) ?>"<?= $gattr('address') ?>>
                </div>
            <?php endif; ?>
            <?php if ($has('website')): ?>
                <div class="col-md-6">
                    <label class="form-label" for="website">الموقع الإلكتروني<?= $gbadge('website', 'website') ?></label>
                    <input class="form-control" type="url" id="website" name="website" value="<?= e($v('website')) ?>" dir="ltr"<?= $gattr('website') ?>>
                </div>
            <?php endif; ?>
            <div class="col-md-6">
                <span class="form-label d-block" id="price-label">مستوى الأسعار<?= $gbadge('price_range', 'price_range') ?></span>
                <div class="rg-chips" role="radiogroup" aria-labelledby="price-label">
                    <?php foreach (['low' => 'اقتصادي ₪', 'medium' => 'متوسط ₪₪', 'high' => 'مرتفع ₪₪₪'] as $key => $label): ?>
                        <input class="btn-check" type="radio" name="price_range" id="price-<?= $key ?>" value="<?= $key ?>" <?= $price == $key ? 'checked' : '' ?>>
                        <label class="rg-chip" for="price-<?= $key ?>"><?= $label ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if ($has('description')): ?>
                <div class="col-12">
                    <label class="form-label" for="description">وصف قصير</label>
                    <textarea class="form-control" id="description" name="description" rows="3" maxlength="600" placeholder="مثلاً: مطعم عائلي هادئ، مشهور بالمسخن والمشاوي على الفحم."><?= e($v('description')) ?></textarea>
                </div>
            <?php endif; ?>
        </div>
    </fieldset>

    <fieldset class="rg-form-section">
        <legend>الموقع</legend>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="area_id">المنطقة<?= $gbadge('area_id', 'area_id') ?></label>
                <select class="form-select" id="area_id" name="area_id"<?= $gattr('area_id') ?>>
                    <option value="">بدون منطقة</option>
                    <?php foreach ($areas as $area): ?>
                        <option value="<?= (int) $area['area_id'] ?>" <?= $v('area_id') == $area['area_id'] ? 'selected' : '' ?>><?= e($area['area_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label" for="latitude">خط العرض (latitude)<?= $gbadge('latitude', 'latitude') ?></label>
                <input class="form-control" type="text" inputmode="decimal" id="latitude" name="latitude" value="<?= e($v('latitude')) ?>" dir="ltr" placeholder="31.9038" required<?= $gattr('latitude') ?>>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label" for="longitude">خط الطول (longitude)<?= $gbadge('longitude', 'longitude') ?></label>
                <input class="form-control" type="text" inputmode="decimal" id="longitude" name="longitude" value="<?= e($v('longitude')) ?>" dir="ltr" placeholder="35.2034" required<?= $gattr('longitude') ?>>
            </div>
            <div class="col-12 form-text mt-1">نصيحة: في خرائط Google اضغط مطولاً على مكان المطعم، ثم انسخ الرقمين الظاهرين.</div>
        </div>
    </fieldset>

    <fieldset class="rg-form-section">
        <legend>المطبخ والمناسبات</legend>
        <div class="mb-3">
            <div class="form-label">المطبخ / التصنيف<?= $gbadge('categories', 'categories') ?></div>
            <div class="rg-chips">
                <?php foreach ($categories as $c): $cid = (int) $c['category_id']; ?>
                    <input class="btn-check" type="checkbox" name="categories[]" id="cat-<?= $cid ?>" value="<?= $cid ?>" <?= in_array($cid, $checked_categories) ? 'checked' : '' ?>>
                    <label class="rg-chip rg-chip-sm" for="cat-<?= $cid ?>"><?= e($c['category_name']) ?></label>
                <?php endforeach; ?>
            </div>
        </div>
        <div>
            <div class="form-label">مناسب لـ<?= $gbadge('occasions', 'occasions') ?></div>
            <div class="rg-chips">
                <?php foreach ($occasions as $o): $oid = (int) $o['occasion_id']; ?>
                    <input class="btn-check" type="checkbox" name="occasions[]" id="occ-<?= $oid ?>" value="<?= $oid ?>" <?= in_array($oid, $checked_occasions) ? 'checked' : '' ?>>
                    <label class="rg-chip rg-chip-sm" for="occ-<?= $oid ?>"><?= e($o['occasion_name']) ?></label>
                <?php endforeach; ?>
            </div>
        </div>
    </fieldset>

    <fieldset class="rg-form-section">
        <legend>المميزات<?= $gbadge('attributes', 'attributes') ?></legend>
        <div class="rg-check-grid">
            <?php foreach ($attributes as $a): $aid = (int) $a['attribute_id']; ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="attributes[]" id="att-<?= $aid ?>" value="<?= $aid ?>" <?= in_array($aid, $checked_attributes) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="att-<?= $aid ?>"><?= e($a['attribute_name']) ?></label>
                </div>
            <?php endforeach; ?>
        </div>
    </fieldset>

    <?php if (isset($hours)): ?>
        <fieldset class="rg-form-section">
            <legend>ساعات العمل<?= $gbadge('hours', 'hours') ?></legend>
            <p class="form-text mt-0">اترك اليوم فارغاً إذا كان المطعم مغلقاً فيه. إذا كان الإغلاق بعد منتصف الليل اكتب مثلاً 01:00.</p>
            <div class="table-responsive">
                <table class="table table-sm rg-hours-editor w-auto mb-0">
                    <thead><tr><th scope="col">اليوم</th><th scope="col">يفتح</th><th scope="col"></th><th scope="col">يغلق</th></tr></thead>
                    <?php for ($day = 0; $day <= 6; $day++): ?>
                        <tr>
                            <th scope="row" class="fw-normal"><?= day_name($day) ?></th>
                            <td><input class="form-control form-control-sm" type="time" name="open_time[<?= $day ?>]" aria-label="وقت الفتح يوم <?= day_name($day) ?>" value="<?= isset($hours[$day]) ? substr($hours[$day]['open_time'], 0, 5) : '' ?>"></td>
                            <td class="text-muted">إلى</td>
                            <td><input class="form-control form-control-sm" type="time" name="close_time[<?= $day ?>]" aria-label="وقت الإغلاق يوم <?= day_name($day) ?>" value="<?= isset($hours[$day]) ? substr($hours[$day]['close_time'], 0, 5) : '' ?>"></td>
                        </tr>
                    <?php endfor; ?>
                </table>
            </div>
        </fieldset>
    <?php endif; ?>

    <div class="rg-form-actions d-flex flex-wrap align-items-center gap-2">
        <label class="visually-hidden" for="status">الحالة</label>
        <select class="form-select w-auto" id="status" name="status">
            <option value="draft" <?= $v('status', 'draft') == 'draft' ? 'selected' : '' ?>>مسودة (مخفي عن الزوار)</option>
            <option value="published" <?= $v('status') == 'published' ? 'selected' : '' ?>>منشور</option>
            <?php if ($restaurant): ?>
                <option value="hidden" <?= $v('status') == 'hidden' ? 'selected' : '' ?>>مخفي</option>
            <?php endif; ?>
        </select>
        <button class="btn btn-primary" type="submit"><?= $restaurant && $v('place_id') ? 'حفظ التعديلات' : 'حفظ المطعم' ?></button>
        <a class="btn btn-outline-secondary" href="<?= url('/admin/restaurants') ?>">إلغاء</a>
    </div>
</form>
