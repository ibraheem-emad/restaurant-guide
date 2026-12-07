<?php
/*
 * Browse and filter  ·  URL: /restaurants  (GET filters: q, cuisine[], price[], occasion[], amenity[], area, open, sort, page, lat, lng)
 * Data:
 *   $restaurants  list of card fields (see docs/page_contract.md)
 *   $cuisines, $areas, $occasions, $attributes   lookup lists for the filter panel (optional, hidden if missing)
 *   $filters      current filter values (optional, defaults to $_GET)
 *   $total, $page, $pages   paging (optional)
 *   $api_url      JSON endpoint for live filters (optional; without it the page filters the list it already has)
 */
$filters = $filters ?? $_GET;
$sel = function ($key, $value) use ($filters) {
    $list = $filters[$key] ?? [];
    return in_array((string) $value, array_map('strval', (array) $list), true) ? 'checked' : '';
};
$cuisines = $cuisines ?? [];
$areas = $areas ?? [];
$occasions = $occasions ?? [];
$attributes = $attributes ?? [];
$total = $total ?? count($restaurants);
$page = $page ?? 1;
$pages = $pages ?? 1;
$sort = $filters['sort'] ?? 'rating';
$use_map = true; // footer loads Google Maps JS if GOOGLE_MAPS_JS_KEY is set
$sorts = ['rating' => 'الأعلى تقييماً', 'price_asc' => 'الأرخص أولاً', 'price_desc' => 'الأغلى أولاً', 'name' => 'الاسم', 'distance' => 'الأقرب'];
?>
<div class="rg-page-head mb-3">
    <div>
        <h1 class="h3 mb-0">المطاعم</h1>
        <div class="text-muted" id="rg-count" aria-live="polite"><?= (int) $total ?> مطعم</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-soft btn-icon js-pick" type="button"><?= icon('shuffle') ?>اختر لي</button>
        <button class="btn btn-soft btn-icon js-near-me" type="button"><?= icon('locate') ?>الأقرب إليّ</button>
        <button class="btn btn-outline-primary btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#rg-filters-panel" aria-controls="rg-filters-panel"><?= icon('filter') ?>الفلاتر</button>
    </div>
</div>

