<?php
/*
 * Home page  ·  URL: /
 * Data: $cuisines [{category_id, category_name}], $top_restaurants [card fields, see page contract],
 *       $occasions [{occasion_id, occasion_name}] (optional)
 */
$occasion_icons = ['عائلة' => '👨‍👩‍👧', 'أصدقاء' => '🎉', 'اجتماع عمل' => '💼', 'مناسبة خاصة' => '💍', 'موعد' => '🕯️', 'وجبة سريعة' => '⚡'];
?>
<section class="rg-hero">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="mb-2">وين ناكل اليوم؟</h1>
            <p class="lead mb-4">ابحث بالمطعم أو بالطبق، أو دعنا نختار لك حسب ميزانيتك ومناسبتك.</p>

            <form class="rg-hero-search mb-3" role="search" method="get" action="<?= url('/search') ?>">
                <label class="visually-hidden" for="hero-q">ابحث عن مطعم أو طبق</label>
                <input class="form-control" type="search" id="hero-q" name="q" placeholder="مثلاً: منسف، بيتزا، مشاوي الريف" required>
                <button class="btn btn-primary btn-icon px-4" type="submit"><?= icon('search') ?>بحث</button>
            </form>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-success btn-icon" href="<?= url('/help-me-choose') ?>"><?= icon('sparkles') ?>ساعدني أختار</a>
                <button class="btn btn-soft btn-icon js-pick" type="button"><?= icon('shuffle') ?>اختر لي عشوائياً</button>
                <button class="btn btn-soft btn-icon js-near-me" type="button"><?= icon('locate') ?>الأقرب إليّ</button>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($cuisines)): ?>
    <section aria-labelledby="cuisines-title">
        <div class="rg-section-title">
            <h2 id="cuisines-title">تصفّح حسب المطبخ</h2>
            <a href="<?= url('/restaurants') ?>">كل المطاعم</a>
        </div>
        <div class="rg-chips scroll">
            <?php foreach ($cuisines as $c): ?>
                <a class="rg-chip" href="<?= url('/restaurants?cuisine[]=' . (int) $c['category_id']) ?>"><?= e($c['category_name']) ?></a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($occasions)): ?>
    <section aria-labelledby="occasions-title">
        <div class="rg-section-title"><h2 id="occasions-title">حسب المناسبة</h2></div>
        <div class="row g-3">
            <?php foreach ($occasions as $o): ?>
                <div class="col-6 col-md-3">
                    <a class="rg-panel d-flex align-items-center gap-3 text-decoration-none text-body mb-0 h-100" href="<?= url('/restaurants?occasion[]=' . (int) $o['occasion_id']) ?>">
                        <span class="fs-2" aria-hidden="true"><?= $occasion_icons[$o['occasion_name']] ?? '🍽️' ?></span>
                        <span class="fw-600"><?= e($o['occasion_name']) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section aria-labelledby="top-title">
    <div class="rg-section-title">
        <h2 id="top-title">الأعلى تقييماً</h2>
        <a href="<?= url('/restaurants?sort=rating') ?>">عرض الكل</a>
    </div>
    <?php if (empty($top_restaurants)): ?>
        <?= empty_state('لا توجد مطاعم منشورة بعد', 'عُد قريباً، نضيف مطاعم جديدة كل أسبوع.', 'store') ?>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($top_restaurants as $r): ?>
                <div class="col-12 col-sm-6 col-lg-3"><?= restaurant_card($r) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="rg-panel mt-4 d-md-flex align-items-center justify-content-between gap-3">
    <div>
        <h2 class="h5 mb-1">محتار؟ جاوب على 4 أسئلة</h2>
        <p class="text-muted mb-md-0">مع مين، الميزانية، نوع الأكل، واحتياجاتك. ونقترح عليك أفضل 3 مطاعم مع السبب.</p>
    </div>
    <a class="btn btn-primary btn-lg flex-shrink-0" href="<?= url('/help-me-choose') ?>">ابدأ الآن</a>
</section>

<?php require __DIR__ . '/partials/pick_modal.php'; ?>
<script type="application/json" id="rg-pick-pool"><?= json_encode(array_values($top_restaurants ?? []), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
