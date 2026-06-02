import './bootstrap';

import Alpine from 'alpinejs';
import gsap from 'gsap';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        on: true,

        init() {
            const stored = localStorage.getItem('theme');
            if (stored === 'light') {
                this.on = false;
            } else if (stored === 'dark') {
                this.on = true;
            } else {
                this.on = true;
            }
            this.apply();
        },

        toggle() {
            this.on = !this.on;
            localStorage.setItem('theme', this.on ? 'dark' : 'light');
            this.apply();
        },

        apply() {
            document.documentElement.classList.toggle('dark', this.on);
        },
    });

    Alpine.store('sidebar', {
        collapsed: localStorage.getItem('safiSidebarCollapsed') === '1',

        toggle() {
            this.collapsed = !this.collapsed;
            localStorage.setItem('safiSidebarCollapsed', this.collapsed ? '1' : '0');
        },
    });

    Alpine.data('stockZoneRefresh', () => ({
        loading: false,
        stockUrl: '',
        numberLocale: 'fr',
        labels: { low: '', over: '', healthy: '' },

        init() {
            this.stockUrl = this.$el.dataset.stockUrl || '';
            this.numberLocale = this.$el.dataset.stockLocale || 'fr';
            this.labels = {
                low: this.$el.dataset.labelLow || '',
                over: this.$el.dataset.labelOver || '',
                healthy: this.$el.dataset.labelHealthy || '',
            };
        },

        badge(status) {
            const base = 'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset ';
            if (status === 'low') {
                return base + 'bg-rose-500/10 text-rose-700 ring-rose-500/20 dark:text-rose-300';
            }
            if (status === 'over') {
                return base + 'bg-amber-500/10 text-amber-800 ring-amber-500/20 dark:text-amber-200';
            }
            return base + 'bg-slate-100 text-slate-700 ring-slate-500/10 dark:bg-slate-800 dark:text-slate-200';
        },

        label(status) {
            if (status === 'low') {
                return this.labels.low;
            }
            if (status === 'over') {
                return this.labels.over;
            }
            return this.labels.healthy;
        },

        async refresh() {
            this.loading = true;
            try {
                const res = await fetch(this.stockUrl, { headers: { Accept: 'application/json' } });
                const data = await res.json();
                const nf = new Intl.NumberFormat(this.numberLocale, { maximumFractionDigits: 2 });
                const totalEl = document.getElementById('stock-total');
                if (totalEl) {
                    totalEl.textContent = nf.format(data.total);
                }
                const self = this;
                data.zones.forEach((z) => {
                    const row = document.querySelector(`[data-zone-row="${z.zone_id}"]`);
                    if (!row) {
                        return;
                    }
                    const stockEl = row.querySelector('[data-stock]');
                    if (stockEl) {
                        stockEl.textContent = nf.format(z.stock);
                    }
                    const badge = row.querySelector('[data-badge]');
                    if (!badge) {
                        return;
                    }
                    badge.className = self.badge(z.status);
                    badge.textContent = self.label(z.status);
                });
            } finally {
                this.loading = false;
            }
        },
    }));

    Alpine.data('flowsPage', (cfg) => ({
        cfg: cfg || {},
        createOpen: false,
        editOpen: false,
        editId: null,
        delOpen: false,
        delId: null,
        delName: '',
        saving: false,
        errors: {},
        form: {
            source: '',
            destination: '',
            material: cfg?.defaultMaterial ?? 'Phosphate',
            quantity: '',
            type: 'entry',
            date: new Date().toISOString().slice(0, 10),
            zone_id: String(cfg?.zones?.[0]?.id ?? ''),
        },

        resetForm() {
            this.errors = {};
            this.form = {
                source: '',
                destination: '',
                material: this.cfg.defaultMaterial ?? 'Phosphate',
                quantity: '',
                type: 'entry',
                date: new Date().toISOString().slice(0, 10),
                zone_id: String(this.cfg.zones?.[0]?.id ?? ''),
            };
        },

        openCreate() {
            this.resetForm();
            this.createOpen = true;
        },

        openDel(id, name) {
            this.delId = id;
            this.delName = name;
            this.delOpen = true;
        },

        async runDelete() {
            if (this.delId) {
                await this.confirmDelete(this.delId);
            }
            this.delOpen = false;
        },

        async openEdit(id) {
            this.errors = {};
            this.editId = id;
            const url = `${this.cfg.flowsBase}/${id}/data`;
            const res = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json();
            const f = data.flow;
            const typeVal = typeof f.type === 'string' ? f.type : f.type?.value ?? 'entry';
            const dateStr = typeof f.date === 'string' ? f.date.slice(0, 10) : String(f.date).slice(0, 10);
            const matVal =
                typeof f.material === 'string' ? f.material : f.material?.value ?? this.cfg.defaultMaterial ?? 'Phosphate';
            this.form = {
                source: f.source,
                destination: f.destination,
                material: matVal,
                quantity: String(f.quantity),
                type: typeVal,
                date: dateStr,
                zone_id: String(f.zone_id),
            };
            this.editOpen = true;
        },

        buildCreateFormData() {
            const fd = new FormData();
            fd.append('_token', this.cfg.csrf);
            fd.append('source', this.form.source);
            fd.append('destination', this.form.destination);
            fd.append('material', this.form.material);
            fd.append('quantity', this.form.quantity);
            fd.append('type', this.form.type);
            fd.append('date', this.form.date);
            fd.append('zone_id', this.form.zone_id);
            return fd;
        },

        buildUpdateFormData() {
            const fd = new FormData();
            fd.append('_token', this.cfg.csrf);
            fd.append('_method', 'PUT');
            fd.append('source', this.form.source);
            fd.append('destination', this.form.destination);
            fd.append('material', this.form.material);
            fd.append('quantity', this.form.quantity);
            fd.append('type', this.form.type);
            fd.append('date', this.form.date);
            fd.append('zone_id', this.form.zone_id);
            return fd;
        },

        async submitCreate() {
            this.saving = true;
            this.errors = {};
            const fd = this.buildCreateFormData();
            await this.send(this.cfg.store, fd, 'POST', 'create');
        },

        async submitEdit() {
            this.saving = true;
            this.errors = {};
            const url = `${this.cfg.flowsBase}/${this.editId}`;
            const fd = this.buildUpdateFormData();
            await this.send(url, fd, 'POST', 'edit');
        },

        async send(url, fd, httpMethod, mode) {
            const res = await fetch(url, {
                method: httpMethod.toUpperCase(),
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': this.cfg.csrf,
                },
                body: fd,
            });
            const data = await res.json().catch(() => ({}));
            this.saving = false;
            if (!res.ok) {
                if (data.errors) {
                    this.errors = data.errors;
                }
                return;
            }
            if (mode === 'create') {
                this.createOpen = false;
                const tbody = document.querySelector('#flows-tbody');
                if (tbody && data.row_html) {
                    tbody.insertAdjacentHTML('afterbegin', data.row_html);
                    tbody.querySelector('[data-empty-row]')?.remove();
                }
            }
            if (mode === 'edit') {
                this.editOpen = false;
                const row = document.querySelector(`[data-flow-id="${this.editId}"]`);
                if (row && data.row_html) {
                    row.outerHTML = data.row_html;
                }
            }
            window.dispatchEvent(new CustomEvent('toast', { detail: data.message || 'OK' }));
        },

        async confirmDelete(id) {
            const res = await fetch(`${this.cfg.flowsBase}/${id}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': this.cfg.csrf,
                },
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok) {
                document.querySelector(`[data-flow-id="${id}"]`)?.remove();
                window.dispatchEvent(new CustomEvent('toast', { detail: data.message || 'OK' }));
            }
        },
    }));

    Alpine.store('theme').init();
});

Alpine.start();

const reveal = () => {
    gsap.utils.toArray('[data-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 10 },
            { opacity: 1, y: 0, duration: 0.55, ease: 'power2.out', clearProps: 'transform' },
        );
    });
};

document.addEventListener('DOMContentLoaded', async () => {
    const shell = document.querySelector('[data-page-shell]');
    if (shell) {
        gsap.fromTo(shell, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.5, ease: 'power2.out' });
    }

    reveal();

    if (document.querySelector('[data-page="landing"]')) {
        const { initSafiLanding } = await import('./landing-page.js');
        initSafiLanding();
    }

    const chartRoots = document.querySelectorAll('[data-dashboard-charts]');
    if (chartRoots.length) {
        const { initDashboard } = await import('./dashboard-page.js');
        for (const el of chartRoots) {
            await initDashboard(el);
        }
    }
});

window.addEventListener('toast', (e) => {
    const msg = e.detail;
    const el = document.getElementById('safi-toast');
    const inner = el?.querySelector('span');
    if (!el || !inner || !msg) {
        return;
    }
    inner.textContent = msg;
    el.classList.remove('hidden');
    setTimeout(() => el.classList.add('hidden'), 4200);
});
