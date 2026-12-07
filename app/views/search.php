<?php
/*
 * Dish search  ·  URL: /search?q=منسف
 * Data: $q, $restaurants [card fields] (name matches),
 *       $dishes [{place_id, place_name, meal_name, price, section_name?, area_name?, is_open?, rating?}]
 */
$q = $q ?? trim($_GET['q'] ?? '');
$restaurants = $restaurants ?? [];
$dishes = $dishes ?? [];
$mark = function ($text) use ($q) {
    $safe = e($text);
    if ($q === '') {
        return $safe;
    }
    return preg_replace('/' . preg_quote(e($q), '/') . '/u', '<mark>$0</mark>', $safe);
};
?>
<div class="rg-page-head">
    <h1 class="h3 mb-0">نتائج البحث<?= $q !== '' ? ' عن «' . e($q) . '»' : '' ?></h1>
</div>

<form class="rg-hero-search mb-4" role="search" method="get" action="<?= url('/search') ?>" style="max-width:none; box-shadow:none; border:1px solid var(--rg-line)">
    <label class="visually-hidden" for="search-q">ابحث عن مطعم أو طبق</label>
    <input class="form-control" type="search" id="search-q" name="q" value="<?= e($q) ?>" placeholder="مثلاً: منسف، بيتزا" required>
    <button class="btn btn-primary btn-icon px-4" type="submit"><?= icon('search') ?>بحث</button>
</form>

<?php if ($q === ''): ?>
    <?= empty_state('اكتب اسم مطعم أو طبق', 'مثلاً: منسف، شاورما، كنافة.', 'search') ?>
<?php elseif (!$restaurants && !$dishes): ?>
    <?= empty_state('لم نجد «' . $q . '»', 'تأكد من الإملاء أو جرّب كلمة أعم، مثل «مشاوي» بدل «شيش طاووق».', 'search', '<a class="btn btn-outline-primary" href="' . url('/restaurants') . '">تصفّح كل المطاعم</a>') ?>
<?php else: ?>
    <?php if ($dishes): ?>
        <section aria-labelledby="dishes-title" class="mb-4">
            <h2 class="h5 mb-3" id="dishes-title">🍽️ أين تجد «<?= e($q) ?>»؟ <span class="text-muted fw-normal fs-6">(<?= count($dishes) ?> طبق، الأرخص أولاً)</span></h2>
            <div class="rg-table">
                <?php foreach ($dishes as $d): ?>
                    <a class="rg-dish-row text-decoration-none text-body" href="<?= url('/restaurant/' . (int) $d['place_id'] . '?dish=' . urlencode($q) . '#menu-title') ?>">
                        <div class="min-w-0">
                            <div class="dish"><?= $mark($d['meal_name']) ?></div>
                            <div class="small text-muted">
                                <?= e($d['place_name']) ?>
                                <?php if (!empty($d['area_name'])): ?> · <?= e($d['area_name']) ?><?php endif; ?>
                                <?php if (!empty($d['rating'])): ?> · ★ <?= number_format((float) $d['rating'], 1) ?><?php endif; ?>
                                <?php if (isset($d['is_open'])): ?> · <span class="<?= $d['is_open'] ? 'text-success' : '' ?>"><?= $d['is_open'] ? 'مفتوح الآن' : 'مغلق الآن' ?></span><?php endif; ?>
                            </div>
                        </div>
                        <span class="price"><?= e(rtrim(rtrim(number_format((float) $d['price'], 2, '.', ''), '0'), '.')) ?> ₪</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($restaurants): ?>
        <section aria-labelledby="rest-title">
            <h2 class="h5 mb-3" id="rest-title">مطاعم باسم «<?= e($q) ?>»</h2>
            <div class="row g-3">
                <?php foreach ($restaurants as $r): ?>
                    <div class="col-12 col-sm-6 col-lg-4"><?= restaurant_card($r) ?></div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>
