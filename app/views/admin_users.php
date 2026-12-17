<?php
/* Manage users  ·  URL: /admin/users?q=&role=
 * Data: $error, $users [{user_id, username, email, role, is_blocked, restaurants}], $restaurants [{place_id, place_name}] */
$role_names = ['user' => 'مستخدم', 'owner' => 'صاحب مطعم', 'admin' => 'مدير'];
$q = trim($_GET['q'] ?? '');
$role_filter = $_GET['role'] ?? '';
$shown = array_filter($users, function ($u) use ($q, $role_filter) {
    if ($role_filter && $u['role'] != $role_filter) return false;
    if ($q !== '' && mb_stripos($u['username'] . ' ' . $u['email'], $q) === false) return false;
    return true;
});
?>
<div class="rg-page-head">
    <div>
        <h1>المستخدمون</h1>
        <div class="text-muted small"><?= count($users) ?> حساب</div>
    </div>
</div>

<?php flash_alerts(['saved' => 'تم الحفظ.']); ?>
<?php error_alert($error ?? ''); ?>

<form class="d-flex flex-wrap gap-2 mb-3" method="get" action="<?= url('/admin/users') ?>" role="search">
    <label class="visually-hidden" for="u-q">بحث بالاسم أو البريد</label>
    <input class="form-control form-control-sm" style="max-width:260px" type="search" id="u-q" name="q" value="<?= e($q) ?>" placeholder="بحث بالاسم أو البريد">
    <label class="visually-hidden" for="u-role">الدور</label>
    <select class="form-select form-select-sm w-auto" id="u-role" name="role" onchange="this.form.submit()">
        <option value="">كل الأدوار</option>
        <?php foreach ($role_names as $k => $n): ?><option value="<?= $k ?>" <?= $role_filter == $k ? 'selected' : '' ?>><?= $n ?></option><?php endforeach; ?>
    </select>
    <button class="btn btn-sm btn-outline-secondary" type="submit">بحث</button>
</form>

<div class="rg-table table-responsive mb-4">
    <table class="table align-middle">
        <thead><tr><th scope="col">المستخدم</th><th scope="col">الدور</th><th scope="col">المطعم</th><th scope="col">الحالة</th><th scope="col"><span class="visually-hidden">إجراءات</span></th></tr></thead>
        <tbody>
        <?php if (!$shown): ?><tr><td colspan="5" class="text-muted">لا يوجد مستخدمون بهذا البحث.</td></tr><?php endif; ?>
        <?php foreach ($shown as $user): $uid = (int) $user['user_id']; $me = $uid == ($_SESSION['user_id'] ?? 0); ?>
            <tr>
                <td>
                    <div class="fw-600"><?= e($user['username']) ?><?= $me ? ' <small class="text-muted">(أنت)</small>' : '' ?></div>
                    <div class="small text-muted" dir="ltr" style="text-align:right"><?= e($user['email']) ?></div>
                </td>
                <td>
                    <?php if ($me): ?>
                        <?= $role_names[$user['role']] ?>
                    <?php else: ?>
                        <form class="d-flex gap-1" method="post" action="<?= url('/admin/user-role/' . $uid) ?>">
                            <?= csrf_field() ?>
                            <label class="visually-hidden" for="role-<?= $uid ?>">دور <?= e($user['username']) ?></label>
                            <select class="form-select form-select-sm w-auto" id="role-<?= $uid ?>" name="role">
                                <?php foreach ($role_names as $k => $n): ?><option value="<?= $k ?>" <?= $user['role'] == $k ? 'selected' : '' ?>><?= $n ?></option><?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-outline-primary" type="submit">تغيير</button>
                        </form>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($user['role'] == 'owner'): ?>
                        <form class="d-flex gap-1" method="post" action="<?= url('/admin/link-owner/' . $uid) ?>">
                            <?= csrf_field() ?>
                            <label class="visually-hidden" for="place-<?= $uid ?>">مطعم <?= e($user['username']) ?></label>
                            <select class="form-select form-select-sm w-auto" id="place-<?= $uid ?>" name="place_id">
                                <option value="">— بدون مطعم —</option>
                                <?php foreach ($restaurants as $r): ?>
                                    <option value="<?= (int) $r['place_id'] ?>" <?= $user['place_id'] == $r['place_id'] ? 'selected' : '' ?>><?= e($r['place_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-sm btn-outline-primary" type="submit">ربط</button>
                        </form>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
                <td><?= $user['is_blocked'] ? '<span class="status-pill" style="background:#fde8e8;color:#b91c1c">محظور</span>' : '<span class="status-pill status-published">نشط</span>' ?></td>
                <td class="text-start">
                    <?php if (!$me): ?>
                        <form method="post" action="<?= url('/admin/block-user/' . $uid) ?>"<?= $user['is_blocked'] ? '' : ' data-confirm="حظر ' . e($user['username']) . '؟ لن يتمكن من تسجيل الدخول."' ?>>
                            <?= csrf_field() ?>
                            <?php if ($user['is_blocked']): ?>
                                <button class="btn btn-sm btn-outline-success" type="submit">إلغاء الحظر</button>
                            <?php else: ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">حظر</button>
                            <?php endif; ?>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>