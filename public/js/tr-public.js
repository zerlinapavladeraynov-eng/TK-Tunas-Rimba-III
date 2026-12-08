/* TK Tunas Rimba — perilaku antarmuka publik: sidebar, pengumuman, lightbox */
(function () {
    'use strict';

    var body = document.body;
    var KEY = 'tr-sidebar-collapsed';

    function store(get, value) {
        try {
            if (get) { return window.localStorage.getItem(KEY); }
            window.localStorage.setItem(KEY, value);
        } catch (e) { /* penyimpanan tidak tersedia */ }
        return null;
    }

    /* ---------- Sidebar: collapse / expand & drawer ---------- */
    var toggle = document.getElementById('trSidebarToggle');
    var mobileToggle = document.getElementById('trMobileToggle');
    var overlay = document.getElementById('trSidebarOverlay');
    var isMobile = function () { return window.matchMedia('(max-width: 767.98px)').matches; };

    function setCollapsed(collapsed, persist) {
        body.classList.toggle('tr-collapsed', collapsed);
        if (toggle) {
            toggle.setAttribute('aria-expanded', String(!collapsed));
            var icon = toggle.querySelector('svg, i');
            if (icon && window.lucide) {
                toggle.innerHTML = '<i data-lucide="' + (collapsed ? 'panel-left-open' : 'panel-left-close') + '" class="tr-icon"></i>';
                window.lucide.createIcons();
            }
        }
        if (persist) { store(false, collapsed ? '1' : '0'); }
    }

    var saved = store(true);
    if (saved === '1') { setCollapsed(true, false); }
    else if (saved === null && window.matchMedia('(min-width: 768px) and (max-width: 1199.98px)').matches) {
        setCollapsed(true, false); /* tablet: diperkecil secara default */
    }
    window.addEventListener('load', function () { if (body.classList.contains('tr-collapsed')) { setCollapsed(true, false); } });

    if (toggle) {
        toggle.addEventListener('click', function () { setCollapsed(!body.classList.contains('tr-collapsed'), true); });
    }

    function drawer(open) { body.classList.toggle('tr-drawer-open', open); }
    if (mobileToggle) { mobileToggle.addEventListener('click', function () { drawer(!body.classList.contains('tr-drawer-open')); }); }
    if (overlay) { overlay.addEventListener('click', function () { drawer(false); }); }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { drawer(false); } });
    window.addEventListener('resize', function () { if (!isMobile()) { drawer(false); } });

    /* ---------- Pengumuman: baca selengkapnya ---------- */
    document.querySelectorAll('[data-note-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var note = btn.closest('.tr-note');
            var open = note.classList.toggle('open');
            btn.querySelector('span').textContent = open ? 'Tutup' : 'Baca selengkapnya';
            btn.setAttribute('aria-expanded', String(open));
        });
    });

    /* ---------- Lightbox galeri ---------- */
    var box = document.getElementById('trLightbox');
    if (box) {
        var items = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox]'));
        var img = document.getElementById('trLightboxImg');
        var title = document.getElementById('trLightboxTitle');
        var caption = document.getElementById('trLightboxCaption');
        var index = 0;
        var lastFocus = null;

        var show = function (i) {
            if (!items.length) { return; }
            index = (i + items.length) % items.length;
            var el = items[index];
            img.src = el.dataset.src;
            img.alt = el.dataset.title || '';
            title.textContent = el.dataset.title || '';
            caption.textContent = el.dataset.caption || '';
            box.querySelectorAll('[data-lb="prev"],[data-lb="next"]').forEach(function (b) {
                b.style.display = items.length > 1 ? '' : 'none';
            });
        };
        var open = function (i) {
            lastFocus = document.activeElement;
            show(i);
            box.hidden = false;
            box.classList.add('open');
            body.style.overflow = 'hidden';
            box.querySelector('[data-lb="close"]').focus();
        };
        var close = function () {
            box.classList.remove('open');
            box.hidden = true;
            body.style.overflow = '';
            if (lastFocus) { lastFocus.focus(); }
        };

        items.forEach(function (el, i) { el.addEventListener('click', function () { open(i); }); });
        box.addEventListener('click', function (e) {
            var action = e.target.closest('[data-lb]');
            if (action) {
                var type = action.dataset.lb;
                if (type === 'close') { close(); }
                if (type === 'prev') { show(index - 1); }
                if (type === 'next') { show(index + 1); }
            } else if (e.target === box) { close(); }
        });
        document.addEventListener('keydown', function (e) {
            if (!box.classList.contains('open')) { return; }
            if (e.key === 'Escape') { close(); }
            if (e.key === 'ArrowLeft') { show(index - 1); }
            if (e.key === 'ArrowRight') { show(index + 1); }
        });
    }
})();