<div class="row g-4">
    <!-- filters: sidebar on desktop, offcanvas on phone -->
    <div class="col-lg-3">
        <div class="offcanvas-lg offcanvas-end" tabindex="-1" id="rg-filters-panel" aria-labelledby="rg-filters-title">
            <div class="offcanvas-header">
                <h2 class="offcanvas-title h5" id="rg-filters-title">الفلاتر</h2>
                <button type="button" class="btn-close ms-0 me-auto" data-bs-dismiss="offcanvas" data-bs-target="#rg-filters-panel" aria-label="إغلاق"></button>
            </div>
            <div class="offcanvas-body p-lg-0 d-block">
                <form class="rg-filters w-100" id="rg-filter-form" method="get" action="<?= url('/restaurants') ?>"<?= !empty($api_url) ? ' data-api="' . e($api_url) . '"' : '' ?>>
                    <input type="hidden" name="sort" value="<?= e($sort) ?>">

                    <div class="group">
                        <label class="group-title d-block" for="f-q">بحث بالاسم</label>
                        <input class="form-control form-control-sm" type="search" id="f-q" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="اسم المطعم">
                    </div>

                    <div class="group">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="f-open" name="open" value="1" <?= !empty($filters['open']) ? 'checked' : '' ?>>
                            <label class="form-check-label fw-600" for="f-open">مفتوح الآن</label>
                        </div>
                    </div>

                    <fieldset class="group">
                        <legend class="group-title">الميزانية</legend>
                        <div class="rg-chips">
                            <?php foreach ([1 => 'اقتصادي ₪', 2 => 'متوسط ₪₪', 3 => 'مرتفع ₪₪₪'] as $v => $label): ?>
                                <input class="btn-check" type="checkbox" id="f-price-<?= $v ?>" name="price[]" value="<?= $v ?>" <?= $sel('price', $v) ?>>
                                <label class="rg-chip rg-chip-sm" for="f-price-<?= $v ?>"><?= $label ?></label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <?php if ($cuisines): ?>
                        <fieldset class="group">
                            <legend class="group-title">المطبخ</legend>
                            <div class="rg-chips">
                                <?php foreach ($cuisines as $c): ?>
                                    <input class="btn-check" type="checkbox" id="f-cuisine-<?= (int) $c['category_id'] ?>" name="cuisine[]" value="<?= (int) $c['category_id'] ?>" <?= $sel('cuisine', $c['category_id']) ?>>
                                    <label class="rg-chip rg-chip-sm" for="f-cuisine-<?= (int) $c['category_id'] ?>"><?= e($c['category_name']) ?></label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    <?php endif; ?>

                    <?php if ($occasions): ?>
                        <fieldset class="group">
                            <legend class="group-title">المناسبة</legend>
                            <div class="rg-chips">
                                <?php foreach ($occasions as $o): ?>
                                    <input class="btn-check" type="checkbox" id="f-occasion-<?= (int) $o['occasion_id'] ?>" name="occasion[]" value="<?= (int) $o['occasion_id'] ?>" <?= $sel('occasion', $o['occasion_id']) ?>>
                                    <label class="rg-chip rg-chip-sm" for="f-occasion-<?= (int) $o['occasion_id'] ?>"><?= e($o['occasion_name']) ?></label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    <?php endif; ?>

                    <?php if ($areas): ?>
                        <div class="group">
                            <label class="group-title d-block" for="f-area">المنطقة</label>
                            <select class="form-select form-select-sm" id="f-area" name="area">
                                <option value="">كل المناطق</option>
                                <?php foreach ($areas as $a): ?>
                                    <option value="<?= (int) $a['area_id'] ?>" <?= ($filters['area'] ?? '') == $a['area_id'] ? 'selected' : '' ?>><?= e($a['area_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <?php if ($attributes): ?>
                        <fieldset class="group">
                            <legend class="group-title">المميزات</legend>
                            <?php foreach ($attributes as $a): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="f-amenity-<?= (int) $a['attribute_id'] ?>" name="amenity[]" value="<?= (int) $a['attribute_id'] ?>" <?= $sel('amenity', $a['attribute_id']) ?>>
                                    <label class="form-check-label" for="f-amenity-<?= (int) $a['attribute_id'] ?>"><?= e($a['attribute_name']) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </fieldset>
                    <?php endif; ?>

                    <div class="group d-flex gap-2">
                        <button class="btn btn-primary btn-sm flex-grow-1" type="submit" data-bs-dismiss="offcanvas" data-bs-target="#rg-filters-panel">عرض النتائج</button>
                        <button class="btn btn-outline-secondary btn-sm js-reset-filters" type="button">مسح</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="rg-toolbar">
            <div class="rg-chips rg-active-filters" id="rg-active-filters" aria-label="الفلاتر المختارة" hidden></div>
            <div class="d-flex gap-2 align-items-center ms-auto">
                <label class="text-muted small text-nowrap" for="sort-select">ترتيب حسب</label>
                <select class="form-select form-select-sm js-sort" id="sort-select" style="width:auto">
                    <?php foreach ($sorts as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $sort == $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="btn-group rg-view-toggle" role="group" aria-label="طريقة العرض">
                    <button type="button" class="btn btn-sm btn-outline-primary btn-icon js-view active" data-view="grid" aria-pressed="true"><?= icon('grid') ?>قائمة</button>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-icon js-view" data-view="map" aria-pressed="false"><?= icon('map') ?>خريطة</button>
                </div>
            </div>
        </div>

        <div id="rg-results-wrap">
            <div class="row g-3" id="rg-results" aria-live="polite" aria-busy="false">
                <?php foreach ($restaurants as $r): ?>
                    <div class="col-12 col-sm-6 col-xl-4"><?= restaurant_card($r) ?></div>
                <?php endforeach; ?>
            </div>

            <div id="rg-empty" <?= $restaurants ? 'hidden' : '' ?>>
                <?= empty_state('لا توجد مطاعم تطابق اختيارك', 'جرّب إزالة بعض الفلاتر أو اختيار منطقة أخرى.', 'search', '<button class="btn btn-outline-primary js-reset-filters" type="button">مسح كل الفلاتر</button>') ?>
            </div>
            <div id="rg-error" hidden>
                <div class="alert alert-danger d-flex justify-content-between align-items-center" role="alert">
                    <span>حدث خطأ أثناء تحميل النتائج.</span>
                    <button class="btn btn-sm btn-outline-danger" type="button" onclick="location.reload()">إعادة المحاولة</button>
                </div>
            </div>

            <?php if ($pages > 1): ?>
                <nav class="mt-4" aria-label="صفحات النتائج">
                    <ul class="pagination justify-content-center">
                        <?php for ($p = 1; $p <= $pages; $p++):
                            $qs = $_GET; $qs['page'] = $p; ?>
                            <li class="page-item<?= $p == $page ? ' active' : '' ?>">
                                <a class="page-link" href="?<?= e(http_build_query($qs)) ?>"<?= $p == $page ? ' aria-current="page"' : '' ?>><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>

        <div id="rg-map-wrap" hidden>
            <div class="rg-map" id="rg-map" role="region" aria-label="خريطة المطاعم"></div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/pick_modal.php'; ?>
<script type="application/json" id="rg-results-data"><?= json_encode(array_values($restaurants), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
