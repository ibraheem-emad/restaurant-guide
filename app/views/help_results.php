<?php
/*
 * Help me choose results  ·  URL: /help-me-choose/results?occasion=..&price=..&cuisine[]=..&amenity[]=..&open=1&lat=..&lng=..
 * Data: $results  top 3, card fields plus: match (0-100), reasons [short texts], missing [short texts] (optional)
 *       $answers  [short texts describing what the user picked] (optional)
 */
$results = $results ?? [];
$answers = $answers ?? [];
$medals = ['🥇', '🥈', '🥉'];
?>
<div class="rg-wizard" style="max-width: 1100px">
    <div class="text-center mb-4">
        <h1 class="h3">اقتراحاتنا لك</h1>
        <?php if ($answers): ?>
            <div class="rg-chips justify-content-center mt-2" aria-label="اختياراتك">
                <?php foreach ($answers as $a): ?><span class="rg-chip rg-chip-sm static"><?= e($a) ?></span><?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!$results): ?>
        <?= empty_state('لم نجد مطعماً يناسب كل اختياراتك', 'جرّب ميزانية مختلفة أو قلّل الاحتياجات.', 'search', '<a class="btn btn-primary" href="' . url('/help-me-choose') . '">أعد المحاولة</a>') ?>
    <?php else: ?>
        <div class="row g-3 justify-content-center">
            <?php foreach ($results as $i => $r): ?>
                <div class="col-12 col-md-4 d-flex flex-column">
                    <div class="text-center fs-3 mb-1" aria-hidden="true"><?= $medals[$i] ?? '' ?></div>
                    <div class="flex-grow-1"><?= restaurant_card($r) ?></div>
                    <?php if (!empty($r['missing'])): ?>
                        <div class="d-flex flex-wrap gap-1 mt-2">
                            <?php foreach ($r['missing'] as $m): ?><span class="rg-reason warn">✕ <?= e($m) ?></span><?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-center text-muted small mt-4">
            نسبة التطابق تجمع: الاحتياجات، الميزانية، التقييم، هل المطعم مفتوح الآن، والمسافة إذا شاركت موقعك.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a class="btn btn-outline-primary" href="<?= url('/help-me-choose') ?>">غيّر إجاباتي</a>
            <a class="btn btn-soft" href="<?= url('/restaurants') ?>">تصفّح كل المطاعم</a>
        </div>
    <?php endif; ?>
</div>
