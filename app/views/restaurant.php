<?php
/*
 * Restaurant page  ·  URL: /restaurant/{id}   (optional ?dish=... highlights a menu item from dish search)
 * Data: $restaurant with
 *   place_id, place_name, phone_number, latitude, longitude, rating, price_range|price_level, is_open,
 *   categories [names], attributes [names] OR amenities {group_name: [names]}, hours {day: {open_time, close_time}},
 *   menu {section: [{meal_name, price, description?, is_available?}]},
 *   optional: area_name, address, description, website, google_maps_url, google_rating, google_rating_count,
 *             review_count, occasions [names], photos [{file_name, is_cover}], is_favorite
 * Optional: $reviews [{review_id, user_id, username, rating, comment, created_at, owner_reply, owner_reply_at}],
 *           $my_review (same shape or null), $similar [card fields]
 */
$r = $restaurant;
$id = (int) $r['place_id'];
$logged_in = isset($_SESSION['user_id']);
$role = $_SESSION['role'] ?? null;
$photos = $r['photos'] ?? [];
usort($photos, fn($a, $b) => ($b['is_cover'] ?? 0) <=> ($a['is_cover'] ?? 0));
$map_link = $r['google_maps_url'] ?? ('https://www.google.com/maps/search/?api=1&query=' . $r['latitude'] . ',' . $r['longitude']);
$today = (int) date('w');
$reviews = $reviews ?? null;      // null = reviews backend not connected yet
$my_review = $my_review ?? null;
$dish = trim($_GET['dish'] ?? '');
$amenities = $r['amenities'] ?? (!empty($r['attributes']) ? ['المميزات' => $r['attributes']] : []);
$group_names = ['accessibility' => 'سهولة الوصول', 'seating' => 'الجلسات', 'services' => 'الخدمات'];
$use_map = true;
?>
<nav aria-label="مسار التنقل" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?= url('/') ?>">الرئيسية</a></li>
        <li class="breadcrumb-item"><a href="<?= url('/restaurants') ?>">المطاعم</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($r['place_name']) ?></li>
    </ol>
</nav>

