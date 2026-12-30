/* KrishiSheba motion: paddy that bends in the wind, page openings, scroll reveals.
   Loaded in <head> without defer so the page-transition events are caught. Nothing here is
   needed for the site to work; without it every page is simply still. */
(() => {
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const root = document.documentElement;
    root.classList.add('js');

    /* ---------- The next page opens as a circle from the click point ---------- */
    addEventListener('pageswap', e => {
        if (e.viewTransition && !sessionStorage.getItem('open-at')) sessionStorage.setItem('open-at', `${innerWidth / 2},${innerHeight / 2}`);
    });
    addEventListener('pagereveal', async e => {
        const at = sessionStorage.getItem('open-at');
        sessionStorage.removeItem('open-at');
        if (!e.viewTransition || calm) return;
        const [x, y] = (at || `${innerWidth / 2},${innerHeight / 2}`).split(',').map(Number);
        const r = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
        try {
            await e.viewTransition.ready;
            root.animate({ clipPath: [`circle(0 at ${x}px ${y}px)`, `circle(${r}px at ${x}px ${y}px)`] },
                { duration: 650, easing: 'cubic-bezier(.3,.7,.2,1)', pseudoElement: '::view-transition-new(root)' });
        } catch { /* the browser skipped the transition */ }
    });

    function burst(x, y, n = 14) {
        if (calm) return;
        for (let i = 0; i < n; i++) {
            const bit = document.createElement('span');
            bit.className = i % 3 ? 'leaf-bit' : 'leaf-bit grain';
            bit.style.left = x + 'px';
            bit.style.top = y + 'px';
            document.body.append(bit);
            const a = Math.random() * Math.PI * 2, d = 50 + Math.random() * 90;
            bit.animate([
                { transform: 'translate(0,0) rotate(0) scale(.3)', opacity: 1 },
                { transform: `translate(${Math.cos(a) * d}px,${Math.sin(a) * d - 30}px) rotate(${a * 200}deg) scale(1)`, opacity: 1, offset: .55 },
                { transform: `translate(${Math.cos(a) * d * 1.2}px,${Math.sin(a) * d + 60}px) rotate(${a * 400}deg) scale(.7)`, opacity: 0 },
            ], { duration: 800 + Math.random() * 400, easing: 'cubic-bezier(.2,.7,.4,1)' }).onfinish = () => bit.remove();
        }
    }

    addEventListener('click', e => {
        const hit = e.target.closest('a[href], button');
        if (!hit || hit.disabled || !e.clientX) return;
        burst(e.clientX, e.clientY, hit.matches('a') ? 14 : 8);
        const link = hit.closest('a[href]');
        if (link && !e.ctrlKey && !e.metaKey && link.target !== '_blank') {
            sessionStorage.setItem('open-at', `${e.clientX},${e.clientY}`);
            // The clicked crop's own photo grows into the photo of the page it opens.
            const photo = link.closest('.crop-card')?.querySelector('.crop-photo img');
            if (photo) photo.style.viewTransitionName = 'crop-photo';
        }
    }, true);

    /* ---------- Paddy field ---------- */
    function paddy(canvas) {
        const g = canvas.getContext('2d'), dark = canvas.dataset.tone === 'dark';
        let W, H, stalks = [], mouse = { x: -999, v: 0 }, visible = true, last = 0;
        const rnd = (a, b) => a + Math.random() * (b - a);

        function size() {
            const dpr = Math.min(devicePixelRatio || 1, 1.5);
            W = canvas.clientWidth; H = canvas.clientHeight;
            canvas.width = W * dpr; canvas.height = H * dpr;
            g.setTransform(dpr, 0, 0, dpr, 0, 0);
            const n = Math.round(W / 8);
            stalks = Array.from({ length: n }, (_, i) => {
                const depth = i % 3 / 2;                       // 0 back row, 1 front row
                return { x: rnd(-10, W + 10), h: H * rnd(.42, .72) * (.8 + depth * .35), phase: rnd(0, 6), depth, ripe: Math.random() < .62, push: 0, lean: rnd(-6, 6) };
            }).sort((a, b) => a.depth - b.depth);
        }

        function draw(t) {
            g.clearRect(0, 0, W, H);
            for (const s of stalks) {
                const gust = Math.sin(t * .00055 + s.x * .004) * 11 + Math.sin(t * .0016 + s.phase) * 3.5;
                const near = Math.exp(-(((s.x - mouse.x) / 95) ** 2));
                s.push += (near * mouse.v - s.push) * .09;
                const bend = s.lean + gust + s.push;
                const top = H - s.h, tx = s.x + bend, cx = s.x + bend * .15, cy = H - s.h * .6;
                const light = dark ? 13 + s.depth * 13 : 22 + s.depth * 15;
                g.strokeStyle = `hsl(${98 - s.depth * 8} 52% ${light}%)`;
                g.lineWidth = 1.4 + s.depth * 1.1;
                g.beginPath(); g.moveTo(s.x, H); g.quadraticCurveTo(cx, cy, tx, top); g.stroke();
                // two blades
                for (const side of [-1, 1]) {
                    const by = H - s.h * (side < 0 ? .28 : .46), len = s.h * .42;
                    g.fillStyle = `hsl(${100 - s.depth * 10} 56% ${light + 4}%)`;
                    g.beginPath(); g.moveTo(s.x + bend * .12, by);
                    g.quadraticCurveTo(s.x + side * len * .35 + bend * .3, by - len * .75, s.x + side * len * .8 + bend * .6, by - len * .55);
                    g.quadraticCurveTo(s.x + side * len * .3 + bend * .3, by - len * .5, s.x + bend * .12, by + 5);
                    g.fill();
                }
                if (!s.ripe) continue;
                // drooping ear of grain
                const dir = bend >= 0 ? 1 : -1, ear = 26 + s.depth * 15;
                g.fillStyle = `hsl(${43 + s.depth * 3} 78% ${dark ? 30 + s.depth * 16 : 44 + s.depth * 13}%)`;
                for (let k = 0; k < 11; k++) {
                    const f = k / 10, ex = tx + dir * ear * .75 * f, ey = top - 7 * Math.sin(f * 2.4) + ear * .8 * f * f;
                    g.beginPath(); g.ellipse(ex, ey + (k % 2 ? 2.6 : -2.6), 3.6 * (1 - f * .35), 1.8, dir * (.4 + f), 0, 7); g.fill();
                }
            }
            mouse.v *= .93;
        }

        function loop(t) {
            if (visible && t - last > 30) { draw(t); last = t; }
            requestAnimationFrame(loop);
        }

        size(); draw(0);
        new ResizeObserver(() => { size(); draw(last); }).observe(canvas);
        if (calm) return;
        new IntersectionObserver(([en]) => { visible = en.isIntersecting; }).observe(canvas);
        addEventListener('pointermove', e => {
            const r = canvas.getBoundingClientRect();
            if (e.clientY < r.top - 120 || e.clientY > r.bottom + 40) return;
            mouse.x = e.clientX - r.left;
            mouse.v = Math.max(-46, Math.min(46, mouse.v + e.movementX * 1.6));
        }, { passive: true });
        requestAnimationFrame(loop);
    }

    /* ---------- Crop flies into the cart, then the form is sent as usual ---------- */
    function cartFlight(form) {
        form.addEventListener('submit', e => {
            const photo = form.closest('.crop-card, [data-crop-page]')?.querySelector('.crop-photo img');
            const cart = [...document.querySelectorAll('[data-cart]')].find(c => c.offsetParent);
            if (calm || !photo || !cart || form.dataset.sent || e.submitter?.name) return; // a named button (Buy now) must reach the server
            e.preventDefault();
            form.dataset.sent = 1;
            const a = photo.getBoundingClientRect(), b = cart.getBoundingClientRect(), fly = photo.cloneNode();
            fly.className = 'fly-crop';
            Object.assign(fly.style, { left: a.left + 'px', top: a.top + 'px', width: a.width + 'px', height: a.height + 'px', transform: 'none' });
            document.body.append(fly);
            const dx = b.left + b.width / 2 - a.left - a.width / 2, dy = b.top + b.height / 2 - a.top - a.height / 2;
            fly.animate([
                { transform: 'none', borderRadius: '20px' },
                { transform: `translate(${dx * .35}px, ${dy * .2 - 60}px) scale(.55) rotate(-8deg)`, borderRadius: '50%', offset: .45 },
                { transform: `translate(${dx}px, ${dy}px) scale(.06) rotate(20deg)`, borderRadius: '50%', opacity: .8 },
            ], { duration: 620, easing: 'cubic-bezier(.4,0,.3,1)', fill: 'forwards' });
            setTimeout(() => { cart.classList.add('bump'); form.submit(); }, 600);
        });
    }

    function countUp(el) {
        const end = parseFloat(el.textContent.replace(/[^\d.]/g, ''));
        const prefix = el.textContent.trim().match(/^[^\d]*/)[0];
        if (!end || calm) return;
        const start = performance.now();
        (function step(now) {
            const p = Math.min(1, (now - start) / 1300), v = Math.round(end * (1 - (1 - p) ** 4));
            el.textContent = prefix + v.toLocaleString('en-US');
            if (p < 1) requestAnimationFrame(step);
        })(start);
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('canvas[data-paddy]').forEach(paddy);
        document.querySelectorAll('form[data-cart-form]').forEach(cartFlight);

        // Panels that have no entrance of their own rise in one after another
        document.querySelectorAll('main .bg-white.rounded-3xl').forEach((el, i) => {
            if (!el.closest('.reveal')) { el.classList.add('reveal'); el.style.setProperty('--d', i % 4); }
        });
        const seen = new IntersectionObserver(entries => entries.forEach(en => {
            if (!en.isIntersecting) return;
            seen.unobserve(en.target);
            en.target.classList.add('is-in');
            // Once in place, let the element use its own hover transition again
            setTimeout(() => en.target.classList.remove('reveal'), 1400);
            en.target.querySelectorAll('[data-count]').forEach(countUp);
        }), { threshold: .05 });
        document.querySelectorAll('.reveal').forEach(el => seen.observe(el));

        if (calm || matchMedia('(hover: none)').matches) return;
        document.querySelectorAll('.crop-card').forEach(card => {
            card.addEventListener('pointermove', e => {
                const r = card.getBoundingClientRect();
                card.style.setProperty('--ry', ((e.clientX - r.left) / r.width - .5) * 9 + 'deg');
                card.style.setProperty('--rx', (.5 - (e.clientY - r.top) / r.height) * 7 + 'deg');
            });
            card.addEventListener('pointerleave', () => { card.style.setProperty('--rx', '0deg'); card.style.setProperty('--ry', '0deg'); });
        });
        const photo = document.querySelector('.hero-photo');
        if (photo) addEventListener('scroll', () => { if (scrollY < innerHeight * 1.2) photo.style.transform = `translateY(${scrollY * .22}px)`; }, { passive: true });
    });
})();
