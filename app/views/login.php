<?php /* Login  ·  URL: /login   Data: $error */ ?>
<div class="rg-auth">
    <div class="rg-panel">
        <h1 class="h4 mb-1 text-center">أهلاً بعودتك</h1>
        <p class="text-muted text-center mb-4">سجّل الدخول لتحفظ مطاعمك المفضلة وتكتب تقييماتك.</p>

        <?php error_alert($error ?? ''); ?>
        <?php flash_alerts(['registered' => 'تم إنشاء حسابك. سجّل الدخول الآن.', 'reset' => 'تم تغيير كلمة المرور. سجّل الدخول الآن.']); ?>

        <form method="post" action="<?= url('/login') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">البريد الإلكتروني</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email" dir="ltr" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">كلمة المرور</label>
                <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
            </div>

            <button class="btn btn-primary w-100 py-2" type="submit">دخول</button>
        </form>

        <p class="mt-4 mb-0 text-center">
            ليس لديك حساب؟ <a href="<?= url('/register') ?>">أنشئ حساباً</a>
        </p>
    </div>
</div>
