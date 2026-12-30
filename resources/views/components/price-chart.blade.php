@props(['history'])
{{-- Two-line price trend with crosshair tooltip. The tables below it carry the same data as text. --}}
<div x-data="priceChart(@js($history), @js([__('Wholesale'), __('Retail')]))" class="relative font-bangla">
    <div class="flex gap-5 text-xs text-slate-600 mb-2">
        <span class="flex items-center gap-1.5"><span class="w-4 h-0.5" style="background:#257de0"></span>{{ __('Wholesale') }}</span>
        <span class="flex items-center gap-1.5"><span class="w-4 h-0.5" style="background:#f47230"></span>{{ __('Retail') }}</span>
    </div>
    <div x-ref="plot" @pointermove="move($event)" @pointerdown="move($event)" @pointerleave="active = null" class="w-full" style="touch-action: pan-y"></div>
    <div x-show="active !== null" x-cloak class="absolute top-6 pointer-events-none bg-white border border-slate-200 rounded-xl shadow-lg px-3 py-2 text-xs text-slate-700 whitespace-nowrap" :style="tipStyle">
        <template x-if="active !== null">
            <div>
                <strong class="block text-slate-900" x-text="label(rows[active].date)"></strong>
                <span class="block" x-text="`${names[0]}: ৳${rows[active].wholesale.toFixed(2)} / ${rows[active].unit}`"></span>
                <span class="block" x-text="`${names[1]}: ৳${rows[active].retail.toFixed(2)} / ${rows[active].unit}`"></span>
            </div>
        </template>
    </div>
</div>
<script>
    function priceChart(rows, names) {
        const H = 260, L = 48, R = 28, T = 12, B = 28;
        return {
            rows, names, active: null, W: 0, tipStyle: '',
            init() {
                new ResizeObserver(() => this.draw()).observe(this.$refs.plot);
                this.$watch('active', () => this.draw());
            },
            label(d) {
                return new Date(d + 'T00:00:00').toLocaleDateString(document.documentElement.lang === 'bn' ? 'bn-BD' : 'en-GB', { day: 'numeric', month: 'short' });
            },
            x(i) { return this.rows.length < 2 ? (L + this.W - R) / 2 : L + i * (this.W - L - R) / (this.rows.length - 1); },
            draw() {
                this.W = this.$refs.plot.clientWidth;
                if (!this.W || !this.rows.length) return;
                const all = this.rows.flatMap(r => [r.wholesale, r.retail]);
                const span = Math.max(...all) - Math.min(...all) || Math.max(...all) * 0.2 || 1;
                const raw = span / 3, mag = 10 ** Math.floor(Math.log10(raw));
                const step = [1, 2, 5, 10].map(m => m * mag).find(s => s >= raw);
                const lo = Math.max(0, Math.floor((Math.min(...all) - span * 0.1) / step) * step);
                const hi = Math.ceil((Math.max(...all) + span * 0.1) / step) * step;
                const y = v => T + (hi - v) * (H - T - B) / (hi - lo);
                let s = `<svg width="${this.W}" height="${H}" role="img" aria-label="${this.names.join(' / ')}">`;
                for (let v = lo; v <= hi + step / 2; v += step) {
                    s += `<line x1="${L}" x2="${this.W - R}" y1="${y(v)}" y2="${y(v)}" stroke="#e2e8f0"/><text x="${L - 8}" y="${y(v) + 4}" text-anchor="end" font-size="11" fill="#666">৳${+v.toFixed(2)}</text>`;
                }
                const every = Math.ceil(this.rows.length / Math.max(2, Math.floor((this.W - L - R) / 70)));
                this.rows.forEach((r, i) => {
                    if (i % every === 0) s += `<text x="${this.x(i)}" y="${H - 8}" text-anchor="middle" font-size="11" fill="#666">${this.label(r.date)}</text>`;
                });
                if (this.active !== null) s += `<line x1="${this.x(this.active)}" x2="${this.x(this.active)}" y1="${T}" y2="${H - B}" stroke="#94a3b8"/>`;
                [['wholesale', '#257de0'], ['retail', '#f47230']].forEach(([key, color]) => {
                    s += `<polyline fill="none" stroke="${color}" stroke-width="2" stroke-linejoin="round" points="${this.rows.map((r, i) => `${this.x(i)},${y(r[key])}`).join(' ')}"/>`;
                    const dot = this.active ?? this.rows.length - 1;
                    s += `<circle cx="${this.x(dot)}" cy="${y(this.rows[dot][key])}" r="4.5" fill="${color}" stroke="#fff" stroke-width="2"/>`;
                });
                this.$refs.plot.innerHTML = s + '</svg>';
            },
            move(e) {
                const px = e.clientX - this.$refs.plot.getBoundingClientRect().left;
                const n = this.rows.length - 1;
                this.active = n < 1 ? 0 : Math.min(n, Math.max(0, Math.round((px - L) * n / (this.W - L - R))));
                const x = this.x(this.active);
                this.tipStyle = x > this.W / 2 ? `right:${this.W - x + 12}px` : `left:${x + 12}px`;
            },
        };
    }
</script>
