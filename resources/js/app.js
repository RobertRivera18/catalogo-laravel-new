// Alpine.js viene incluido con Livewire 4 (no hace falta importarlo).
// Aquí se registran los datos/estados globales de Alpine que usa la tienda.

document.addEventListener('alpine:init', () => {
    const Alpine = window.Alpine;

    // Contador de la bolsa (se actualiza con el evento "cart-updated" que emite Livewire)
    Alpine.store('cart', {
        count: Number(document.documentElement.dataset.cartCount || 0),
    });

    // Cuenta regresiva del sorteo
    Alpine.data('countdown', (target) => ({
        d: 0, h: 0, m: 0, s: 0, done: false, timer: null,
        init() {
            this.tick();
            this.timer = setInterval(() => this.tick(), 1000);
        },
        destroy() { clearInterval(this.timer); },
        tick() {
            const diff = Math.max(0, new Date(target).getTime() - Date.now());
            this.done = diff === 0;
            this.d = Math.floor(diff / 86400000);
            this.h = Math.floor(diff / 3600000) % 24;
            this.m = Math.floor(diff / 60000) % 60;
            this.s = Math.floor(diff / 1000) % 60;
        },
        pad(v) { return String(v).padStart(2, '0'); },
    }));

    // Popup de banners promocionales (una vez por sesión del navegador)
    Alpine.data('promoPopup', (banners) => ({
        banners, open: false, i: 0, timer: null, SLIDE_MS: 5000,
        init() {
            if (!this.banners.length) return;
            let seen = false;
            try { seen = sessionStorage.getItem('tienda_promo_seen') === '1'; } catch (e) { /* noop */ }
            if (!seen) setTimeout(() => { this.open = true; this.schedule(); }, 600);
        },
        schedule() {
            clearTimeout(this.timer);
            if (this.open && this.banners.length > 1) {
                this.timer = setTimeout(() => this.go(1), this.SLIDE_MS);
            }
        },
        go(d) {
            this.i = (this.i + d + this.banners.length) % this.banners.length;
            this.schedule();
        },
        close() {
            this.open = false;
            clearTimeout(this.timer);
            try { sessionStorage.setItem('tienda_promo_seen', '1'); } catch (e) { /* noop */ }
        },
    }));
});

// Compartir el catálogo
window.shareStore = async (name) => {
    const data = { title: name, text: `Mira el catálogo de ${name}`, url: window.location.href };
    try {
        if (navigator.share) await navigator.share(data);
        else {
            await navigator.clipboard.writeText(data.url);
            window.dispatchEvent(new CustomEvent('toast', { detail: 'Enlace copiado' }));
        }
    } catch (e) { /* cancelado */ }
};
