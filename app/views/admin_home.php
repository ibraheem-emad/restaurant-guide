<h1 class="h4 mb-3">لوحة التحكم</h1>

<p>أهلاً <?= e($_SESSION['username']) ?>، هذه الصفحة للadmin فقط.</p>

<div class="row mb-3">
    <div class="col-6 col-md-3 mb-2">
        <div class="card card-body">
            <div class="text-muted small">مطاعم منشورة</div>
            <div class="fs-4"><?= $totals['restaurants'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card card-body">
            <div class="text-muted small">المستخدمون</div>
            <div class="fs-4"><?= $totals['users'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card card-body">
            <div class="text-muted small">التقييمات</div>
            <div class="fs-4"><?= $totals['reviews'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <div class="card card-body">
            <div class="text-muted small">تقييمات مُبلّغ عنها</div>
            <div class="fs-4"><?= $totals['reported'] ?></div>
        </div>
    </div>
</div>

<?php if (isset($_GET['saved'])): ?>
    <div class="alert alert-success">تم حفظ المطعم.</div>
<?php endif; ?>

<div class="list-group">
    <a class="list-group-item list-group-item-action" href="<?= url('/admin/restaurants') ?>">إدارة المطاعم</a>
    <a class="list-group-item list-group-item-action" href="<?= url('/admin/add-restaurant') ?>">إضافة مطعم</a>
    <a class="list-group-item list-group-item-action" href="<?= url('/admin/categories') ?>">التصنيفات</a>
    <a class="list-group-item list-group-item-action" href="<?= url('/admin/attributes') ?>">المميزات</a>
    <a class="list-group-item list-group-item-action" href="<?= url('/admin/users') ?>">المستخدمون</a>
    <a class="list-group-item list-group-item-action" href="<?= url('/restaurants') ?>">عرض المطاعم</a>
    <a class="list-group-item list-group-item-action" href="<?= url('/admin/areas') ?>">المناطق</a>
    <a class="list-group-item list-group-item-action" href="<?= url('/admin/occasions') ?>">المناسبات</a>
</div>

<h2 class="h5 mt-4">المشاهدات في كل الموقع (آخر 8 أسابيع)</h2>
<?php if (!$weeks): ?>
    <p class="text-muted">لا توجد بيانات بعد.</p>
<?php else: ?>
    <table class="table table-sm w-auto">
        <tr>
            <th>الأسبوع</th>
            <th>المشاهدات</th>
        </tr>
        <?php foreach ($weeks as $week): ?>
            <tr>
                <td>من <span dir="ltr"><?= $week['week_start'] ?></span> إلى <span dir="ltr"><?= $week['week_end'] ?></span></td>
                <td><?= $week['views'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>