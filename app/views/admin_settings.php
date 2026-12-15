<?php /* Help me choose weights  ·  URL: /admin/settings   Data: $weights {weight_needs, weight_budget, weight_rating, weight_open, weight_distance}, $error */ ?>
<?php
$labels = [
    'weight_needs' => ['الاحتياجات', 'المناسبة والمطبخ والمميزات التي اختارها الزائر'],
    'weight_budget' => ['الميزانية', 'السعر ضمن ميزانية الزائر'],
    'weight_rating' => ['التقييم', 'تقييم الزوار للمطعم'],
    'weight_open' => ['مفتوح الآن', 'المطعم مفتوح وقت البحث'],
    'weight_distance' => ['المسافة', 'فقط عندما يشارك الزائر موقعه'],
];
?>
<div class="rg-page-head">
    <div>
        <h1>أوزان «ساعدني أختار»</h1>
        <div class="text-muted small">كم يؤثر كل جزء في نسبة التطابق. الأجزاء التي لم يسأل عنها الزائر لا تُحسب.</div>
    </div>
</div>

<?php flash_alerts(['saved' => 'تم حفظ الأوزان.']); ?>
<?php error_alert($error ?? ''); ?>

<form class="rg-panel" style="max-width:560px" method="post" action="<?= url('/admin/settings') ?>">
    <?= csrf_field() ?>
    <?php foreach ($labels as $key => $label): ?>
        <div class="row g-2 align-items-center mb-3">
            <div class="col-8">
                <label class="form-label mb-0 fw-600" for="<?= $key ?>"><?= $label[0] ?></label>
                <div class="small text-muted"><?= $label[1] ?></div>
            </div>
            <div class="col-4">
                <input class="form-control" type="number" min="0" max="100" step="1" id="<?= $key ?>" name="<?= $key ?>" value="<?= e((float) $weights[$key]) ?>" dir="ltr" required>
            </div>
        </div>
    <?php endforeach; ?>
    <button class="btn btn-primary" type="submit">حفظ الأوزان</button>
</form>