/* ---------- Modal Masuk (topbar) ---------- */
(function () {
    'use strict';
    var modal = document.getElementById('trLoginModal');
    if (!modal) { return; }

    var input = document.getElementById('portalInput');
    var google = document.getElementById('trGoogleBtn');
    var register = document.getElementById('trRegisterLink');
    var tabs = modal.querySelectorAll('[data-portal]');
    var lastFocus = null;

    function open() {
        lastFocus = document.activeElement;
        modal.hidden = false;
        modal.classList.add('open');
        document.body.style.overflow = 'hidden';
        var first = document.getElementById('loginEmail');
        if (first) { first.focus(); }
    }
    function close() {
        modal.classList.remove('open');
        modal.hidden = true;
        document.body.style.overflow = '';
        if (lastFocus) { lastFocus.focus(); }
    }
    function select(portal) {
        input.value = portal;
        tabs.forEach(function (t) {
            var on = t.dataset.portal === portal;
            t.classList.toggle('active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        google.href = portal === 'admin' ? google.dataset.urlAdmin : google.dataset.urlOrangTua;
        register.hidden = portal === 'admin';
    }

    document.querySelectorAll('[data-login-open]').forEach(function (b) { b.addEventListener('click', open); });
    modal.querySelectorAll('[data-login-close]').forEach(function (b) { b.addEventListener('click', close); });
    modal.addEventListener('click', function (e) { if (e.target === modal) { close(); } });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) { close(); } });
    tabs.forEach(function (t) { t.addEventListener('click', function () { select(t.dataset.portal); }); });

    var pwd = document.getElementById('loginPassword');
    document.getElementById('trTogglePassword').addEventListener('click', function () {
        var show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        this.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        this.innerHTML = '<i data-lucide="' + (show ? 'eye-off' : 'eye') + '" class="tr-icon"></i>';
        if (window.lucide) { window.lucide.createIcons(); }
    });

    if (modal.dataset.autoOpen === '1') { open(); }
})();


/* ---------- Efek interaktif beranda: reveal, hitung angka, tilt, bar atas ---------- */
(function () {
    'use strict';
    var root = document.documentElement;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Bar atas: bayangan saat di-scroll */
    var bar = document.querySelector('.tr-mobile-bar');
    if (bar) {
        var onScroll = function () { bar.classList.toggle('scrolled', window.scrollY > 8); };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* Reveal saat scroll */
    if ('IntersectionObserver' in window && !reduce) {
        root.classList.add('tr-js');
        var targets = document.querySelectorAll('.tr-content .tr-section-head, .tr-content .tr-stat, .tr-content .tr-card, .tr-content .tr-cta, .tr-content .tr-page-header');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        targets.forEach(function (el) {
            var siblings = el.parentElement ? Array.prototype.indexOf.call(el.parentElement.children, el) : 0;
            el.style.setProperty('--d', Math.min(siblings, 5) * 70 + 'ms');
            el.classList.add('tr-reveal');
            io.observe(el);
        });
    }

    /* Hitung angka statistik */
    var nums = document.querySelectorAll('[data-count]');
    if (nums.length) {
        var fmt = function (n) { return n.toLocaleString('id-ID'); };
        var run = function (el) {
            var end = parseInt(el.dataset.count, 10) || 0;
            if (reduce || end === 0) { el.textContent = fmt(end); return; }
            var start = null, dur = 1300;
            var step = function (t) {
                if (start === null) { start = t; }
                var p = Math.min((t - start) / dur, 1);
                el.textContent = fmt(Math.round(end * (1 - Math.pow(1 - p, 3))));
                if (p < 1) { requestAnimationFrame(step); }
            };
            el.textContent = '0';
            requestAnimationFrame(step);
        };
        if ('IntersectionObserver' in window) {
            var co = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) { if (en.isIntersecting) { run(en.target); co.unobserve(en.target); } });
            }, { threshold: 0.6 });
            nums.forEach(function (n) { co.observe(n); });
        }
    }

    /* Ilustrasi hero mengikuti gerak kursor */
    var tilt = document.querySelector('[data-tilt]');
    if (tilt && !reduce && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        var scope = tilt.closest('.tr-hero') || tilt;
        scope.addEventListener('mousemove', function (e) {
            var r = scope.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            tilt.style.transform = 'rotateY(' + (x * 7).toFixed(2) + 'deg) rotateX(' + (-y * 6).toFixed(2) + 'deg)';
        });
        scope.addEventListener('mouseleave', function () { tilt.style.transform = ''; });
    }
})();
