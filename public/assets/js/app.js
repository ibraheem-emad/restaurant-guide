/* =========================================================
   Restaurant Guide - shared JavaScript (F: naim)
   Plain JS, no build step. Every feature checks that its
   elements exist, so one file can load on every page.
   Pages keep working without JS (forms submit normally).
   ========================================================= */
(function () {
    'use strict';

    var BASE = document.body.dataset.base || '';
    var CSRF = document.body.dataset.csrf || '';
    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    function esc(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function toast(text) {
        var el = $('#rg-toast');
        if (!el) return;
        el.textContent = text;
        el.classList.add('show');
        clearTimeout(el._t);
        el._t = setTimeout(function () { el.classList.remove('show'); }, 2600);
    }
    window.rgToast = toast;

    function readJSON(id) {
        var el = document.getElementById(id);
        if (!el) return null;
        try { return JSON.parse(el.textContent); } catch (e) { return null; }
    }

    /* ---------- admin / owner sidebar on small screens ---------- */
    var sideBtn = $('.js-sidebar-toggle');
    if (sideBtn) {
        var side = $('#rg-sidebar');
        var backdrop = $('.js-sidebar-backdrop');
        var setSide = function (open) {
            side.classList.toggle('open', open);
            backdrop.classList.toggle('show', open);
            sideBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        sideBtn.addEventListener('click', function () { setSide(!side.classList.contains('open')); });
        backdrop.addEventListener('click', function () { setSide(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setSide(false); });
    }

    /* ---------- confirm before destructive submits ---------- */
    document.addEventListener('submit', function (e) {
        var msg = e.target.getAttribute('data-confirm');
        if (msg && !window.confirm(msg)) e.preventDefault();
    });

    /* ---------- favorites (heart) ----------
       POST /favorites/toggle/{id} with csrf. If the server answers JSON
       {favorite: true|false} we update in place, otherwise we let the
       form submit normally. */
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.classList.contains('js-fav-form') || e.defaultPrevented) return;
        if (document.body.dataset.preview) { // preview mode: no backend
            e.preventDefault();
            var b = $('button', form);
            var on = !b.classList.contains('active');
            b.classList.toggle('active', on);
            b.setAttribute('aria-pressed', on ? 'true' : 'false');
            toast(on ? 'أُضيف إلى المفضلة' : 'أُزيل من المفضلة');
            return;
        }
        e.preventDefault();
        var btn = $('button', form);
        fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) throw r; return r.json(); })
            .then(function (data) {
                btn.classList.toggle('active', !!data.favorite);
                btn.setAttribute('aria-pressed', data.favorite ? 'true' : 'false');
                toast(data.favorite ? 'أُضيف إلى المفضلة' : 'أُزيل من المفضلة');
            })
            .catch(function () { form.submit(); });
    });

    /* ---------- share / copy link ---------- */
    $$('.js-share').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = btn.dataset.url || location.href;
            if (navigator.share) {
                navigator.share({ title: document.title, url: url }).catch(function () {});
            } else if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(function () { toast('تم نسخ الرابط'); });
            }
        });
    });

    /* ---------- event beacons (call / map clicks) ---------- */
    $$('[data-beacon]').forEach(function (a) {
        a.addEventListener('click', function () {
            if (!navigator.sendBeacon) return;
            var fd = new FormData();
            fd.append('csrf', CSRF);
            navigator.sendBeacon(a.dataset.beacon, fd);
        });
    });

    /* =========================================================
       Results: live filters, sort, paging, map, near me, pick for me
       Two modes:
       - API mode (form has data-api): GET {api}?{filters} returns JSON
         { total, page, pages, restaurants: [ ...card fields... ] }
       - Local mode (no data-api): filters the list embedded in
         #rg-results-data. Used by the preview and as a fallback.
       ========================================================= */
    var filterForm = $('#rg-filter-form');
    var resultsGrid = $('#rg-results');
    var allRestaurants = readJSON('rg-results-data') || [];
    var currentList = allRestaurants.slice();
    var userPos = null;

    var PRICE_TEXT = { 1: 'اقتصادي', 2: 'متوسط', 3: 'مرتفع' };
    function priceNum(r) {
        var v = r.price_level != null ? r.price_level : r.price_range;
        return { low: 1, medium: 2, high: 3 }[v] || parseInt(v, 10) || 0;
    }

    function cardHTML(r) {
        var p = priceNum(r);
        var cats = Array.isArray(r.categories) ? r.categories.join('، ') : (r.categories || '');
        var cover = r.cover ? (/^(https?:|data:|\/)/.test(r.cover) ? r.cover : BASE + '/uploads/' + r.cover) : '';
        var rating = (r.rating && parseFloat(r.rating) > 0)
            ? '<span class="rg-rating"><span class="star" aria-hidden="true">★</span>' + parseFloat(r.rating).toFixed(1) +
              '<span class="visually-hidden"> من 5</span>' + (r.review_count != null ? ' <span class="count">(' + parseInt(r.review_count, 10) + ')</span>' : '') + '</span>'
            : '<span class="text-muted small">لا تقييمات بعد</span>';
        var price = p ? '<span class="rg-price" title="' + PRICE_TEXT[p] + '"><span aria-hidden="true">' + '₪'.repeat(p) +
            '<span class="off">' + '₪'.repeat(3 - p) + '</span></span><span class="visually-hidden">' + PRICE_TEXT[p] + '</span></span>' : '';
        var dist = (r.distance_km != null) ? '<span class="meta">· ' + Number(r.distance_km).toFixed(1) + ' كم</span>' : '';
        var area = r.area_name ? '<span class="text-muted" aria-hidden="true">·</span><span class="meta">' + esc(r.area_name) + '</span>' : '';
        var open = r.is_open != null ? '<span class="position-absolute" style="top:.6rem; inset-inline-start:.6rem"><span class="badge rounded-pill ' +
            (r.is_open ? 'badge-open">مفتوح الآن' : 'badge-closed">مغلق الآن') + '</span></span>' : '';
        return '<div class="col-12 col-sm-6 col-xl-4"><article class="rg-card" data-id="' + r.place_id + '">' +
            '<div class="cover">' + (cover ? '<img src="' + esc(cover) + '" alt="صورة ' + esc(r.place_name) + '" loading="lazy">'
                : '<span class="placeholder-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 15h18M5 15a7 7 0 0 1 14 0M12 6V4M2 19h20"/></svg></span>') + open + '</div>' +
            '<div class="body"><h3 class="title"><a href="' + BASE + '/restaurant/' + r.place_id + '">' + esc(r.place_name) + '</a></h3>' +
            '<div class="meta">' + esc(cats) + '</div>' +
            '<div class="d-flex flex-wrap align-items-center gap-2 mt-auto">' + rating + '<span class="text-muted" aria-hidden="true">·</span>' + price + area + dist + '</div>' +
            '</div></article></div>';
    }

    function skeletons(n) {
        var s = '';
        for (var i = 0; i < n; i++) {
            s += '<div class="col-12 col-sm-6 col-xl-4"><div class="rg-card loading" aria-hidden="true"><div class="cover"></div><div class="body">' +
                '<div class="line w-75"></div><div class="line w-50"></div><div class="line w-25 mt-2"></div></div></div></div>';
        }
        return s;
    }

    function haversine(a, b) {
        var R = 6371, toRad = function (d) { return d * Math.PI / 180; };
        var dLat = toRad(b.lat - a.lat), dLng = toRad(b.lng - a.lng);
        var h = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(toRad(a.lat)) * Math.cos(toRad(b.lat)) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
        return 2 * R * Math.asin(Math.sqrt(h));
    }

    function formValues() {
        var fd = new FormData(filterForm);
        var v = { cuisine: [], price: [], occasion: [], amenity: [], area: '', open: false, sort: 'rating', q: '' };
        fd.forEach(function (val, key) {
            var k = key.replace('[]', '');
            if (Array.isArray(v[k])) v[k].push(String(val));
            else if (k === 'open') v.open = true;
            else v[k] = String(val);
        });
        return v;
    }

    function filterLocal(v) {
        var list = allRestaurants.filter(function (r) {
            if (v.q && (r.place_name + ' ' + (r.categories || '')).indexOf(v.q) === -1) return false;
            if (v.cuisine.length && !(r.category_ids || []).some(function (id) { return v.cuisine.indexOf(String(id)) > -1; })) return false;
            if (v.price.length && v.price.indexOf(String(priceNum(r))) === -1) return false;
            if (v.occasion.length && !v.occasion.every(function (id) { return (r.occasion_ids || []).map(String).indexOf(id) > -1; })) return false;
            if (v.amenity.length && !v.amenity.every(function (id) { return (r.attribute_ids || []).map(String).indexOf(id) > -1; })) return false;
            if (v.area && String(r.area_id) !== v.area) return false;
            if (v.open && !r.is_open) return false;
            return true;
        }).map(function (r) {
            var c = Object.assign({}, r);
            if (userPos && r.latitude) c.distance_km = haversine(userPos, { lat: +r.latitude, lng: +r.longitude });
            return c;
        });
        var sorters = {
            rating: function (a, b) { return (b.rating || 0) - (a.rating || 0); },
            price_asc: function (a, b) { return priceNum(a) - priceNum(b); },
            price_desc: function (a, b) { return priceNum(b) - priceNum(a); },
            name: function (a, b) { return a.place_name.localeCompare(b.place_name, 'ar'); },
            distance: function (a, b) { return (a.distance_km || 9999) - (b.distance_km || 9999); }
        };
        list.sort(sorters[v.sort] || sorters.rating);
        return list;
    }

    function renderResults(list, total) {
        currentList = list;
        var count = $('#rg-count');
        if (count) count.textContent = total + ' مطعم';
        var empty = $('#rg-empty');
        if (!list.length) {
            resultsGrid.innerHTML = '';
            if (empty) empty.hidden = false;
        } else {
            if (empty) empty.hidden = true;
            resultsGrid.innerHTML = list.map(cardHTML).join('');
        }
        resultsGrid.setAttribute('aria-busy', 'false');
        var paging = document.querySelector('nav[aria-label="صفحات النتائج"]');
        if (paging && filterForm && filterForm.dataset.api) paging.hidden = true;
        updateActiveChips();
        if (window.rgMap) drawMarkers(list);
    }

    function updateActiveChips() {
        var box = $('#rg-active-filters');
        if (!box) return;
        var chips = [];
        $$('input:checked', filterForm).forEach(function (input) {
            if (input.type === 'radio' && input.name === 'sort') return;
            var label = filterForm.querySelector('label[for="' + input.id + '"]');
            if (label) chips.push('<button type="button" class="rg-chip rg-chip-sm" data-clear="' + input.id + '">' + esc(label.textContent.trim()) + ' ✕</button>');
        });
        var area = $('select[name="area"]', filterForm);
        if (area && area.value) chips.push('<button type="button" class="rg-chip rg-chip-sm" data-clear="' + area.id + '">' + esc(area.options[area.selectedIndex].text) + ' ✕</button>');
        box.innerHTML = chips.join('');
        box.hidden = !chips.length;
    }

    var reqId = 0;
    function applyFilters() {
        var v = formValues();
        var params = new URLSearchParams(new FormData(filterForm));
        if (userPos) { params.set('lat', userPos.lat); params.set('lng', userPos.lng); }
        history.replaceState(null, '', location.pathname + (params.toString() ? '?' + params : ''));

        var api = filterForm.dataset.api;
        if (!api) { var list = filterLocal(v); renderResults(list, list.length); return; }

        var my = ++reqId;
        resultsGrid.setAttribute('aria-busy', 'true');
        resultsGrid.innerHTML = skeletons(6);
        fetch(api + '?' + params, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { if (!r.ok) throw r; return r.json(); })
            .then(function (data) { if (my === reqId) renderResults(data.restaurants || [], data.total || 0); })
            .catch(function () {
                if (my !== reqId) return;
                resultsGrid.innerHTML = '';
                var err = $('#rg-error'); if (err) err.hidden = false;
            });
    }

    if (filterForm && resultsGrid) {
        var debounce;
        filterForm.addEventListener('change', function () { clearTimeout(debounce); debounce = setTimeout(applyFilters, 150); });
        filterForm.addEventListener('submit', function (e) { e.preventDefault(); applyFilters(); });
        var q = $('input[name="q"]', filterForm);
        if (q) q.addEventListener('input', function () { clearTimeout(debounce); debounce = setTimeout(applyFilters, 300); });

        document.addEventListener('click', function (e) {
            var clear = e.target.closest('[data-clear]');
            if (clear) {
                var el = document.getElementById(clear.dataset.clear);
                if (el.tagName === 'SELECT') el.value = ''; else el.checked = false;
                applyFilters();
            }
            if (e.target.closest('.js-reset-filters')) {
                filterForm.reset();
                $$('input[type=checkbox]', filterForm).forEach(function (c) { c.checked = false; });
                applyFilters();
            }
        });
        // sort select lives outside the form on small screens
        $$('.js-sort').forEach(function (s) {
            s.addEventListener('change', function () {
                var hidden = $('input[name="sort"]', filterForm);
                hidden.value = s.value;
                applyFilters();
            });
        });
        if (allRestaurants.length && !filterForm.dataset.api) updateActiveChips();
    }

    /* near me */
    $$('.js-near-me').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (!navigator.geolocation) { toast('المتصفح لا يدعم تحديد الموقع'); return; }
            btn.disabled = true;
            var old = btn.innerHTML;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جارٍ تحديد موقعك';
            navigator.geolocation.getCurrentPosition(function (pos) {
                userPos = { lat: pos.coords.latitude, lng: pos.coords.longitude };
                btn.disabled = false; btn.innerHTML = old; btn.classList.add('active');
                if (filterForm) {
                    $('input[name="sort"]', filterForm).value = 'distance';
                    $$('.js-sort').forEach(function (s) { s.value = 'distance'; });
                    applyFilters();
                } else {
                    location.href = BASE + '/restaurants?sort=distance&lat=' + userPos.lat + '&lng=' + userPos.lng;
                }
                toast('رتّبنا النتائج حسب الأقرب إليك');
            }, function () {
                btn.disabled = false; btn.innerHTML = old;
                toast('لم نتمكن من معرفة موقعك. اسمح للموقع بالوصول إلى الموقع الجغرافي.');
            }, { timeout: 10000 });
        });
    });

    /* grid / map toggle */
    $$('.js-view').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var mode = btn.dataset.view;
            $$('.js-view').forEach(function (b) { b.classList.toggle('active', b === btn); b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
            $('#rg-results-wrap').hidden = mode === 'map';
            $('#rg-map-wrap').hidden = mode !== 'map';
            if (mode === 'map') initMapIfReady();
        });
    });

    /* Google Maps (loaded only when GOOGLE_MAPS_JS_KEY is set) */
    var markers = [];
    function drawMarkers(list) {
        if (!window.google || !window.rgMap) return;
        markers.forEach(function (m) { m.setMap(null); });
        markers = [];
        var bounds = new google.maps.LatLngBounds();
        var info = window.rgInfo || (window.rgInfo = new google.maps.InfoWindow());
        list.forEach(function (r) {
            if (!r.latitude) return;
            var pos = { lat: +r.latitude, lng: +r.longitude };
            var m = new google.maps.Marker({ position: pos, map: window.rgMap, title: r.place_name });
            m.addListener('click', function () {
                info.setContent('<div class="rg-map-info"><strong>' + esc(r.place_name) + '</strong>' +
                    (r.rating ? '★ ' + parseFloat(r.rating).toFixed(1) + ' · ' : '') + (PRICE_TEXT[priceNum(r)] || '') +
                    '<br><a href="' + BASE + '/restaurant/' + r.place_id + '">عرض المطعم</a></div>');
                info.open(window.rgMap, m);
            });
            markers.push(m);
            bounds.extend(pos);
        });
        if (markers.length) window.rgMap.fitBounds(bounds, 60);
        if (markers.length === 1) window.rgMap.setZoom(15);
    }
    function initMapIfReady() {
        var el = $('#rg-map');
        if (!el) return;
        if (!window.google || !google.maps) {
            el.innerHTML = '<div class="rg-map-fallback"><div><strong>الخريطة غير متاحة الآن</strong><br>أضف مفتاح Google Maps JavaScript في config.php (GOOGLE_MAPS_JS_KEY) لعرض المطاعم على الخريطة.</div></div>';
            return;
        }
        if (!window.rgMap) {
            window.rgMap = new google.maps.Map(el, { center: { lat: 31.95, lng: 35.2 }, zoom: 9, mapTypeControl: false, streetViewControl: false });
        }
        drawMarkers(currentList);
    }
    window.rgInitMap = function () {
        var single = readJSON('rg-place-location');
        if (single && $('#rg-place-map')) {
            var pos = { lat: +single.lat, lng: +single.lng };
            var map = new google.maps.Map($('#rg-place-map'), { center: pos, zoom: 15, mapTypeControl: false, streetViewControl: false });
            new google.maps.Marker({ position: pos, map: map, title: single.name });
        }
        if ($('#rg-map-wrap') && !$('#rg-map-wrap').hidden) initMapIfReady();
    };

    /* pick for me: random restaurant from the results now on screen */
    $$('.js-pick').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var pool = currentList.length ? currentList : (readJSON('rg-pick-pool') || []);
            var modalEl = $('#rg-pick-modal');
            if (!pool.length || !modalEl) { toast('لا توجد مطاعم في النتائج الحالية'); return; }
            var body = $('.js-pick-body', modalEl);
            var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
            // short "spin" through names, then settle
            var spins = 0, pick;
            var timer = setInterval(function () {
                pick = pool[Math.floor(Math.random() * pool.length)];
                body.innerHTML = '<div class="text-center py-4 fs-4 fw-600">' + esc(pick.place_name) + '</div>';
                if (++spins > 8) {
                    clearInterval(timer);
                    body.innerHTML = '<div class="row justify-content-center">' + cardHTML(pick).replace('col-12 col-sm-6 col-xl-4', 'col-12') + '</div>';
                    $('.js-pick-go', modalEl).href = BASE + '/restaurant/' + pick.place_id;
                }
            }, 90);
        });
    });

    /* =========================================================
       Help me choose wizard
       ========================================================= */
    var wizard = $('#rg-wizard');
    if (wizard) {
        var steps = $$('.rg-step', wizard);
        var bar = $('.progress-bar', wizard);
        var stepText = $('.js-step-text', wizard);
        var backBtn = $('.js-back', wizard);
        var nextBtn = $('.js-next', wizard);
        var submitBtn = $('.js-submit', wizard);
        var idx = 0;
        var show = function (i) {
            idx = i;
            steps.forEach(function (s, n) { s.classList.toggle('active', n === i); });
            var pct = Math.round(((i + 1) / steps.length) * 100);
            bar.style.width = pct + '%';
            bar.parentElement.setAttribute('aria-valuenow', pct);
            stepText.textContent = 'السؤال ' + (i + 1) + ' من ' + steps.length;
            backBtn.hidden = i === 0;
            nextBtn.hidden = i === steps.length - 1;
            submitBtn.hidden = i !== steps.length - 1;
            var h = $('h2', steps[i]); if (h) { h.setAttribute('tabindex', '-1'); h.focus({ preventScroll: true }); }
        };
        var valid = function () {
            var s = steps[idx];
            if (s.dataset.required === 'radio' && !$('input:checked', s)) {
                toast('اختر إجابة للمتابعة');
                return false;
            }
            return true;
        };
        nextBtn.addEventListener('click', function () { if (valid()) show(idx + 1); });
        backBtn.addEventListener('click', function () { show(idx - 1); });
        // single-choice steps move on by themselves
        steps.forEach(function (s, n) {
            if (s.dataset.required !== 'radio') return;
            $$('input[type=radio]', s).forEach(function (r) {
                r.addEventListener('change', function () { if (n < steps.length - 1) setTimeout(function () { show(n + 1); }, 220); });
            });
        });
        wizard.addEventListener('submit', function (e) {
            if (!valid()) { e.preventDefault(); return; }
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> نبحث لك';
        });
        show(0);
    }

    /* =========================================================
       Reviews: edit my review, report dialog
       ========================================================= */
    $$('.js-edit-review').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var box = document.getElementById(btn.dataset.target);
            box.hidden = !box.hidden;
            if (!box.hidden) { var t = $('textarea', box); if (t) t.focus(); }
        });
    });
    var reportModal = $('#rg-report-modal');
    if (reportModal) {
        reportModal.addEventListener('show.bs.modal', function (e) {
            var id = e.relatedTarget.dataset.review;
            $('form', reportModal).action = BASE + '/review/report/' + id;
        });
    }
    $$('.js-reply-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var f = document.getElementById(btn.dataset.target);
            f.hidden = !f.hidden;
            if (!f.hidden) $('textarea', f).focus();
        });
    });
    $$('textarea[maxlength]').forEach(function (t) {
        var counter = document.getElementById(t.id + '-count');
        if (!counter) return;
        var upd = function () { counter.textContent = t.value.length + ' / ' + t.maxLength; };
        t.addEventListener('input', upd); upd();
    });

    /* =========================================================
       Charts (owner and admin dashboards)
       <canvas data-chart="id-of-json"> with JSON:
       { type, labels, datasets:[{label, data, color}] }
       ========================================================= */
    if (window.Chart) {
        Chart.defaults.font.family = '"Readex Pro", system-ui, sans-serif';
        Chart.defaults.color = '#5b6470';
        Chart.defaults.plugins.legend.rtl = true;
        Chart.defaults.plugins.tooltip.rtl = true;
        $$('canvas[data-chart]').forEach(function (canvas) {
            var cfg = readJSON(canvas.dataset.chart);
            if (!cfg) return;
            new Chart(canvas, {
                type: cfg.type || 'line',
                data: {
                    labels: cfg.labels,
                    datasets: cfg.datasets.map(function (d) {
                        return {
                            label: d.label, data: d.data, borderColor: d.color, backgroundColor: d.fill || d.color,
                            tension: .35, borderWidth: 2, pointRadius: 3, fill: false, borderRadius: 6, maxBarThickness: 36
                        };
                    })
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } },
                    scales: { x: { reverse: true, grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#efe8e0' } } }
                }
            });
        });
    }

    /* =========================================================
       Admin: Google import search
       GET {data-api}?q=... returns { matches: [{ google_place_id, name, address, already_imported, place_id? }] }
       ========================================================= */
    var importForm = $('#rg-import-form');
    if (importForm) {
        var out = $('#rg-import-results');
        importForm.addEventListener('submit', function (e) {
            var api = importForm.dataset.api;
            var mock = readJSON('rg-import-mock');
            if (!api && !mock) return; // normal GET submit
            e.preventDefault();
            var q = $('input[name=q]', importForm).value.trim();
            if (!q) { toast('اكتب اسم المطعم والمدينة أو الصق رابطاً'); return; }
            out.innerHTML = '<div class="rg-state"><div class="spinner-border text-primary mb-2" role="status"></div><div>نبحث في خرائط Google…</div></div>';
            var done = function (data) {
                var m = data.matches || [];
                if (!m.length) { out.innerHTML = '<div class="rg-state"><h2>لم نجد نتائج</h2><p>جرّب كتابة الاسم بطريقة أخرى أو أضف اسم المدينة.</p></div>'; return; }
                out.innerHTML = '<p class="text-muted">اختر المطعم الصحيح (' + m.length + ' نتائج):</p><div class="d-grid gap-2">' + m.map(function (x) {
                    var action = x.already_imported
                        ? '<a class="btn btn-outline-secondary btn-sm" href="' + BASE + '/admin/edit-restaurant/' + x.place_id + '">موجود مسبقاً · تعديل</a>'
                        : '<form method="post" action="' + BASE + '/admin/import"><input type="hidden" name="csrf" value="' + esc(CSRF) + '"><input type="hidden" name="google_place_id" value="' + esc(x.google_place_id) + '"><button class="btn btn-primary btn-sm js-import-btn" type="submit">استيراد</button></form>';
                    return '<div class="rg-match' + (x.already_imported ? ' already' : '') + '"><span class="pin">📍</span><div class="flex-grow-1 min-w-0"><div class="fw-600">' + esc(x.name) +
                        '</div><div class="text-muted small text-truncate">' + esc(x.address) + '</div></div>' + action + '</div>';
                }).join('') + '</div>';
            };
            if (!api) { setTimeout(function () { done(mock); }, 500); return; }
            fetch(api + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { if (!r.ok) throw r; return r.json(); })
                .then(done)
                .catch(function () { out.innerHTML = '<div class="alert alert-danger">تعذّر الاتصال بخرائط Google. حاول مرة أخرى.</div>'; });
        });
        document.addEventListener('submit', function (e) {
            var b = e.target.querySelector('.js-import-btn');
            if (b) { b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جارٍ الاستيراد'; }
        });
    }

    /* bulk import: select all + counter */
    var bulk = $('#rg-bulk-form');
    if (bulk) {
        var boxes = $$('input[name="google_place_ids[]"]', bulk);
        var counter = $('.js-bulk-count', bulk);
        var btnImport = $('.js-bulk-submit', bulk);
        var upd = function () {
            var n = boxes.filter(function (b) { return b.checked; }).length;
            counter.textContent = n;
            btnImport.disabled = n === 0;
            boxes.forEach(function (b) { b.closest('tr').classList.toggle('selected', b.checked); });
        };
        var all = $('.js-select-all', bulk);
        if (all) all.addEventListener('change', function () { boxes.forEach(function (b) { if (!b.disabled) b.checked = all.checked; }); upd(); });
        boxes.forEach(function (b) { b.addEventListener('change', upd); });
        upd();
    }

    /* =========================================================
       Admin: menu bulk paste preview
       Each line: price, item, section   (any order; the number is the price)
       ========================================================= */
    var paste = $('#bulk_lines');
    if (paste) {
        var preview = $('#rg-bulk-preview');
        var render = function () {
            var rows = [], bad = 0;
            paste.value.split(/\n/).forEach(function (line) {
                line = line.trim();
                if (!line) return;
                var parts = line.split(/[,،]/).map(function (p) { return p.trim(); }).filter(Boolean);
                var priceIdx = parts.findIndex(function (p) { return /^\d+(\.\d+)?$/.test(p.replace(/[٠-٩]/g, function (d) { return '٠١٢٣٤٥٦٧٨٩'.indexOf(d); })); });
                if (priceIdx === -1 || parts.length < 2) { bad++; rows.push('<tr class="table-danger"><td colspan="3">' + esc(line) + ' <small>(لا يوجد سعر)</small></td></tr>'); return; }
                var price = parts.splice(priceIdx, 1)[0];
                rows.push('<tr><td>' + esc(parts[0]) + '</td><td>' + esc(parts[1] || 'أخرى') + '</td><td>' + esc(price) + ' ₪</td></tr>');
            });
            preview.innerHTML = rows.length ? '<table class="table table-sm mb-0"><thead><tr><th>الصنف</th><th>القسم</th><th>السعر</th></tr></thead><tbody>' + rows.join('') + '</tbody></table>' +
                (bad ? '<div class="text-danger small mt-1">' + bad + ' سطر بدون سعر سيتم تجاهله</div>' : '') : '<div class="text-muted small">ستظهر المعاينة هنا.</div>';
        };
        paste.addEventListener('input', render);
        render();
    }

    /* "from Google" badge disappears once the admin edits that field */
    $$('[data-from-google]').forEach(function (input) {
        input.addEventListener('input', function () {
            var b = document.querySelector('.js-g-badge[data-for="' + input.id + '"]');
            if (b) b.hidden = true;
        }, { once: true });
    });

    /* photo upload preview */
    var photoInput = $('#photo');
    if (photoInput) {
        photoInput.addEventListener('change', function () {
            var f = photoInput.files[0], prev = $('#rg-photo-preview');
            if (!f || !prev) return;
            if (f.size > 2 * 1024 * 1024) { toast('الصورة أكبر من 2 ميغابايت'); photoInput.value = ''; prev.innerHTML = ''; return; }
            prev.innerHTML = '<img src="' + URL.createObjectURL(f) + '" alt="معاينة الصورة" class="rounded border" style="max-height:160px">';
        });
    }
})();
