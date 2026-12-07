<?php
/*
 * Reported reviews queue  ·  URL: /admin/reports
 * Keep: POST /admin/report-keep/{review_id}   Remove: POST /admin/report-remove/{review_id}
 * Data: $reports [{review_id, place_id, place_name, author, rating, comment, created_at, report_count, reasons [texts], last_reported_at}]
 */
$reports = $reports ?? [];
?>
<div class="rg-page-head">
    <div>
        <h1>التقييمات المُبلّغ عنها</h1>
        <div class="text-muted small">احتفظ بالتقييم إذا كان سليماً، أو احذفه ليُعاد حساب تقييم المطعم.</div>
    </div>
</div>

<?php flash_alerts(['kept' => 'تم الإبقاء على التقييم وإغلاق البلاغات.', 'removed' => 'تم حذف التقييم وتحديث تقييم المطعم.']); ?>

<?php if (!$reports): ?>
    <?= empty_state('لا توجد بلاغات', 'كل شيء نظيف 👌', 'check') ?>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($reports as $rep): $rid = (int) $rep['review_id']; ?>
            <article class="rg-panel mb-0">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                    <div>
                        <span class="fw-600"><?= e($rep['author']) ?></span> على
                        <a href="<?= url('/restaurant/' . (int) $rep['place_id'] . '#reviews') ?>" target="_blank" rel="noopener"><?= e($rep['place_name']) ?></a>
                        <?= stars_text($rep['rating']) ?>
                        <div class="small text-muted"><?= e(time_ago($rep['created_at'])) ?></div>
                    </div>
                    <span class="status-pill align-self-start" style="background:#fde8e8;color:#b91c1c"><?= (int) $rep['report_count'] ?> بلاغ</span>
                </div>
                <blockquote class="border-start border-3 ps-3 mb-2"><?= $rep['comment'] ? nl2br(e($rep['comment'])) : '<span class="text-muted">بدون تعليق</span>' ?></blockquote>
                <div class="d-flex flex-wrap gap-1 mb-3">
                    <?php foreach ($rep['reasons'] ?? [] as $reason): ?><span class="rg-reason warn"><?= e($reason) ?></span><?php endforeach; ?>
                </div>
                <div class="d-flex gap-2">
                    <form method="post" action="<?= url('/admin/report-keep/' . $rid) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-success btn-icon" type="submit"><?= icon('check') ?>إبقاء التقييم</button></form>
                    <form method="post" action="<?= url('/admin/report-remove/' . $rid) ?>" data-confirm="حذف هذا التقييم؟ سيُبلَّغ كاتبه ويُعاد حساب تقييم المطعم."><?= csrf_field() ?><button class="btn btn-sm btn-danger btn-icon" type="submit"><?= icon('trash') ?>حذف التقييم</button></form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
