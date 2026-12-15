<?php
require_once __DIR__ . '/partials/ui.php';

$rg_path = current_path();
$rg_panel = str_starts_with($rg_path, '/admin') || str_starts_with($rg_path, '/owner');
$rg_role = $_SESSION['role'] ?? null;
$rg_logged_in = isset($_SESSION['user_id']);
$rg_body_class = $body_class ?? '';
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#c2410c">
    <title><?= e($title) ?> · دليل المطاعم</title>
    <?php if (!empty($meta_description)): ?>
        <meta name="description" content="<?= e($meta_description) ?>">
    <?php endif; ?>
    <link rel="preload" href="<?= url('/assets/fonts/readex-pro-arabic-400-normal.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= url('/assets/vendor/bootstrap/bootstrap.rtl.min.css') ?>">
    <link rel="stylesheet" href="<?= url('/assets/css/app.css') ?>">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23c2410c'/><text x='16' y='23' font-size='18' text-anchor='middle' fill='white'>د</text></svg>">
</head>
<body class="<?= e($rg_body_class) ?><?= $rg_panel ? ' rg-panel-body' : '' ?>" data-base="<?= e(BASE_URL) ?>" data-csrf="<?= e(csrf_token()) ?>"<?= defined('PREVIEW_PATH') ? ' data-preview="1"' : '' ?>>
<a class="skip-link" href="#main">تخطَّ إلى المحتوى</a>

<nav class="navbar navbar-expand-lg rg-nav" aria-label="القائمة الرئيسية">
    <div class="container<?= $rg_panel ? '-fluid px-3' : '' ?>">
        <?php if ($rg_panel): ?>
            <button class="btn btn-light d-lg-none me-2 js-sidebar-toggle" type="button" aria-label="فتح القائمة الجانبية" aria-controls="rg-sidebar" aria-expanded="false"><?= icon('menu') ?></button>
        <?php endif; ?>

        <a class="navbar-brand" href="<?= url('/') ?>">
            <span class="logo" aria-hidden="true"><?= icon('dish') ?></span>
            دليل المطاعم
        </a>

        <?php if (!$rg_panel): ?>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#rg-main-nav" aria-controls="rg-main-nav" aria-expanded="false" aria-label="فتح القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>
        <?php endif; ?>

        <div class="<?= $rg_panel ? 'd-flex align-items-center ms-auto gap-2' : 'collapse navbar-collapse' ?>" id="rg-main-nav">
            <?php if (!$rg_panel): ?>
                <ul class="navbar-nav me-0 mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item"><a class="nav-link<?= nav_active('/', true) ?>" href="<?= url('/') ?>">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link<?= nav_active('/restaurants') ?>" href="<?= url('/restaurants') ?>">المطاعم</a></li>
                    <li class="nav-item"><a class="nav-link<?= nav_active('/help-me-choose') ?>" href="<?= url('/help-me-choose') ?>">ساعدني أختار</a></li>
                    <?php if ($rg_logged_in && $rg_role == 'user'): ?>
                        <li class="nav-item"><a class="nav-link<?= nav_active('/favorites') ?>" href="<?= url('/favorites') ?>">المفضلة</a></li>
                    <?php endif; ?>
                </ul>

                <form class="d-flex nav-search ms-lg-auto me-lg-3 my-2 my-lg-0" role="search" method="get" action="<?= url('/search') ?>">
                    <label class="visually-hidden" for="nav-q">ابحث عن مطعم أو طبق</label>
                    <input class="form-control form-control-sm" type="search" id="nav-q" name="q" placeholder="مطعم أو طبق، مثل: منسف" value="<?= e($_GET['q'] ?? '') ?>">
                </form>
            <?php endif; ?>

            <div class="d-flex align-items-center gap-2 flex-wrap<?= $rg_panel ? '' : ' pb-2 pb-lg-0' ?>">
                <?php if ($rg_logged_in): ?>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light dropdown-toggle btn-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= icon('user') ?><?= e($_SESSION['username']) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if ($rg_role == 'admin'): ?>
                                <li><a class="dropdown-item" href="<?= url('/admin') ?>">لوحة التحكم</a></li>
                            <?php elseif ($rg_role == 'owner'): ?>
                                <li><a class="dropdown-item" href="<?= url('/owner') ?>">لوحة صاحب المطعم</a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="<?= url('/profile') ?>">ملفي الشخصي</a></li>
                            <?php if ($rg_role == 'user'): ?>
                                <li><a class="dropdown-item" href="<?= url('/favorites') ?>">المفضلة</a></li>
                            <?php endif; ?>
                            <?php if ($rg_panel): ?>
                                <li><a class="dropdown-item" href="<?= url('/') ?>">الموقع العام</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= url('/logout') ?>">تسجيل الخروج</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-primary" href="<?= url('/login') ?>">دخول</a>
                    <a class="btn btn-sm btn-primary" href="<?= url('/register') ?>">حساب جديد</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php if ($rg_panel): ?>
