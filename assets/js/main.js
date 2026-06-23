/* Style Studio — interaksi front-end */
(function () {
    'use strict';

    /* ---- Fallback gambar: tidak pernah broken ---- */
    var PLACEHOLDER = "data:image/svg+xml;charset=utf-8," + encodeURIComponent(
        "<svg xmlns='http://www.w3.org/2000/svg' width='400' height='420'>" +
        "<rect width='100%' height='100%' fill='#eef0f2'/>" +
        "<text x='50%' y='50%' font-family='sans-serif' font-size='20' fill='#9aa3ad' " +
        "text-anchor='middle' dominant-baseline='middle'>Gambar Produk</text></svg>");
    document.addEventListener('error', function (e) {
        var t = e.target;
        if (t && t.tagName === 'IMG' && !t.dataset.fb) {
            t.dataset.fb = '1';
            t.src = PLACEHOLDER;
        }
    }, true);

    /* ---- Preloader full-screen ---- */
    var preloader = document.getElementById('preloader');
    function hidePreloader() { if (preloader) preloader.classList.add('hidden'); }
    function showPreloader() { if (preloader) preloader.classList.remove('hidden'); }
    // Sembunyikan segera setelah DOM siap (tidak menunggu iframe peta/gambar berat).
    document.addEventListener('DOMContentLoaded', function () { setTimeout(hidePreloader, 250); });
    window.addEventListener('load', hidePreloader);
    setTimeout(hidePreloader, 4000); // pengaman
    // Sembunyikan lagi jika halaman dibuka dari cache (tombol back)
    window.addEventListener('pageshow', function (e) { if (e.persisted) hidePreloader(); });

    document.addEventListener('DOMContentLoaded', function () {

        /* ---- Tampilkan loader saat navigasi / submit data ---- */
        document.addEventListener('click', function (e) {
            var a = e.target.closest('a');
            if (!a || e.defaultPrevented) return;
            var href = a.getAttribute('href');
            if (!href || href.charAt(0) === '#' || a.target === '_blank' || a.hasAttribute('download')) return;
            if (href.indexOf('javascript:') === 0 || href.indexOf('mailto:') === 0) return;
            if (a.host && a.host !== location.host) return;
            if (a.classList.contains('wish-btn')) return;
            showPreloader();
        });
        document.addEventListener('submit', function (e) {
            if (!e.defaultPrevented) showPreloader();
        });

        /* ---- Toast auto-dismiss ---- */
        var toast = document.querySelector('.toast-flash');
        if (toast) {
            var close = toast.querySelector('.toast-close');
            if (close) close.addEventListener('click', function () { toast.remove(); });
            setTimeout(function () {
                toast.style.transition = 'opacity .4s, transform .4s';
                toast.style.opacity = '0';
                toast.style.transform = 'translate(-50%,-16px)';
                setTimeout(function () { toast.remove(); }, 400);
            }, 3800);
        }

        /* ---- Hero carousel ---- */
        var hero = document.querySelector('.hero');
        if (hero) {
            var track = hero.querySelector('.hero-track');
            var slides = hero.querySelectorAll('.hero-slide');
            var dots = hero.querySelectorAll('.hero-dot');
            var idx = 0, n = slides.length, timer;
            function go(i) {
                idx = (i + n) % n;
                track.style.transform = 'translateX(-' + (idx * 100) + '%)';
                dots.forEach(function (d, k) { d.classList.toggle('active', k === idx); });
            }
            function start() { timer = setInterval(function () { go(idx + 1); }, 5000); }
            function reset() { clearInterval(timer); start(); }
            dots.forEach(function (d, k) { d.addEventListener('click', function () { go(k); reset(); }); });
            var prev = hero.querySelector('.hero-arrow.prev'), next = hero.querySelector('.hero-arrow.next');
            if (prev) prev.addEventListener('click', function () { go(idx - 1); reset(); });
            if (next) next.addEventListener('click', function () { go(idx + 1); reset(); });
            if (n > 1) start();
        }

        /* ---- Flash sale countdown ---- */
        var cd = document.getElementById('countdown');
        if (cd) {
            var end = new Date();
            // mundur ke akhir hari ini sebagai target
            end.setHours(23, 59, 59, 0);
            var hEl = cd.querySelector('.cd-h'), mEl = cd.querySelector('.cd-m'), sEl = cd.querySelector('.cd-s');
            function tick() {
                var diff = Math.max(0, Math.floor((end - new Date()) / 1000));
                var h = Math.floor(diff / 3600), m = Math.floor((diff % 3600) / 60), s = diff % 60;
                if (hEl) hEl.textContent = String(h).padStart(2, '0');
                if (mEl) mEl.textContent = String(m).padStart(2, '0');
                if (sEl) sEl.textContent = String(s).padStart(2, '0');
            }
            tick(); setInterval(tick, 1000);
        }

        /* ---- Qty stepper ---- */
        document.querySelectorAll('.qty-ctrl').forEach(function (q) {
            var input = q.querySelector('input');
            var min = parseInt(input.getAttribute('min') || '1', 10);
            var max = parseInt(input.getAttribute('max') || '9999', 10);
            q.querySelector('.qminus').addEventListener('click', function () {
                var v = parseInt(input.value || '1', 10); if (v > min) input.value = v - 1;
            });
            q.querySelector('.qplus').addEventListener('click', function () {
                var v = parseInt(input.value || '1', 10); if (v < max) input.value = v + 1;
            });
        });

        /* ---- Option selector (ukuran/warna) ---- */
        document.querySelectorAll('.opt-group').forEach(function (group) {
            group.querySelectorAll('.opt').forEach(function (opt) {
                opt.addEventListener('click', function () {
                    var radio = opt.querySelector('input');
                    if (radio && radio.disabled) return;
                    group.querySelectorAll('.opt').forEach(function (o) { o.classList.remove('checked'); });
                    opt.classList.add('checked');
                    if (radio) radio.checked = true;
                });
            });
        });

        /* ---- Checkout radio cards ---- */
        document.querySelectorAll('.opt-radio').forEach(function (card) {
            card.addEventListener('click', function () {
                var radio = card.querySelector('input[type=radio]');
                if (!radio) return;
                document.querySelectorAll('input[name="' + radio.name + '"]').forEach(function (r) {
                    var c = r.closest('.opt-radio'); if (c) c.classList.remove('sel');
                });
                radio.checked = true;
                card.classList.add('sel');
                card.dispatchEvent(new CustomEvent('co:change', { bubbles: true, detail: radio.value }));
            });
        });

        /* ---- Wishlist toggle (AJAX) ---- */
        document.querySelectorAll('.wish-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault(); e.stopPropagation();
                var id = btn.dataset.id;
                fetch('wishlist.php?ajax=1&id=' + encodeURIComponent(id))
                    .then(function (r) { return r.json(); })
                    .then(function (d) {
                        if (d.login === false) { window.location = 'login.php'; return; }
                        btn.classList.toggle('active', d.active);
                        var ic = btn.querySelector('i');
                        if (ic) ic.className = d.active ? 'bi bi-heart-fill' : 'bi bi-heart';
                        var badge = document.querySelector('.icon-btn[aria-label="Wishlist"] .badge');
                        if (typeof d.count !== 'undefined') {
                            var holder = document.querySelector('.icon-btn[aria-label="Wishlist"]');
                            if (holder) {
                                if (d.count > 0) {
                                    if (!badge) { badge = document.createElement('span'); badge.className = 'badge'; holder.appendChild(badge); }
                                    badge.textContent = d.count;
                                } else if (badge) { badge.remove(); }
                            }
                        }
                    }).catch(function () {});
            });
        });

        /* ---- Back to top ---- */
        var toTop = document.getElementById('toTop');
        if (toTop) {
            window.addEventListener('scroll', function () {
                toTop.classList.toggle('show', window.scrollY > 500);
            });
            toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        }

        /* ---- Toggle password visibility ---- */
        document.querySelectorAll('.toggle-pass').forEach(function (b) {
            b.addEventListener('click', function () {
                var input = b.parentElement.querySelector('input');
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                b.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });

        /* ---- Admin sidebar toggle (mobile) ---- */
        var burger = document.getElementById('burger');
        var side = document.querySelector('.admin-side');
        if (burger && side) {
            burger.addEventListener('click', function () { side.classList.toggle('open'); });
        }
    });

    /* ---- Modal helper global ---- */
    window.openModal = function (id) { var m = document.getElementById(id); if (m) m.classList.add('open'); };
    window.closeModal = function (id) { var m = document.getElementById(id); if (m) m.classList.remove('open'); };
    document.addEventListener('click', function (e) {
        if (e.target.classList && e.target.classList.contains('modal-bg')) e.target.classList.remove('open');
    });
})();
