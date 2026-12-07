<?php
/*
 * Profile  ·  URL: /profile   (POST /profile/name, POST /profile/password)
 * Data: $user {username, email, role}, $my_reviews [{review_id, place_id, place_name, rating, comment, created_at, status?}],
 *       $error_name, $error_password (optional)
 */
$user = $user ?? ['username' => $_SESSION['username'] ?? '', 'email' => ''];
$my_reviews = $my_reviews ?? [];
?>
<div class="rg-page-head">
    <h1 class="h3 mb-0">ملفي الشخصي</h1>
</div>

<?php flash_alerts(['name_saved' => 'تم حفظ الاسم.', 'password_saved' => 'تم تغيير كلمة المرور.']); ?>

<div class="row g-4">
    <div class="col-lg-5">
        <section class="rg-panel" aria-labelledby="name-title">
            <h2 id="name-title">بياناتي</h2>
            <?php error_alert($error_name ?? ''); ?>
            <form method="post" action="<?= url('/profile/name') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="username">الاسم</label>
                    <input class="form-control" type="text" id="username" name="username" value="<?= e($user['username']) ?>" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">البريد الإلكتروني</label>
                    <input class="form-control" type="email" id="email" value="<?= e($user['email']) ?>" dir="ltr" disabled aria-describedby="email-help">
                    <div class="form-text" id="email-help">لا يمكن تغيير البريد.</div>
                </div>
                <button class="btn btn-primary" type="submit">حفظ الاسم</button>
            </form>
        </section>

        <section class="rg-panel" aria-labelledby="pw-title">
            <h2 id="pw-title">تغيير كلمة المرور</h2>
            <?php error_alert($error_password ?? ''); ?>
            <form method="post" action="<?= url('/profile/password') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="current_password">كلمة المرور الحالية</label>
                    <input class="form-control" type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="new_password">كلمة المرور الجديدة</label>
                    <input class="form-control" type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="8" required>
                    <div class="form-text">8 أحرف على الأقل.</div>
                </div>
                <button class="btn btn-primary" type="submit">تغيير كلمة المرور</button>
            </form>
        </section>
    </div>

    <div class="col-lg-7">
        <section class="rg-panel" aria-labelledby="myrev-title">
            <h2 id="myrev-title">تقييماتي <span class="text-muted fs-6 fw-normal">(<?= count($my_reviews) ?>)</span></h2>
            <?php if (!$my_reviews): ?>
                <p class="text-muted mb-0">لم تكتب أي تقييم بعد. <a href="<?= url('/restaurants') ?>">تصفّح المطاعم</a></p>
            <?php else: ?>
                <?php foreach ($my_reviews as $rev): ?>
                    <article class="rg-review">
                        <div class="d-flex justify-content-between gap-2">
                            <div>
                                <a class="who" href="<?= url('/restaurant/' . (int) $rev['place_id'] . '#reviews') ?>"><?= e($rev['place_name']) ?></a>
                                <?= stars_text($rev['rating']) ?>
                                <div class="when"><?= e(time_ago($rev['created_at'])) ?></div>
                            </div>
                            <?php if (($rev['status'] ?? '') == 'removed'): ?>
                                <span class="status-pill status-hidden align-self-start">حُذف بواسطة المشرف</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($rev['comment']): ?><p class="mb-0 mt-1"><?= nl2br(e($rev['comment'])) ?></p><?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>
</div>
