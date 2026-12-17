<?php
/*
 * Shared screen for the 4 lookup lists (cuisines/categories, amenities/attributes, areas, occasions).
 * Expects $lk = [items, key, title, singular, hint, add_url, edit_prefix, delete_prefix, delete_msg, google_label?]
 * Each item: {<key>_id, <key>_name, google_<...>?}
 * When the backend adds the Google column (google_type / google_field), pass 'google_key' and the field shows.
 */
$id_f = $lk['key'] . '_id';
$name_f = $lk['key'] . '_name';
$g = $lk['google_key'] ?? null;
?>
<div class="rg-page-head">
    <div>
        <h1><?= e($lk['title']) ?></h1>
        <div class="text-muted small"><?= e($lk['hint']) ?></div>
    </div>
</div>

<?php flash_alerts(['saved' => 'تم الحفظ.', 'deleted' => 'تم الحذف.']); ?>
<?php error_alert($error ?? ''); ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="rg-table">
            <table class="table align-middle">
                <thead><tr><th scope="col"><?= e($lk['singular']) ?> (<?= count($lk['items']) ?>)</th><th scope="col"><span class="visually-hidden">حذف</span></th></tr></thead>
                <tbody>
                <?php if (!$lk['items']): ?>
                    <tr><td colspan="2" class="text-muted">القائمة فارغة.</td></tr>
                <?php endif; ?>
                <?php foreach ($lk['items'] as $item): $iid = (int) $item[$id_f]; ?>
                    <tr>
                        <td>
                            <form class="d-flex flex-wrap gap-2" method="post" action="<?= url($lk['edit_prefix'] . $iid) ?>">
                                <?= csrf_field() ?>
                                <label class="visually-hidden" for="lk-<?= $iid ?>">اسم <?= e($lk['singular']) ?></label>
                                <input class="form-control form-control-sm flex-grow-1" style="min-width:140px; max-width:260px" type="text" id="lk-<?= $iid ?>" name="<?= $name_f ?>" value="<?= e($item[$name_f]) ?>" required>
                                <?php if ($g): ?>
                                    <label class="visually-hidden" for="lkg-<?= $iid ?>"><?= e($lk['google_label']) ?></label>
                                    <input class="form-control form-control-sm" style="max-width:200px" type="text" id="lkg-<?= $iid ?>" name="<?= $g ?>" value="<?= e($item[$g] ?? '') ?>" dir="ltr" placeholder="<?= e($lk['google_label']) ?>">
                                <?php endif; ?>
                                <button class="btn btn-sm btn-outline-primary" type="submit">حفظ</button>
                            </form>
                        </td>
                        <td class="text-start" style="width:1%">
                            <form method="post" action="<?= url($lk['delete_prefix'] . $iid) ?>" data-confirm="<?= e($lk['delete_msg']) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="حذف <?= e($item[$name_f]) ?>"><?= icon('trash') ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="rg-panel">
            <h2 class="h6">إضافة <?= e($lk['singular']) ?></h2>
            <form method="post" action="<?= url($lk['add_url']) ?>">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label" for="lk-new">الاسم</label>
                    <input class="form-control" type="text" id="lk-new" name="<?= $name_f ?>" required>
                </div>
                <?php if ($g): ?>
                    <div class="mb-2">
                        <label class="form-label" for="lk-new-g"><?= e($lk['google_label']) ?></label>
                        <input class="form-control" type="text" id="lk-new-g" name="<?= $g ?>" dir="ltr">
                        <div class="form-text"><?= e($lk['google_hint'] ?? 'تُستخدم لتعبئة هذا الحقل تلقائياً عند الاستيراد من Google.') ?></div>                    </div>
                <?php endif; ?>
                <button class="btn btn-primary btn-icon" type="submit"><?= icon('plus') ?>إضافة</button>
            </form>
        </div>
    </div>
</div>
