<?php
/*
 * Owner dashboard (read only + reply)  ·  URL: /owner   (reply: POST /owner/reply/{review_id} with owner_reply)
 * Data: $restaurants [{place_id, place_name, rating?, review_count?,
 *          events [{week_start, week_end, views, calls?, maps?}]   newest first, last 8 weeks
 *          reviews [{review_id, username, rating, comment, created_at, owner_reply}] (optional)}]
 */
$use_charts = true;
?>
<div class="rg-page-head">
    <div>
        <h1>لوحة صاحب المطعم</h1>
        <div class="text-muted small">تعديل بيانات المطعم يتم عن طريق إدارة الموقع. من هنا ترى الإحصائيات وترد على التقييمات.</div>
    </div>
</div>

<?php flash_alerts(['replied' => 'تم نشر ردّك.']); ?>

<?php if (!$restaurants): ?>
    <?= empty_state('لا يوجد مطعم مرتبط بحسابك بعد', 'تواصل مع إدارة الموقع لربط حسابك بمطعمك.', 'store') ?>
<?php endif; ?>

<?php foreach ($restaurants as $n => $restaurant):
    $events = array_reverse($restaurant['events'] ?? []);   // oldest → newest for the chart
    $sum = fn($k) => array_sum(array_map(fn($w) => (int) ($w[$k] ?? 0), $events));
    $last = end($events) ?: [];
    $has_clicks = isset($events[0]['calls']);
    $chart = [
        'type' => 'line',
        'labels' => array_map(fn($w) => date('d/m', strtotime($w['week_start'])), $events),
        'datasets' => array_values(array_filter([
            ['label' => 'المشاهدات', 'data' => array_map(fn($w) => (int) $w['views'], $events), 'color' => '#c2410c'],
            $has_clicks ? ['label' => 'نقرات الاتصال', 'data' => array_map(fn($w) => (int) $w['calls'], $events), 'color' => '#0f766e'] : null,
            $has_clicks ? ['label' => 'نقرات الخريطة', 'data' => array_map(fn($w) => (int) $w['maps'], $events), 'color' => '#a16207'] : null,
        ])),
    ];
    $reviews = $restaurant['reviews'] ?? null;
?>
    <section class="mb-5" aria-labelledby="own-<?= $n ?>">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h4 mb-0" id="own-<?= $n ?>"><?= e($restaurant['place_name']) ?></h2>
            <a class="btn btn-sm btn-outline-primary btn-icon" href="<?= url('/restaurant/' . (int) $restaurant['place_id']) ?>"><?= icon('eye') ?>عرض صفحة المطعم</a>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6 col-xl-3"><div class="rg-stat"><span class="ico"><?= icon('eye') ?></span><div><div class="label">مشاهدات (8 أسابيع)</div><div class="value"><?= $sum('views') ?></div></div></div></div>
            <div class="col-6 col-xl-3"><div class="rg-stat"><span class="ico"><?= icon('star') ?></span><div><div class="label">التقييم</div><div class="value"><?= !empty($restaurant['rating']) ? number_format((float) $restaurant['rating'], 1) : '—' ?> <small class="fs-6 text-muted">(<?= (int) ($restaurant['review_count'] ?? 0) ?>)</small></div></div></div></div>
        </div>

        <div class="rg-panel">
            <h3 class="h6 mb-3">الأداء الأسبوعي</h3>
            <?php if (!$events): ?>
                <p class="text-muted mb-0">لا توجد بيانات بعد. ستظهر هنا بعد أول زيارة لصفحة مطعمك.</p>
            <?php else: ?>
                <div class="chart-box"><canvas data-chart="owner-chart-<?= $n ?>" role="img" aria-label="رسم بياني للمشاهدات الأسبوعية"></canvas></div>
                <script type="application/json" id="owner-chart-<?= $n ?>"><?= json_encode($chart, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
                <details class="mt-3">
                    <summary class="small text-muted">عرض الأرقام كجدول</summary>
                    <table class="table table-sm mt-2 mb-0">
                        <thead><tr><th>الأسبوع</th><th>المشاهدات</th><?php if ($has_clicks): ?><th>الاتصال</th><th>الخريطة</th><?php endif; ?></tr></thead>
                        <tbody>
                        <?php foreach (array_reverse($events) as $w): ?>
                            <tr>
                                <td><span dir="ltr"><?= e($w['week_start']) ?></span> → <span dir="ltr"><?= e($w['week_end']) ?></span></td>
                                <td><?= (int) $w['views'] ?></td>
                                <?php if ($has_clicks): ?><td><?= (int) $w['calls'] ?></td><td><?= (int) $w['maps'] ?></td><?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </details>
            <?php endif; ?>
        </div>

        <?php if ($reviews !== null): ?>
            <div class="rg-panel">
                <h3 class="h6 mb-2">التقييمات (<?= count($reviews) ?>)</h3>
                <?php if (!$reviews): ?>
                    <p class="text-muted mb-0">لا توجد تقييمات بعد.</p>
                <?php endif; ?>
                <?php foreach ($reviews as $rev): $rid = (int) $rev['review_id']; ?>
                    <article class="rg-review">
                        <div class="d-flex justify-content-between gap-2">
                            <div><span class="who"><?= e($rev['username']) ?></span> <?= stars_text($rev['rating']) ?><div class="when"><?= e(time_ago($rev['created_at'])) ?></div></div>
                            <?php if (empty($rev['owner_reply'])): ?>
                                <button class="btn btn-sm btn-outline-primary btn-icon align-self-start js-reply-toggle" type="button" data-target="reply-<?= $rid ?>"><?= icon('reply') ?>ردّ</button>
                            <?php else: ?>
                                <button class="btn btn-sm btn-link text-decoration-none align-self-start js-reply-toggle" type="button" data-target="reply-<?= $rid ?>">تعديل الرد</button>
                            <?php endif; ?>
                        </div>
                        <?php if ($rev['comment']): ?><p class="mb-0 mt-1"><?= nl2br(e($rev['comment'])) ?></p><?php endif; ?>
                        <?php if (!empty($rev['owner_reply'])): ?>
                            <div class="owner-reply"><strong>ردّك:</strong> <?= nl2br(e($rev['owner_reply'])) ?></div>
                        <?php endif; ?>
                        <form class="mt-2" id="reply-<?= $rid ?>" method="post" action="<?= url('/owner/reply/' . $rid) ?>" hidden>
                            <?= csrf_field() ?>
                            <label class="form-label small" for="reply-text-<?= $rid ?>">ردّك على <?= e($rev['username']) ?> (يظهر للجميع تحت التقييم)</label>
                            <textarea class="form-control mb-2" id="reply-text-<?= $rid ?>" name="owner_reply" rows="2" maxlength="500" required><?= e($rev['owner_reply'] ?? '') ?></textarea>
                            <button class="btn btn-sm btn-primary" type="submit">نشر الرد</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endforeach; ?>
