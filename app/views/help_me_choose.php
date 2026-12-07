<?php
/*
 * Help me choose wizard  ·  URL: /help-me-choose   →  submits GET to /help-me-choose/results
 * Data: $occasions [{occasion_id, occasion_name}], $cuisines [{category_id, category_name}],
 *       $attributes [{attribute_id, attribute_name}]
 * Sends: occasion, price (1|2|3|any), cuisine[], amenity[], open (1), lat, lng
 */
$occasions = $occasions ?? [];
$cuisines = $cuisines ?? [];
$attributes = $attributes ?? [];
$occasion_icons = ['عائلة' => '👨‍👩‍👧', 'أصدقاء' => '🎉', 'اجتماع عمل' => '💼', 'مناسبة خاصة' => '💍', 'موعد' => '🕯️', 'وجبة سريعة' => '⚡', 'وحدي' => '🙂'];
?>
<div class="rg-wizard">
    <div class="text-center mb-4">
        <h1 class="h3">ساعدني أختار</h1>
        <p class="text-muted mb-0">4 أسئلة سريعة، ونقترح عليك أفضل 3 مطاعم مع السبب.</p>
    </div>

    <form id="rg-wizard" class="rg-panel p-3 p-md-4" method="get" action="<?= url('/help-me-choose/results') ?>">
        <div class="d-flex justify-content-between small text-muted mb-1">
            <span class="js-step-text" aria-live="polite">السؤال 1 من 4</span>
        </div>
        <div class="progress mb-4" role="progressbar" aria-label="التقدم في الأسئلة" aria-valuemin="0" aria-valuemax="100" aria-valuenow="25">
            <div class="progress-bar" style="width:25%"></div>
        </div>

        <!-- 1: with whom -->
        <fieldset class="rg-step active" data-required="radio">
            <legend class="visually-hidden">السؤال الأول</legend>
            <h2 class="h4 mb-3">مع مين رايح؟</h2>
            <div class="rg-option-grid">
                <?php foreach ($occasions as $o): $oid = (int) $o['occasion_id']; ?>
                    <div class="rg-option">
                        <input type="radio" name="occasion" id="w-occ-<?= $oid ?>" value="<?= $oid ?>">
                        <label for="w-occ-<?= $oid ?>"><span class="ico" aria-hidden="true"><?= $occasion_icons[$o['occasion_name']] ?? '🍽️' ?></span><?= e($o['occasion_name']) ?></label>
                    </div>
                <?php endforeach; ?>
                <div class="rg-option">
                    <input type="radio" name="occasion" id="w-occ-any" value="">
                    <label for="w-occ-any"><span class="ico" aria-hidden="true">🙂</span>وحدي / غير مهم</label>
                </div>
            </div>
        </fieldset>

        <!-- 2: budget -->
        <fieldset class="rg-step" data-required="radio">
            <legend class="visually-hidden">السؤال الثاني</legend>
            <h2 class="h4 mb-3">كم ميزانيتك للشخص؟</h2>
            <div class="rg-option-grid">
                <?php foreach ([1 => ['💰', 'اقتصادي', 'أقل من 30 ₪'], 2 => ['💰💰', 'متوسط', '30 – 70 ₪'], 3 => ['💰💰💰', 'مرتفع', 'أكثر من 70 ₪'], 'any' => ['🤷', 'غير مهم', 'أي سعر']] as $v => $o): ?>
                    <div class="rg-option">
                        <input type="radio" name="price" id="w-price-<?= $v ?>" value="<?= $v ?>">
                        <label for="w-price-<?= $v ?>"><span class="ico" aria-hidden="true"><?= $o[0] ?></span><?= $o[1] ?><small class="text-muted fw-normal"><?= $o[2] ?></small></label>
                    </div>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <!-- 3: cuisine -->
        <fieldset class="rg-step">
            <legend class="visually-hidden">السؤال الثالث</legend>
            <h2 class="h4 mb-1">شو نفسك تاكل؟</h2>
            <p class="text-muted small mb-3">اختر نوعاً أو أكثر، أو تجاوز السؤال إذا كان أي شيء يناسبك.</p>
            <div class="rg-chips">
                <?php foreach ($cuisines as $c): $cid = (int) $c['category_id']; ?>
                    <input class="btn-check" type="checkbox" name="cuisine[]" id="w-cui-<?= $cid ?>" value="<?= $cid ?>">
                    <label class="rg-chip" for="w-cui-<?= $cid ?>"><?= e($c['category_name']) ?></label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <!-- 4: needs -->
        <fieldset class="rg-step">
            <legend class="visually-hidden">السؤال الرابع</legend>
            <h2 class="h4 mb-1">عندك احتياجات معينة؟</h2>
            <p class="text-muted small mb-3">اختياري. نعطي وزناً أكبر للمطاعم التي توفرها.</p>
            <div class="rg-chips mb-3">
                <input class="btn-check" type="checkbox" name="open" id="w-open" value="1" checked>
                <label class="rg-chip" for="w-open">🕐 مفتوح الآن</label>
                <?php foreach ($attributes as $a): $aid = (int) $a['attribute_id']; ?>
                    <input class="btn-check" type="checkbox" name="amenity[]" id="w-am-<?= $aid ?>" value="<?= $aid ?>">
                    <label class="rg-chip" for="w-am-<?= $aid ?>"><?= e($a['attribute_name']) ?></label>
                <?php endforeach; ?>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="w-near" onchange="if(this.checked&&navigator.geolocation){navigator.geolocation.getCurrentPosition(function(p){document.getElementById('w-lat').value=p.coords.latitude;document.getElementById('w-lng').value=p.coords.longitude;rgToast('تم تحديد موقعك');},function(){document.getElementById('w-near').checked=false;rgToast('لم نتمكن من معرفة موقعك');});}else{document.getElementById('w-lat').value='';document.getElementById('w-lng').value='';}">
                <label class="form-check-label" for="w-near">📍 قريب مني (يستخدم موقعك الحالي)</label>
            </div>
            <input type="hidden" name="lat" id="w-lat">
            <input type="hidden" name="lng" id="w-lng">
        </fieldset>

        <div class="d-flex justify-content-between mt-4 pt-3 border-top">
            <button type="button" class="btn btn-outline-secondary btn-icon js-back" hidden><?= icon('back') ?>رجوع</button>
            <span></span>
            <button type="button" class="btn btn-primary btn-icon js-next">التالي<?= icon('next') ?></button>
            <button type="submit" class="btn btn-success btn-icon js-submit" hidden><?= icon('sparkles') ?>اعرض اقتراحاتي</button>
        </div>
    </form>
</div>
