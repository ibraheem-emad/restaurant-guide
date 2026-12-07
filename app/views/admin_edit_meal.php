<?php /* Edit meal  ·  URL: /admin/edit-meal/{id}   Data: $error, $meal {meal_id, place_id, meal_name, price, category_id, is_available?}, $categories */ ?>
<div class="rg-page-head">
    <div>
        <nav aria-label="مسار التنقل"><ol class="breadcrumb small mb-1"><li class="breadcrumb-item"><a href="<?= url('/admin/menu/' . (int) $meal['place_id']) ?>">المنيو</a></li><li class="breadcrumb-item active" aria-current="page">تعديل صنف</li></ol></nav>
        <h1>تعديل: <?= e($meal['meal_name']) ?></h1>
    </div>
</div>

<?php error_alert($error ?? ''); ?>

<form class="rg-panel" style="max-width:560px" method="post" action="<?= url('/admin/edit-meal/' . (int) $meal['meal_id']) ?>">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="meal_name">اسم الصنف</label>
        <input class="form-control" type="text" id="meal_name" name="meal_name" value="<?= e($meal['meal_name']) ?>" required>
    </div>
    <div class="row g-2 mb-3">
        <div class="col-5">
            <label class="form-label" for="price">السعر (₪)</label>
            <input class="form-control" type="text" inputmode="decimal" id="price" name="price" value="<?= e($meal['price']) ?>" dir="ltr" required>
        </div>
        <div class="col-7">
            <label class="form-label" for="category_id">القسم</label>
            <select class="form-select" id="category_id" name="category_id">
                <option value="">بدون قسم</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int) $c['category_id'] ?>" <?= $meal['category_id'] == $c['category_id'] ? 'selected' : '' ?>><?= e($c['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <?php if (array_key_exists('is_available', $meal)): ?>
        <div class="form-check form-switch mb-3">
            <input type="hidden" name="is_available" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="is_available" name="is_available" value="1" <?= $meal['is_available'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_available">متوفر حالياً</label>
        </div>
    <?php endif; ?>
    <button class="btn btn-primary" type="submit">حفظ التعديلات</button>
    <a class="btn btn-outline-secondary" href="<?= url('/admin/menu/' . (int) $meal['place_id']) ?>">إلغاء</a>
</form>