<!-- gallery -->
<div class="rg-gallery" role="region" aria-label="صور المطعم">
    <?php if ($photos): ?>
        <?php foreach (array_slice($photos, 0, 5) as $i => $p): ?>
            <a href="<?= e(cover_url($p['file_name'])) ?>" target="_blank" rel="noopener">
                <img src="<?= e(cover_url($p['file_name'])) ?>" alt="صورة <?= $i + 1 ?> من <?= e($r['place_name']) ?>"<?= $i ? ' loading="lazy"' : '' ?>>
            </a>
        <?php endforeach; ?>
        <?php for ($i = count($photos); $i < 3; $i++): ?><div class="ph" aria-hidden="true"></div><?php endfor; ?>
    <?php else: ?>
        <div class="ph d-flex align-items-center justify-content-center text-primary-dark"><span class="text-center"><?= icon('image', 'mb-2') ?><br><small>لا توجد صور بعد</small></span></div>
        <div class="ph" aria-hidden="true"></div><div class="ph" aria-hidden="true"></div>
    <?php endif; ?>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- head -->
        <header class="rg-place-head mb-3">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h1 class="mb-0"><?= e($r['place_name']) ?></h1>
                <?= open_badge($r['is_open']) ?>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 text-muted">
                <?= rating_badge($r['rating'], $r['review_count'] ?? null) ?>
                <span aria-hidden="true">·</span><?= price_dots($r['price_level'] ?? $r['price_range']) ?>
                <?php if (!empty($r['categories'])): ?><span aria-hidden="true">·</span><span><?= e(implode('، ', as_list($r['categories']))) ?></span><?php endif; ?>
                <?php if (!empty($r['area_name'])): ?><span aria-hidden="true">·</span><span class="d-inline-flex align-items-center gap-1"><?= icon('pin') ?><?= e($r['area_name']) ?></span><?php endif; ?>
            </div>
            <?php if (!empty($r['address'])): ?><div class="small text-muted mt-1"><?= e($r['address']) ?></div><?php endif; ?>
        </header>

        <div class="rg-actions mb-4">
            <?php if (!empty($r['phone_number'])): ?>
                <a class="btn btn-primary btn-icon" href="tel:<?= e($r['phone_number']) ?>" data-beacon="<?= url('/event/call/' . $id) ?>"><?= icon('phone') ?>اتصال <span dir="ltr"><?= e($r['phone_number']) ?></span></a>
            <?php endif; ?>
            <a class="btn btn-outline-primary btn-icon" href="<?= e($map_link) ?>" target="_blank" rel="noopener" data-beacon="<?= url('/event/map/' . $id) ?>"><?= icon('map') ?>الاتجاهات</a>
            <?php if ($logged_in && $role == 'user'): ?>
                <form method="post" action="<?= url('/favorites/toggle/' . $id) ?>" class="js-fav-form d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-secondary btn-icon fav-inline<?= !empty($r['is_favorite']) ? ' active' : '' ?>" aria-pressed="<?= !empty($r['is_favorite']) ? 'true' : 'false' ?>"><?= icon('heart') ?>المفضلة</button>
                </form>
            <?php endif; ?>
            <button class="btn btn-outline-secondary btn-icon js-share" type="button"><?= icon('share') ?>مشاركة</button>
            <?php if (!empty($r['website'])): ?>
                <a class="btn btn-outline-secondary btn-icon" href="<?= e($r['website']) ?>" target="_blank" rel="noopener"><?= icon('globe') ?>الموقع</a>
            <?php endif; ?>
        </div>

        <?php if (!empty($r['description'])): ?>
            <section class="rg-panel"><h2>عن المطعم</h2><p class="mb-0"><?= nl2br(e($r['description'])) ?></p></section>
        <?php endif; ?>

        <!-- menu -->
        <section class="rg-panel" aria-labelledby="menu-title">
            <h2 id="menu-title">القائمة والأسعار</h2>
            <?php if (empty($r['menu'])): ?>
                <p class="text-muted mb-0">لم تُضف القائمة بعد.</p>
            <?php else: ?>
                <?php if (count($r['menu']) > 1): ?>
                    <div class="rg-chips scroll mb-3" aria-label="أقسام القائمة">
                        <?php $n = 0; foreach ($r['menu'] as $section => $meals): ?>
                            <a class="rg-chip rg-chip-sm" href="#menu-<?= $n++ ?>"><?= e($section) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php $n = 0; foreach ($r['menu'] as $section => $meals): ?>
                    <div class="rg-menu-section" id="menu-<?= $n++ ?>">
                        <h3><?= e($section) ?></h3>
                        <?php foreach ($meals as $meal):
                            $available = $meal['is_available'] ?? true;
                            $hit = $dish !== '' && mb_strpos($meal['meal_name'], $dish) !== false; ?>
                            <div class="rg-menu-item<?= $available ? '' : ' unavailable' ?><?= $hit ? ' highlight' : '' ?>">
                                <span class="name">
                                    <?= e($meal['meal_name']) ?>
                                    <?php if (!$available): ?><small class="text-muted">(غير متوفر حالياً)</small><?php endif; ?>
                                    <?php if (!empty($meal['description'])): ?><br><small class="text-muted"><?= e($meal['description']) ?></small><?php endif; ?>
                                </span>
                                <span class="dots" aria-hidden="true"></span>
                                <span class="price"><?= e(rtrim(rtrim(number_format((float) $meal['price'], 2, '.', ''), '0'), '.')) ?> ₪</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <!-- reviews -->
        <section class="rg-panel" id="reviews" aria-labelledby="reviews-title">
            <h2 id="reviews-title">التقييمات</h2>

            <div class="rg-rating-box mb-3">
                <div class="box">
                    <div class="text-muted small">تقييم زوار دليل المطاعم</div>
                    <div class="big"><?= $r['rating'] ? number_format((float) $r['rating'], 1) : '—' ?> <span class="fs-6 text-muted">/ 5</span></div>
                    <div class="small text-muted"><?= (int) ($r['review_count'] ?? 0) ?> تقييم</div>
                </div>
                <?php if (!empty($r['google_rating'])): ?>
                    <div class="box">
                        <div class="text-muted small d-flex align-items-center gap-1"><?= icon('google') ?>تقييم Google</div>
                        <div class="big"><?= number_format((float) $r['google_rating'], 1) ?> <span class="fs-6 text-muted">/ 5</span></div>
                        <div class="small text-muted"><?= (int) ($r['google_rating_count'] ?? 0) ?> تقييم على خرائط Google</div>
                    </div>
                <?php endif; ?>
            </div>

            <?php flash_alerts(['reviewed' => 'شكراً! تم حفظ تقييمك.', 'review_deleted' => 'تم حذف تقييمك.', 'reported' => 'شكراً، سيراجع المشرف هذا التقييم.']); ?>

            <?php if (!$logged_in): ?>
                <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>سجّل الدخول لتكتب تقييمك.</span>
                    <a class="btn btn-sm btn-primary" href="<?= url('/login') ?>">دخول</a>
                </div>
            <?php elseif ($role == 'user'): ?>
                <?php if ($my_review): ?>
                    <div class="rg-review mine">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div><span class="who">تقييمك</span> <?= stars_text($my_review['rating']) ?></div>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-outline-primary js-edit-review" type="button" data-target="edit-review-box">تعديل</button>
                                <form method="post" action="<?= url('/review/delete/' . (int) $my_review['review_id']) ?>" data-confirm="هل تريد حذف تقييمك؟">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit">حذف</button>
                                </form>
                            </div>
                        </div>
                        <?php if ($my_review['comment']): ?><p class="mb-0 mt-2"><?= nl2br(e($my_review['comment'])) ?></p><?php endif; ?>
                    </div>
                <?php endif; ?>

                <div id="edit-review-box" <?= $my_review ? 'hidden' : '' ?>>
                    <form class="border rounded-3 p-3 mb-3" method="post" action="<?= url('/review/' . ($my_review ? 'edit/' . (int) $my_review['review_id'] : 'add/' . $id)) ?>">
                        <?= csrf_field() ?>
                        <fieldset class="mb-2">
                            <legend class="form-label fs-6 mb-1"><?= $my_review ? 'عدّل تقييمك' : 'قيّم المطعم' ?></legend>
                            <div class="rg-star-input">
                                <?php for ($s = 5; $s >= 1; $s--): ?>
                                    <input type="radio" id="star-<?= $s ?>" name="rating" value="<?= $s ?>" <?= ($my_review['rating'] ?? 0) == $s ? 'checked' : '' ?> required>
                                    <label for="star-<?= $s ?>" title="<?= $s ?> من 5">★<span class="visually-hidden"><?= $s ?> نجوم</span></label>
                                <?php endfor; ?>
                            </div>
                        </fieldset>
                        <div class="mb-2">
                            <label class="form-label" for="comment">تعليقك (اختياري)</label>
                            <textarea class="form-control" id="comment" name="comment" rows="3" maxlength="1000" placeholder="كيف كان الأكل والخدمة؟"><?= e($my_review['comment'] ?? '') ?></textarea>
                            <div class="form-text text-start" id="comment-count"></div>
                        </div>
                        <button class="btn btn-primary" type="submit"><?= $my_review ? 'حفظ التعديل' : 'نشر التقييم' ?></button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if ($reviews === null): ?>
                <p class="text-muted mb-0">لا توجد تقييمات بعد.</p>
            <?php elseif (!$reviews): ?>
                <p class="text-muted mb-0">لا توجد تقييمات بعد. كن أول من يقيّم!</p>
            <?php else: ?>
                <?php foreach ($reviews as $rev): ?>
                    <article class="rg-review">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="who"><?= e($rev['username']) ?></span>
                                <?= stars_text($rev['rating']) ?>
                                <div class="when"><?= e(time_ago($rev['created_at'])) ?></div>
                            </div>
                            <?php if ($logged_in && ($rev['user_id'] ?? 0) != $_SESSION['user_id']): ?>
                                <button class="btn btn-sm btn-link text-muted text-decoration-none btn-icon" type="button" data-bs-toggle="modal" data-bs-target="#rg-report-modal" data-review="<?= (int) $rev['review_id'] ?>"><?= icon('flag') ?>إبلاغ</button>
                            <?php endif; ?>
                        </div>
                        <?php if ($rev['comment']): ?><p class="mb-0 mt-2"><?= nl2br(e($rev['comment'])) ?></p><?php endif; ?>
                        <?php if (!empty($rev['owner_reply'])): ?>
                            <div class="owner-reply"><strong>ردّ صاحب المطعم:</strong> <?= nl2br(e($rev['owner_reply'])) ?></div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>

    <!-- side column -->
    <div class="col-lg-4">
        <section class="rg-panel" aria-labelledby="hours-title">
            <h2 id="hours-title" class="d-flex align-items-center gap-2"><?= icon('clock') ?>ساعات العمل</h2>
            <table class="table table-sm rg-hours mb-0">
                <caption class="visually-hidden">ساعات العمل لكل يوم</caption>
                <?php for ($day = 0; $day <= 6; $day++): $h = $r['hours'][$day] ?? null; ?>
                    <tr class="<?= $day == $today ? 'today' : '' ?>">
                        <th scope="row" class="fw-normal"><?= day_name($day) ?><?= $day == $today ? ' <small>(اليوم)</small>' : '' ?></th>
                        <td class="text-start">
                            <?php if ($h && empty($h['is_closed']) && $h['open_time']): ?>
                                <span dir="ltr"><?= substr($h['open_time'], 0, 5) ?> – <?= substr($h['close_time'], 0, 5) ?></span>
                            <?php else: ?>
                                <span class="text-muted">مغلق</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endfor; ?>
            </table>
        </section>

        <?php if ($amenities): ?>
            <section class="rg-panel" aria-labelledby="amen-title">
                <h2 id="amen-title">المميزات</h2>
                <?php foreach ($amenities as $group => $names): ?>
                    <div class="rg-amenity-group">
                        <?php if (count($amenities) > 1): ?><div class="label"><?= e($group_names[$group] ?? $group) ?></div><?php endif; ?>
                        <div class="rg-chips">
                            <?php foreach ($names as $name): ?>
                                <span class="rg-chip rg-chip-sm static"><?= icon('check') ?><?= e($name) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

        <?php if (!empty($r['occasions'])): ?>
            <section class="rg-panel">
                <h2>مناسب لـ</h2>
                <div class="rg-chips">
                    <?php foreach ($r['occasions'] as $o): ?><span class="rg-chip rg-chip-sm static"><?= e($o) ?></span><?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="rg-panel" aria-labelledby="loc-title">
            <h2 id="loc-title">الموقع</h2>
            <div class="rg-map mb-2" id="rg-place-map" style="height:220px" role="img" aria-label="موقع <?= e($r['place_name']) ?> على الخريطة">
                <a class="rg-map-fallback text-decoration-none" href="<?= e($map_link) ?>" target="_blank" rel="noopener"><span><?= icon('map', 'mb-1') ?><br>افتح في خرائط Google</span></a>
            </div>
        </section>
    </div>
