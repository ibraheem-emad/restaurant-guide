<?php /* Register  ·  URL: /register   Data: $error */ ?>
<div class="rg-auth">
    <div class="rg-panel">
        <h1 class="h4 mb-1 text-center">إنشاء حساب</h1>
        <p class="text-muted text-center mb-4">مجاني. احفظ مطاعمك المفضلة وشارك تجربتك.</p>

        <?php error_alert($error ?? ''); ?>

        <form method="post" action="<?= url('/register') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="username">الاسم</label>
                <input class="form-control" type="text" id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="name" maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">البريد الإلكتروني</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" autocomplete="email" dir="ltr" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">كلمة المرور</label>
                <input class="form-control" type="password" id="password" name="password" autocomplete="new-password" minlength="8" aria-describedby="password-help" required>
                <div class="form-text" id="password-help">8 أحرف على الأقل.</div>
            </div>

            <button class="btn btn-primary w-100 py-2" type="submit">إنشاء الحساب</button>
        </form>

        <p class="mt-4 mb-0 text-center">
            لديك حساب؟ <a href="<?= url('/login') ?>">سجّل الدخول</a>
        </p>
    </div>
</div>
