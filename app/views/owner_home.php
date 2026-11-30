<h1 class="h4 mb-3">لوحة صاحب المطعم</h1>

<?php if (!$restaurants): ?>
    <p class="text-muted">لا يوجد مطعم مرتبط بحسابك بعد.</p>
<?php endif; ?>

<?php foreach ($restaurants as $restaurant): ?>
    <h2 class="h5 mt-4"><?= e($restaurant['place_name']) ?></h2>
    <p><a href="<?= url('/restaurant/' . $restaurant['place_id']) ?>">عرض صفحة المطعم</a></p>

    <h3 class="h6">المشاهدات (آخر 8 أسابيع)</h3>
    <?php if (!$restaurant['events']): ?>
        <p class="text-muted">لا توجد بيانات بعد.</p>
    <?php else: ?>
        <table class="table table-sm w-auto">
            <tr>
                <th>الأسبوع</th>
                <th>المشاهدات</th>
            </tr>
            <?php foreach ($restaurant['events'] as $week): ?>
                <tr>
                    <td>من <span dir="ltr"><?= $week['week_start'] ?></span> إلى <span dir="ltr"><?= $week['week_end'] ?></span></td>
                    <td><?= $week['views'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
<?php endforeach; ?>