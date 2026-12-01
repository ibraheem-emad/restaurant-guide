<h1 class="h4 mb-3">المناسبات</h1>

<?php if (isset($_GET['saved'])): ?>
    <div class="alert alert-success">تم الحفظ.</div>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">تم الحذف.</div>
<?php endif; ?>

<?php if ($error != ''): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<table class="table">
    <?php foreach ($occasions as $occasion): ?>
        <tr>
            <td>
                <form class="d-flex" method="post" action="<?= url('/admin/edit-occasion/' . $occasion['occasion_id']) ?>">
                    <?= csrf_field() ?>
                    <input class="form-control form-control-sm me-2" type="text" name="occasion_name" value="<?= e($occasion['occasion_name']) ?>" required>
                    <button class="btn btn-sm btn-outline-primary" type="submit">حفظ</button>
                </form>
            </td>
            <td>
                <form method="post" action="<?= url('/admin/delete-occasion/' . $occasion['occasion_id']) ?>" onsubmit="return confirm('سيتم حذف هذه المناسبة من كل المطاعم. هل أنت متأكد؟')">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" type="submit">حذف</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2 class="h5 mt-4 mb-3">إضافة مناسبة</h2>

<form class="d-flex" method="post" action="<?= url('/admin/occasions') ?>">
    <?= csrf_field() ?>
    <input class="form-control me-2" type="text" name="occasion_name" required>
    <button class="btn btn-primary" type="submit">إضافة</button>
</form>