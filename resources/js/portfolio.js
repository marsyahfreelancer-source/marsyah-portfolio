
        // nama huruf per huruf
        (function() {
            var n = document.getElementById('name'),
                parts = ['Marsyah', ' ', 'Adelia', ' ', 'Putri'],
                d = 0;
            parts.forEach(function(w, i) {
                if (w === ' ') {
                    n.appendChild(document.createElement('br'));
                    return
                }
                var wrap = i === 4 ? document.createElement('em') : n;
                w.split('').forEach(function(ch) {
                    var s = document.createElement('span');
                    s.textContent = ch;
                    s.style.animationDelay = (.25 + d++ * .07) + 's';
                    wrap.appendChild(s)
                });
                if (wrap !== n) n.appendChild(wrap);
            });
        })();
        // mengetik
        (function() {
            var w = ['Flutter Developer', 'UI Designer', 'Web Creator', 'Problem Solver'],
                i = 0,
                j = 0,
                del = false,
                el = document.getElementById('typed');

            function t() {
                var s = w[i];
                el.textContent = s.slice(0, j);
                if (!del && j === s.length) {
                    del = true;
                    return setTimeout(t, 1400)
                }
                if (del && j === 0) {
                    del = false;
                    i = (i + 1) % w.length
                }
                j += del ? -1 : 1;
                setTimeout(t, del ? 45 : 90)
            }
            t();
        })();
        // glow kursor
        var g = document.getElementById('glow');
        addEventListener('pointermove', function(e) {
            g.style.left = e.clientX + 'px';
            g.style.top = e.clientY + 'px'
        });
        // reveal
        var io = new IntersectionObserver(function(es) {
            es.forEach(function(e) {
                if (e.isIntersecting) e.target.classList.add('in')
            })
        }, {
            threshold: .15
        });
        document.querySelectorAll('.rv').forEach(function(el, k) {
            el.style.transitionDelay = (k % 3) * .12 + 's';
            io.observe(el)
        });
        // nav pill + scrollspy
        var links = [].slice.call(document.querySelectorAll('nav a')),
            pill = document.getElementById('pill');

        function mv(a) {
            pill.style.left = a.offsetLeft + 'px';
            pill.style.width = a.offsetWidth + 'px'
        }

        function on(id) {
            links.forEach(function(a) {
                var m = a.getAttribute('href') === '#' + id;
                a.classList.toggle('on', m);
                if (m) mv(a)
            })
        }
        var so = new IntersectionObserver(function(es) {
            es.forEach(function(e) {
                if (e.isIntersecting) on(e.target.id)
            })
        }, {
            rootMargin: '-45% 0px -50% 0px'
        });
        document.querySelectorAll('section').forEach(function(s) {
            so.observe(s)
        });
        addEventListener('load', function() {
            mv(links[0])
        });
        addEventListener('resize', function() {
            mv(document.querySelector('nav a.on'))
        });
        // tilt kartu proyek
        document.querySelectorAll('.pcard').forEach(function(c) {
            c.addEventListener('pointermove', function(e) {
                var r = c.getBoundingClientRect(),
                    x = (e.clientX - r.left) / r.width - .5,
                    y = (e.clientY - r.top) / r.height - .5;
                c.style.transform = 'rotateY(' + x * 14 + 'deg) rotateX(' + (-y * 14) +
                    'deg) translateY(-6px)'
            });
            c.addEventListener('pointerleave', function() {
                c.style.transform = ''
            });
        });
        // tombol magnet
        var m = document.getElementById('mag');
        m.addEventListener('pointermove', function(e) {
            var r = m.getBoundingClientRect();
            m.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * .25 + 'px,' + (e.clientY - r
                .top - r.height / 2) * .4 + 'px)'
        });
        m.addEventListener('pointerleave', function() {
            m.style.transform = ''
        });
        // tema
        document.getElementById('theme').addEventListener('click', function() {
            var r = document.documentElement,
                dark = getComputedStyle(r).colorScheme === 'dark';
            r.setAttribute('data-theme', dark ? 'light' : 'dark');
        });