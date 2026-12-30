/* Homepage motion. Without it, or with reduced motion, every section is simply shown finished. */
(() => {
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const $$ = (s, el = document) => [...el.querySelectorAll(s)];
    const whenSeen = (el, on, off, threshold = .25) => new IntersectionObserver(([e]) => (e.isIntersecting ? on : off)?.(), { threshold }).observe(el);

    const arrive = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); arrive.unobserve(e.target); } }), { threshold: .12 });
    $$('[data-in]').forEach(el => arrive.observe(el));

    /* ---------- Hero photos ---------- */
    const hero = document.querySelector('[data-hero]');
    if (hero) {
        const photos = $$('.hero-photo span', hero), thumbs = $$('[data-scene]', hero);
        let at = 0, timer;
        const show = n => {
            clearTimeout(timer);
            photos.forEach((p, i) => { p.classList.toggle('was-on', i === at && n !== at); p.classList.toggle('is-on', i === n); });
            thumbs.forEach((b, i) => { b.classList.toggle('is-on', i === n); b.setAttribute('aria-pressed', i === n); });
            at = n;
            if (!calm) timer = setTimeout(() => show((at + 1) % photos.length), 7000);
        };
        thumbs.forEach(b => b.addEventListener('click', () => show(+b.dataset.scene)));
        show(0);
    }

    /* ---------- The truck, and the river ---------- */
    const trip = document.querySelector('[data-journey]');
    if (trip) {
        const view = trip.querySelector('.stage-view'), track = trip.querySelector('.stage-track'), truck = trip.querySelector('.truck');
        const places = $$('.place', trip), prices = $$('[data-price]', trip), buttons = $$('[data-route]', trip);
        const digits = document.documentElement.lang === 'bn' ? '০১২৩৪৫৬৭৮৯' : '0123456789';
        const write = (el, n) => { el.textContent = '৳' + String(Math.round(n)).replace(/\d/g, d => digits[d]); };
        // Where the truck stands at each place, as a share of the road, and how long it waits there
        const at = [.02, .36, .74], leg = [2600, 3400, 3400], rest = 1700;
        let mode = 'road', stop = -1, t = 0, seen = false, last = 0, chosen = false, cam = 0;
        const ease = p => p < .5 ? 2 * p * p : 1 - (2 - 2 * p) ** 2 / 2;
        const put = f => {
            const w = track.clientWidth, tw = truck.offsetWidth, x = Math.min(f * w, w - tw * 1.03);
            truck.style.setProperty('--x', x + 'px');
            truck.style.setProperty('--s', .86 + Math.max(0, f) * .2);       // it comes a little nearer as it drives
            const spare = w - view.clientWidth;
            if (spare > 0) { const to = Math.max(0, Math.min(spare, x + tw / 2 - view.clientWidth / 2)); cam += (to - cam) * (calm ? 1 : .09); track.style.transform = `translateX(${-cam}px)`; }
            else track.style.transform = '';
        };
        const arriveAt = n => {
            places.forEach((p, i) => { p.classList.toggle('up', i <= n); p.classList.toggle('now', i === n); });
            const el = prices[n], from = n ? +prices[n - 1].dataset.price : 0, to = +el.dataset.price, s = performance.now();
            if (calm) return write(el, to);
            (function count(now) { const p = Math.min(1, (now - s) / 900); write(el, from + (to - from) * ease(p)); if (p < 1) requestAnimationFrame(count); })(s);
        };
        const set = m => {
            mode = m; stop = -1; t = 0; trip.dataset.mode = m;
            buttons.forEach(b => b.setAttribute('aria-pressed', b.dataset.route === m));
            if (m === 'road') { places.forEach(p => p.classList.remove('up', 'now')); put(-.45); }
            if (calm) { places.forEach(p => p.classList.add('up')); put(at[2]); }
        };
        buttons.forEach(b => b.addEventListener('click', () => { chosen = true; set(b.dataset.route); }));
        set('road');
        whenSeen(trip, () => { seen = true; }, () => { seen = false; trip.classList.remove('is-moving'); }, .4);
        if (!calm) requestAnimationFrame(function go(now) {
            const dt = Math.min(50, now - last); last = now;
            if (seen && !document.hidden) {
                t += dt;
                if (mode === 'road') {
                    const n = stop + 1;                                       // the place it is driving to
                    if (n < at.length) {
                        const p = Math.min(1, t / leg[n]), from = n ? at[n - 1] : -.45;
                        put(from + (at[n] - from) * ease(p));
                        trip.classList.toggle('is-moving', p < 1);
                        if (p > .8 && !places[n].classList.contains('up')) arriveAt(n);
                        if (t > leg[n] + rest) { stop = n; t = 0; }
                    } else if (t > 2600) set(chosen ? 'road' : 'river');
                } else if (t > 9000 && !chosen) set('road');
            }
            requestAnimationFrame(go);
        });
    }
})();