<div class="rg-panel-layout">
    <aside class="rg-sidebar" id="rg-sidebar" aria-label="قائمة لوحة التحكم">
        <?php if ($rg_role == 'owner' || str_starts_with($rg_path, '/owner')): ?>
            <div class="side-title">صاحب المطعم</div>
            <a class="<?= nav_active('/owner', true) ?>" href="<?= url('/owner') ?>"><?= icon('chart') ?>الإحصائيات والتقييمات</a>
            <a href="<?= url('/profile') ?>"><?= icon('user') ?>ملفي الشخصي</a>
            <a href="<?= url('/') ?>"><?= icon('globe') ?>الموقع العام</a>
        <?php else: ?>
            <div class="side-title">عام</div>
            <a class="<?= nav_active('/admin', true) ?>" href="<?= url('/admin') ?>"><?= icon('chart') ?>الرئيسية</a>
            <div class="side-title">المطاعم</div>
            <a class="<?= nav_active('/admin/restaurants') . nav_active('/admin/edit-restaurant') . nav_active('/admin/menu') . nav_active('/admin/photos') ?>" href="<?= url('/admin/restaurants') ?>"><?= icon('store') ?>كل المطاعم</a>
            <a class="<?= nav_active('/admin/add-restaurant') ?>" href="<?= url('/admin/add-restaurant') ?>"><?= icon('plus') ?>إضافة مطعم</a>
            <div class="side-title">المحتوى</div>
            <a class="<?= nav_active('/admin/reports') ?>" href="<?= url('/admin/reports') ?>"><?= icon('flag') ?>التقييمات المُبلّغ عنها
                <?php if (!empty($reported_count)): ?><span class="badge rounded-pill text-bg-danger"><?= (int) $reported_count ?></span><?php endif; ?>
            </a>
            <a class="<?= nav_active('/admin/users') ?>" href="<?= url('/admin/users') ?>"><?= icon('users') ?>المستخدمون</a>
            <a class="<?= nav_active('/admin/settings') ?>" href="<?= url('/admin/settings') ?>"><?= icon('list') ?>أوزان ساعدني أختار</a>
            <div class="side-title">القوائم</div>
            <a class="<?= nav_active('/admin/categories') ?>" href="<?= url('/admin/categories') ?>"><?= icon('tag') ?>المطابخ والتصنيفات</a>
            <a class="<?= nav_active('/admin/areas') ?>" href="<?= url('/admin/areas') ?>"><?= icon('pin') ?>المناطق</a>
            <a class="<?= nav_active('/admin/occasions') ?>" href="<?= url('/admin/occasions') ?>"><?= icon('sparkles') ?>المناسبات</a>
            <a class="<?= nav_active('/admin/attributes') ?>" href="<?= url('/admin/attributes') ?>"><?= icon('check') ?>المميزات</a>
            <div class="side-title">الموقع</div>
            <a href="<?= url('/') ?>"><?= icon('globe') ?>عرض الموقع</a>
        <?php endif; ?>
    </aside>
    <div class="rg-sidebar-backdrop js-sidebar-backdrop"></div>
    <main id="main" class="rg-panel-main" tabindex="-1">
<?php else: ?>
<main id="main" class="container py-4" tabindex="-1">
<?php endif; ?>
