/* ============================================================
   PORTFOLIO.JS — data (nama, role, sertifikat) datang dari database
   lewat atribut data-* / <script type="application/json"> di Blade.
   ============================================================ */
(function () {
    'use strict';

    var $ = function (id) { return document.getElementById(id); };
    var all = function (sel) { return [].slice.call(document.querySelectorAll(sel)); };
    var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    /* ---------- 1. nama huruf per huruf (dari data-first / data-last) ---------- */
    (function () {
        var n = $('name');
        if (!n) return;
        var first = n.dataset.first || '', last = n.dataset.last || '';
        var full = n.textContent.trim();
        if (!first) return;
        n.textContent = '';
        var d = 0;
        function letters(txt, parent, grad) {
            var chars = txt.split('');
            chars.forEach(function (ch, k) {
                var s = document.createElement('span');
                s.textContent = ch === ' ' ? '\u00a0' : ch;
                s.style.animationDelay = (.25 + d++ * .07) + 's';
                if (grad) { s.style.setProperty('--n', k); s.style.setProperty('--t', chars.length); }
                parent.appendChild(s);
            });
        }
        n.setAttribute('aria-label', full);
        letters(first, n, false);
        if (last) {
            n.appendChild(document.createElement('br'));
            var em = document.createElement('em');
            letters(last, em, true);
            n.appendChild(em);
        }
    })();

    /* ---------- 2. efek mengetik (role dari tabel profiles.roles) ---------- */
    (function () {
        var el = $('typed');
        if (!el) return;
        var w = [];
        try { w = JSON.parse(el.dataset.roles || '[]'); } catch (e) { }
        if (!w.length) w = ['Developer'];
        var i = 0, j = 0, del = false;
        function t() {
            var s = w[i];
            el.textContent = s.slice(0, j);
            if (!del && j === s.length) { del = true; return setTimeout(t, 1400); }
            if (del && j === 0) { del = false; i = (i + 1) % w.length; }
            j += del ? -1 : 1;
            setTimeout(t, del ? 45 : 90);
        }
        t();
    })();

    /* ---------- 3. glow kursor (hanya mouse) ---------- */
    (function () {
        var g = $('glow');
        if (!g || !finePointer) return;
        addEventListener('pointermove', function (e) {
            g.style.left = e.clientX + 'px';
            g.style.top = e.clientY + 'px';
        }, { passive: true });
    })();

    /* ---------- 4. reveal saat scroll ---------- */
    var io = new IntersectionObserver(function (es) {
        es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
    }, { threshold: .15 });
    all('.rv').forEach(function (el, k) {
        el.style.transitionDelay = (k % 3) * .12 + 's';
        io.observe(el);
    });

    /* ---------- 5. judul h2 muncul kata per kata ---------- */
    (function () {
        function word(t, i) {
            var w = document.createElement('span'), s = document.createElement('span');
            w.className = 'w'; s.textContent = t; s.style.setProperty('--i', i);
            w.appendChild(s); return w;
        }
        all('h2').forEach(function (h) {
            var i = 0;
            [].slice.call(h.childNodes).forEach(function (n) {
                if (n.nodeType === 3) {
                    var f = document.createDocumentFragment();
                    n.textContent.split(/(\s+)/).forEach(function (t) {
                        if (!t) return;
                        if (/^\s+$/.test(t)) { f.appendChild(document.createTextNode(' ')); return; }
                        f.appendChild(word(t, i++));
                    });
                    h.replaceChild(f, n);
                } else {
                    var w = word('', i++);
                    w.firstChild.appendChild(n.cloneNode(true));
                    h.replaceChild(w, n);
                }
            });
        });
    })();

    /* ---------- 6. navbar pill + scrollspy ---------- */
    (function () {
        var links = all('nav a'), pill = $('pill');
        if (!links.length || !pill) return;
        var current = links[0];
        function mv(a) {
            if (!a) return;
            pill.style.left = a.offsetLeft + 'px';
            pill.style.width = a.offsetWidth + 'px';
        }
        function on(id) {
            links.forEach(function (a) {
                var m = a.getAttribute('href') === '#' + id;
                a.classList.toggle('on', m);
                if (m) { current = a; mv(a); }
            });
        }
        var so = new IntersectionObserver(function (es) {
            es.forEach(function (e) { if (e.isIntersecting) on(e.target.id); });
        }, { rootMargin: '-45% 0px -50% 0px' });
        all('section[id]').forEach(function (s) { so.observe(s); });

        var lastId = links[links.length - 1].getAttribute('href').slice(1);
        addEventListener('scroll', function () {
            if (innerHeight + scrollY >= document.documentElement.scrollHeight - 6) on(lastId);
        }, { passive: true });

        addEventListener('load', function () { mv(links[0]); on('home'); });
        addEventListener('resize', function () { mv(current); });
    })();

    /* ---------- 7. hitung naik (statistik) ---------- */
    (function () {
        var cio = new IntersectionObserver(function (es) {
            es.forEach(function (e) {
                if (!e.isIntersecting) return;
                cio.unobserve(e.target);
                var el = e.target, to = +el.dataset.to, t0 = null;
                if (reduce) { el.textContent = to; return; }
                function f(t) {
                    t0 = t0 || t;
                    var p = Math.min((t - t0) / 1400, 1);
                    el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(f);
                }
                requestAnimationFrame(f);
            });
        }, { threshold: .6 });
        all('[data-to]').forEach(function (el) { cio.observe(el); });
    })();

    /* ---------- 8. tombol magnet ---------- */
    (function () {
        var m = $('mag');
        if (!m || !finePointer) return;
        m.addEventListener('pointermove', function (e) {
            var r = m.getBoundingClientRect();
            m.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * .25 + 'px,' +
                (e.clientY - r.top - r.height / 2) * .4 + 'px)';
        });
        m.addEventListener('pointerleave', function () { m.style.transform = ''; });
    })();

    /* ---------- 9. tema gelap/terang (diingat) ---------- */
    (function () {
        var r = document.documentElement, btn = $('theme');
        try { var saved = localStorage.getItem('theme'); if (saved) r.setAttribute('data-theme', saved); } catch (e) { }
        if (!btn) return;
        btn.addEventListener('click', function () {
            var dark = getComputedStyle(r).colorScheme === 'dark';
            var next = dark ? 'light' : 'dark';
            r.setAttribute('data-theme', next);
            try { localStorage.setItem('theme', next); } catch (e) { }
        });
    })();

    /* ---------- 10. kontrol segmen (filter project & kategori experiences) ---------- */
    function bindSeg(seg, onPick) {
        var ind = seg.querySelector('.ind');
        function btns() { return [].slice.call(seg.querySelectorAll('button')); }
        function place(b) {
            if (!b || !ind) return;
            ind.style.width = b.offsetWidth + 'px';
            ind.style.transform = 'translateX(' + b.offsetLeft + 'px)';
        }
        function pick(b) {
            btns().forEach(function (x) { x.setAttribute('aria-selected', x === b); });
            place(b);
            onPick(b);
        }
        seg.addEventListener('click', function (e) {
            var b = e.target.closest('button');
            if (b) pick(b);
        });
        seg.addEventListener('keydown', function (e) {
            var a = btns(), i = a.findIndex(function (x) { return x.getAttribute('aria-selected') === 'true'; });
            if (e.key === 'ArrowRight') { pick(a[(i + 1) % a.length]); a[(i + 1) % a.length].focus(); }
            if (e.key === 'ArrowLeft') { pick(a[(i - 1 + a.length) % a.length]); a[(i - 1 + a.length) % a.length].focus(); }
        });
        function replace() { place(seg.querySelector('[aria-selected="true"]')); }
        addEventListener('resize', replace);
        addEventListener('load', replace);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(replace);
        requestAnimationFrame(replace);
    }

    /* ---------- 11. filter project ---------- */
    (function () {
        var seg = $('projSeg'), list = $('projects');
        if (!seg || !list) return;
        bindSeg(seg, function (b) {
            var f = b.dataset.f;
            [].forEach.call(list.children, function (c) {
                c.hidden = !(f === 'all' || c.dataset.cat === f);
            });
            list.scrollLeft = 0;
        });
    })();

    /* ---------- 12. experiences (sertifikat per kategori, data dari DB) ---------- */
    (function () {
        var cs = $('certSeg'), cp = $('certPanel'), src = $('certData');
        if (!cs || !cp || !src) return;
        var certs = [];
        try { certs = JSON.parse(src.textContent); } catch (e) { }
        if (!certs.length) return;

        certs.forEach(function (g, i) {
            var b = document.createElement('button');
            b.setAttribute('role', 'tab');
            b.setAttribute('aria-selected', i === 0);
            b.dataset.i = i;
            b.innerHTML = esc(g.cat) + '<small>' + g.items.length + '</small>';
            cs.appendChild(b);
        });

        function render(i, anim) {
            var g = certs[i];
            cp.innerHTML =
                '<div class="chead"><h3>' + esc(g.title) + '</h3><p>' + g.items.length + ' sertifikat · ' + esc(g.meta) + '</p></div>' +
                '<ol>' + g.items.map(function (it, k) {
                    var url = it[2];
                    return '<li class="crow"><span class="n">' + String(k + 1).padStart(2, '0') + '</span>' +
                        '<span class="t">' + esc(it[0]) + '</span><span class="y">' + esc(it[1]) + '</span>' +
                        '<a class="go' + (url ? '' : ' off') + '" href="' + (url ? esc(url) : '#') + '"' +
                        (url ? ' target="_blank" rel="noopener"' : '') + ' aria-label="Lihat sertifikat">↗</a></li>';
                }).join('') + '</ol>';
            if (anim) { cp.classList.remove('swap'); void cp.offsetWidth; cp.classList.add('swap'); }
        }

        render(0, false);
        bindSeg(cs, function (b) { render(+b.dataset.i, true); });
    })();
})();