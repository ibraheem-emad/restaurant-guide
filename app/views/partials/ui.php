<?php
/*
 * Small view helpers for the templates (F: naim).
 * No SQL here. Only turns data the controller already passed into HTML.
 */

if (!function_exists('icon')) {

function icon($name, $class = '')
{
    $paths = [
        'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
        'heart'    => '<path d="M12 20s-7-4.4-9.2-8.6C1.3 8.3 3.1 4.5 6.7 4.5c2 0 3.4 1.1 5.3 3 1.9-1.9 3.3-3 5.3-3 3.6 0 5.4 3.8 3.9 6.9C19 15.6 12 20 12 20z"/>',
        'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
        'map'      => '<path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2-6-2z"/><path d="M9 4v14M15 6v14"/>',
        'pin'      => '<path d="M12 21s-7-6.1-7-11.5A7 7 0 0 1 19 9.5C19 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'filter'   => '<path d="M4 5h16l-6 8v6l-4-2v-4z"/>',
        'grid'     => '<rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/>',
        'shuffle'  => '<path d="M16 4h4v4M4 20 20 4M20 16v4h-4M15 15l5 5M4 4l5 5"/>',
        'sparkles' => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>',
        'home'     => '<path d="m3 11 9-7 9 7"/><path d="M5 10v10h14V10"/>',
        'store'    => '<path d="M4 9h16l-1-5H5z"/><path d="M5 9v11h14V9M9 20v-6h6v6"/>',
        'users'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>',
        'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'tag'      => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="7.5" r="1.5"/>',
        'chart'    => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
        'flag'     => '<path d="M5 21V4M5 4h11l-2 4 2 4H5"/>',
        'upload'   => '<path d="M12 16V4M7 9l5-5 5 5M4 20h16"/>',
        'download' => '<path d="M12 4v12M7 11l5 5 5-5M4 20h16"/>',
        'image'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 17-5-5-9 8"/>',
        'menu'     => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'book'     => '<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 19V5"/>',
        'logout'   => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'edit'     => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
        'trash'    => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/>',
        'check'    => '<path d="m5 12 5 5 9-10"/>',
        'x'        => '<path d="M6 6l12 12M18 6 6 18"/>',
        'up'       => '<path d="m6 15 6-6 6 6"/>',
        'down'     => '<path d="m6 9 6 6 6-6"/>',
        'back'     => '<path d="m9 6 6 6-6 6"/>',
        'next'     => '<path d="m15 6-6 6 6 6"/>',
        'locate'   => '<circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="8"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2"/>',
        'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'google'   => '<path d="M20 12.2c0-.6-.1-1.2-.2-1.7H12v3.3h4.5a3.9 3.9 0 0 1-1.7 2.5v2h2.7c1.6-1.4 2.5-3.6 2.5-6.1z"/><path d="M12 20c2.3 0 4.2-.8 5.5-2.1l-2.7-2a5 5 0 0 1-7.5-2.6H4.5v2.1A8 8 0 0 0 12 20z"/>',
        'dish'     => '<path d="M3 15h18M5 15a7 7 0 0 1 14 0M12 6V4M2 19h20"/>',
        'reply'    => '<path d="M10 8 5 12l5 4M5 12h9a5 5 0 0 1 5 5v1"/>',
        'eye'      => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'refresh'  => '<path d="M20 11a8 8 0 0 0-14.6-4.5L4 8M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16M20 20v-4h-4"/>',
        'link'     => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
        'share'    => '<circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.2 10.8 7.6-4.4M8.2 13.2l7.6 4.4"/>',
        'list'     => '<path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/>',
    ];

    $d = $paths[$name] ?? $paths['star'];

    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
}

/* Accepts the current 'low' / 'medium' / 'high' or the planned price_level 1..3 */
function price_level_num($value)
{
    $map = ['low' => 1, 'medium' => 2, 'high' => 3];
    if (isset($map[$value])) {
        return $map[$value];
    }
    $n = (int) $value;
    return ($n >= 1 && $n <= 3) ? $n : 0;
}

function price_dots($value)
{
    $n = price_level_num($value);
    if ($n == 0) {
        return '';
    }
    $labels = [1 => 'اقتصادي', 2 => 'متوسط', 3 => 'مرتفع'];

    return '<span class="rg-price" title="' . $labels[$n] . '"><span aria-hidden="true">'
        . str_repeat('₪', $n) . '<span class="off">' . str_repeat('₪', 3 - $n) . '</span></span>'
        . '<span class="visually-hidden">' . $labels[$n] . '</span></span>';
}

function price_text($value)
{
    $labels = [1 => 'اقتصادي', 2 => 'متوسط', 3 => 'مرتفع'];
    return $labels[price_level_num($value)] ?? '';
}

function rating_badge($rating, $count = null)
{
    if ($rating === null || $rating === '' || (float) $rating == 0) {
        return '<span class="text-muted small">لا تقييمات بعد</span>';
    }
    $html = '<span class="rg-rating"><span class="star" aria-hidden="true">★</span>'
        . number_format((float) $rating, 1)
        . '<span class="visually-hidden"> من 5</span>';
    if ($count !== null) {
        $html .= ' <span class="count">(' . (int) $count . ')</span>';
    }
    return $html . '</span>';
}

function stars_text($rating)
{
    $n = max(0, min(5, (int) round((float) $rating)));
    return '<span class="stars" aria-label="' . $n . ' من 5 نجوم">' . str_repeat('★', $n) . '<span style="color:#d6d0c8">' . str_repeat('★', 5 - $n) . '</span></span>';
}

function open_badge($is_open)
{
    return $is_open
        ? '<span class="badge rounded-pill badge-open">مفتوح الآن</span>'
        : '<span class="badge rounded-pill badge-closed">مغلق الآن</span>';
}

/* Cover image URL: a full URL, a file in public/uploads, or null */
function cover_url($file)
{
    if (!$file) {
        return null;
    }
    if (preg_match('#^https?://#', $file) || str_starts_with($file, 'data:') || str_starts_with($file, '/')) {
        return $file;
    }
    return url('/uploads/' . $file);
}

function as_list($value)
{
    if (is_array($value)) {
        return $value;
    }
    if ($value === null || $value === '') {
        return [];
    }
    return array_map('trim', preg_split('/[،,]/u', $value));
}

/* Current path without BASE_URL, for active links */
function current_path()
{
    if (defined('PREVIEW_PATH')) {
        return PREVIEW_PATH;   // preview.php pretends to be the real URL
    }
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = substr($path, strlen(BASE_URL));
    return rtrim($path, '/') ?: '/';
}

function nav_active($prefix, $exact = false)
{
    $path = current_path();
    $hit = $exact ? $path == $prefix : str_starts_with($path, $prefix);
    return $hit ? ' active" aria-current="page' : '';
}

function time_ago($datetime)
{
    if (!$datetime) {
        return '';
    }
    $diff = time() - strtotime($datetime);
    if ($diff < 3600) {
        return 'قبل ' . max(1, (int) ($diff / 60)) . ' دقيقة';
    }
    if ($diff < 86400) {
        return 'قبل ' . (int) ($diff / 3600) . ' ساعة';
    }
    if ($diff < 86400 * 30) {
        return 'قبل ' . (int) ($diff / 86400) . ' يوم';
    }
    return date('Y-m-d', strtotime($datetime));
}

function flash_alerts($messages)
{
    foreach ($messages as $key => $text) {
        if (isset($_GET[$key])) {
            echo '<div class="alert alert-success d-flex align-items-center gap-2" role="status">' . icon('check', 'flex-shrink-0') . '<span>' . e($text) . '</span></div>';
        }
    }
}

function error_alert($error)
{
    if (isset($error) && $error != '') {
        echo '<div class="alert alert-danger" role="alert">' . e($error) . '</div>';
    }
}

/*
 * One restaurant card. Used on home, results, favorites, help me choose and similar.
 * $r keys (see docs/page_contract.md): place_id, place_name, categories, rating,
 * review_count?, price_range|price_level, is_open, area_name?, cover?, distance_km?,
 * is_favorite?, match?, reasons?
 */
function restaurant_card($r, $options = [])
{
    $id = (int) $r['place_id'];
    $cover = cover_url($r['cover'] ?? null);
    $price = $r['price_level'] ?? ($r['price_range'] ?? null);
    $logged_in = isset($_SESSION['user_id']);
    ob_start(); ?>
    <article class="rg-card" data-id="<?= $id ?>">
        <div class="cover">
            <?php if ($cover): ?>
                <img src="<?= e($cover) ?>" alt="صورة <?= e($r['place_name']) ?>" loading="lazy">
            <?php else: ?>
                <span class="placeholder-icon"><?= icon('dish') ?></span>
            <?php endif; ?>
            <?php if (isset($r['is_open'])): ?>
                <span class="badge-open-wrap position-absolute" style="top:.6rem; inset-inline-start:.6rem"><?= open_badge($r['is_open']) ?></span>
            <?php endif; ?>
            <?php if (isset($r['match'])): ?>
                <span class="match">تطابق <?= (int) $r['match'] ?>%</span>
            <?php elseif ($logged_in && empty($options['no_fav'])): ?>
                <form method="post" action="<?= url('/favorites/toggle/' . $id) ?>" class="js-fav-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="fav-btn<?= !empty($r['is_favorite']) ? ' active' : '' ?>" aria-pressed="<?= !empty($r['is_favorite']) ? 'true' : 'false' ?>" aria-label="حفظ <?= e($r['place_name']) ?> في المفضلة"><?= icon('heart') ?></button>
                </form>
            <?php endif; ?>
        </div>
        <div class="body">
            <h3 class="title"><a href="<?= url('/restaurant/' . $id) ?>"><?= e($r['place_name']) ?></a></h3>
            <div class="meta"><?= e(implode('، ', as_list($r['categories'] ?? ''))) ?></div>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-auto">
                <?= rating_badge($r['rating'] ?? null, $r['review_count'] ?? null) ?>
                <span class="text-muted" aria-hidden="true">·</span>
                <?= price_dots($price) ?>
                <?php if (!empty($r['area_name'])): ?>
                    <span class="text-muted" aria-hidden="true">·</span>
                    <span class="meta d-inline-flex align-items-center gap-1"><?= icon('pin', 'flex-shrink-0') ?><?= e($r['area_name']) ?></span>
                <?php endif; ?>
                <?php if (isset($r['distance_km']) && $r['distance_km'] !== null): ?>
                    <span class="meta">· <?= number_format((float) $r['distance_km'], 1) ?> كم</span>
                <?php endif; ?>
            </div>
            <?php if (!empty($r['reasons'])): ?>
                <div class="d-flex flex-wrap gap-1 mt-2">
                    <?php foreach ($r['reasons'] as $reason): ?>
                        <span class="rg-reason"><?= icon('check') ?><?= e($reason) ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

function empty_state($title, $text = '', $icon = 'search', $action = '')
{
    return '<div class="rg-state">' . icon($icon) . '<h2>' . e($title) . '</h2>'
        . ($text ? '<p class="mb-3">' . e($text) . '</p>' : '') . $action . '</div>';
}

}
