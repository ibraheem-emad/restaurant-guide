<?php
/*
 * My favorites  ·  URL: /favorites   (toggle: POST /favorites/toggle/{id}, answers JSON {favorite: bool} when Accept: application/json)
 * Data: $restaurants [card fields, is_favorite = true]
 */
$restaurants = $restaurants ?? [];
?>
<div class="rg-page-head">
    <div>
        <h1 class="h3 mb-0">المفضلة</h1>
        <div class="text-muted"><?= count($restaurants) ?> مطعم محفوظ</div>
    </div>
</div>

<?php if (!$restaurants): ?>
    <?= empty_state('لم تحفظ أي مطعم بعد', 'اضغط على القلب في بطاقة أي مطعم ليظهر هنا.', 'heart', '<a class="btn btn-primary" href="' . url('/restaurants') . '">تصفّح المطاعم</a>') ?>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($restaurants as $r): $r['is_favorite'] = true; ?>
            <div class="col-12 col-sm-6 col-lg-4"><?= restaurant_card($r) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
