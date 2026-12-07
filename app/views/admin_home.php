<?php
/*
 * Admin dashboard  ·  URL: /admin
 * Data: $totals {restaurants, users, reviews, reported, drafts?, new_reviews_week?}
 *       $weeks [{week_start, week_end, views}] newest first
 *       $top_restaurants [{place_id, place_name, views}]  (last 7 days)
 *       $latest_reviews [{rating, comment, username, place_name}]
 */
$use_charts = true;
$weeks = $weeks ?? [];
$top_restaurants = $top_restaurants ?? [];
$latest_reviews = $latest_reviews ?? [];
$chron = array_reverse($weeks);
$chart = [
    'type' => 'bar',
    'labels' => array_map(fn($w) => date('d/m', strtotime($w['week_start'])), $chron),
    'datasets' => [['label' => 'مشاهدات صفحات المطاعم', 'data' => array_map(fn($w) => (int) $w['views'], $chron), 'color' => '#c2410c']],
];
?>
<div class="rg-page-head">
    <div>
        <h1>لوحة التحكم</h1>
        <div class="text-muted small">أهلاً <?= e($_SESSION['username']) ?></div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-primary btn-icon" href="<?= url('/admin/add-restaurant') ?>"><?= icon('plus') ?>إضافة مطعم</a>
    </div>
</div>

<?php flash_alerts(['saved' => 'تم حفظ المطعم.']); ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><a class="text-decoration-none text-body" href="<?= url('/admin/restaurants?status=published') ?>"><div class="rg-stat"><span class="ico"><?= icon('store') ?></span><div><div class="label">مطاعم منشورة</div><div class="value"><?= (int) $totals['restaurants'] ?></div></div></div></a></div>
    <div class="col-6 col-xl-3"><a class="text-decoration-none text-body" href="<?= url('/admin/users') ?>"><div class="rg-stat"><span class="ico teal"><?= icon('users') ?></span><div><div class="label">المستخدمون</div><div class="value"><?= (int) $totals['users'] ?></div></div></div></a></div>
    <div class="col-6 col-xl-3"><div class="rg-stat"><span class="ico amber"><?= icon('star') ?></span><div><div class="label">التقييمات</div><div class="value"><?= (int) $totals['reviews'] ?></div><?php if (isset($totals['new_reviews_week'])): ?><div class="small text-success">+<?= (int) $totals['new_reviews_week'] ?> هذا الأسبوع</div><?php endif; ?></div></div></div>
    <div class="col-6 col-xl-3"><a class="text-decoration-none text-body" href="<?= url('/admin/reports') ?>"><div class="rg-stat"><span class="ico red"><?= icon('flag') ?></span><div><div class="label">تقييمات مُبلّغ عنها</div><div class="value"><?= (int) $totals['reported'] ?></div><?php if ($totals['reported'] > 0): ?><div class="small text-danger">بحاجة لمراجعة</div><?php endif; ?></div></div></a></div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="rg-panel h-100">
            <h2 class="h6 mb-3">المشاهدات في كل الموقع (آخر 8 أسابيع)</h2>
            <?php if (!$weeks): ?>
                <p class="text-muted mb-0">لا توجد بيانات بعد.</p>
            <?php else: ?>
                <div class="chart-box"><canvas data-chart="admin-chart" role="img" aria-label="رسم بياني لمشاهدات الموقع الأسبوعية"></canvas></div>
                <script type="application/json" id="admin-chart"><?= json_encode($chart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="rg-panel h-100">
            <h2 class="h6 mb-3">الأكثر مشاهدة هذا الأسبوع</h2>
            <?php if (!$top_restaurants): ?>
                <p class="text-muted mb-0">لا توجد بيانات بعد.</p>
            <?php else: ?>
                <ol class="list-unstyled mb-0">
                    <?php foreach ($top_restaurants as $i => $t): ?>
                        <li class="d-flex align-items-center gap-2 py-2<?= $i ? ' border-top' : '' ?>">
                            <span class="badge rounded-pill text-bg-light border"><?= $i + 1 ?></span>
                            <a class="text-truncate flex-grow-1" href="<?= url('/admin/edit-restaurant/' . (int) $t['place_id']) ?>"><?= e($t['place_name']) ?></a>
                            <span class="text-muted small text-nowrap"><?= (int) $t['views'] ?> مشاهدة</span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12">
        <div class="rg-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 mb-0">أحدث التقييمات</h2>
                <a class="small" href="<?= url('/admin/reports') ?>">التقييمات المُبلّغ عنها</a>
            </div>
            <?php if (!$latest_reviews): ?>
                <p class="text-muted mb-0">لا توجد تقييمات بعد.</p>
            <?php endif; ?>
            <?php foreach ($latest_reviews as $rev): ?>
                <article class="rg-review">
                    <div><span class="who"><?= e($rev['username']) ?></span> على <strong><?= e($rev['place_name']) ?></strong> <?= stars_text($rev['rating']) ?></div>
                    <?php if ($rev['comment']): ?><p class="mb-0 small"><?= e(mb_strimwidth($rev['comment'], 0, 200, '…')) ?></p><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</div>