</div>

<?php if (!empty($similar)): ?>
    <section aria-labelledby="similar-title">
        <div class="rg-section-title"><h2 id="similar-title">مطاعم مشابهة</h2></div>
        <div class="row g-3">
            <?php foreach ($similar as $s): ?>
                <div class="col-12 col-sm-6 col-lg-3"><?= restaurant_card($s) ?></div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<!-- phone: call and directions always reachable -->
<div class="rg-sticky-actions">
    <?php if (!empty($r['phone_number'])): ?>
        <a class="btn btn-primary btn-icon" href="tel:<?= e($r['phone_number']) ?>" data-beacon="<?= url('/event/call/' . $id) ?>"><?= icon('phone') ?>اتصال</a>
    <?php endif; ?>
    <a class="btn btn-outline-primary btn-icon" href="<?= e($map_link) ?>" target="_blank" rel="noopener" data-beacon="<?= url('/event/map/' . $id) ?>"><?= icon('map') ?>الاتجاهات</a>
</div>

<!-- report review dialog -->
<?php if ($logged_in): ?>
<div class="modal fade" id="rg-report-modal" tabindex="-1" aria-labelledby="report-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h2 class="modal-title h5" id="report-title">الإبلاغ عن تقييم</h2>
                <button type="button" class="btn-close ms-0 me-auto" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <fieldset>
                    <legend class="form-label fs-6">ما المشكلة؟</legend>
                    <?php foreach (['إساءة أو كلام غير لائق', 'إعلان أو رسائل مزعجة', 'لا علاقة له بالمطعم', 'معلومات كاذبة'] as $i => $reason): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="reason" id="reason-<?= $i ?>" value="<?= e($reason) ?>" <?= $i == 0 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="reason-<?= $i ?>"><?= e($reason) ?></label>
                        </div>
                    <?php endforeach; ?>
                </fieldset>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-danger">إرسال البلاغ</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script type="application/json" id="rg-place-location"><?= json_encode(['lat' => $r['latitude'], 'lng' => $r['longitude'], 'name' => $r['place_name']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
