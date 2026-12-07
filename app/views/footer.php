<?php $rg_panel = $rg_panel ?? false; ?>
</main>
<?php if ($rg_panel): ?>
</div>
<?php else: ?>
<footer class="rg-footer">
    <div class="container py-4">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
                <strong class="text-primary-dark">دليل المطاعم</strong>
                <div>اعثر على المطعم المناسب لميزانيتك ومناسبتك.</div>
            </div>
            <div class="col-md-6 text-md-start">
                <a href="<?= url('/restaurants') ?>">المطاعم</a>
                <span aria-hidden="true"> · </span>
                <a href="<?= url('/help-me-choose') ?>">ساعدني أختار</a>
                <span aria-hidden="true"> · </span>
                <span>بيانات الأماكن من خرائط Google</span>
            </div>
        </div>
    </div>
</footer>
<?php endif; ?>

<div class="rg-toast" id="rg-toast" role="status" aria-live="polite"></div>

<script src="<?= url('/assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<?php if (!empty($use_charts)): ?>
<script src="<?= url('/assets/vendor/chartjs/chart.umd.min.js') ?>"></script>
<?php endif; ?>
<script src="<?= url('/assets/js/app.js') ?>"></script>
<?php if (!empty($use_map) && defined('GOOGLE_MAPS_JS_KEY') && GOOGLE_MAPS_JS_KEY != ''): ?>
<script async src="https://maps.googleapis.com/maps/api/js?key=<?= e(GOOGLE_MAPS_JS_KEY) ?>&language=ar&region=PS&callback=rgInitMap"></script>
<?php endif; ?>
</body>
</html>
