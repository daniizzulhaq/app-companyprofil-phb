import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

/* ---------- Fade-up saat scroll ---------- */
function initReveal() {
    const items = document.querySelectorAll('[data-animate]');
    if (!('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
    );
    items.forEach((el) => observer.observe(el));
}

/* ---------- Komponen Alpine ---------- */
document.addEventListener('alpine:init', () => {
    // Navbar: solid + blur saat discroll
    Alpine.data('navbar', () => ({
        scrolled: false,
        open: false,
        init() {
            const onScroll = () => (this.scrolled = window.scrollY > 24);
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        },
        close() {
            this.open = false;
        },
    }));

    // Portofolio: filter kategori + modal detail
    Alpine.data('portfolio', (items = []) => ({
        filter: 'all',
        items,
        active: null,
        show(category) {
            return this.filter === 'all' || this.filter === category;
        },
        open(id) {
            this.active = this.items.find((item) => item.id === id) || null;
            document.body.classList.add('overflow-hidden');
        },
        close() {
            this.active = null;
            document.body.classList.remove('overflow-hidden');
        },
    }));

    // Slider testimoni berbasis scroll-snap
    Alpine.data('slider', () => ({
        timer: null,
        init() {
            this.start();
        },
        step() {
            const track = this.$refs.track;
            const card = track.querySelector('[data-slide]');
            return card ? card.getBoundingClientRect().width + 24 : track.clientWidth;
        },
        next() {
            const track = this.$refs.track;
            const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 8;
            track.scrollTo({ left: atEnd ? 0 : track.scrollLeft + this.step(), behavior: 'smooth' });
        },
        prev() {
            const track = this.$refs.track;
            track.scrollBy({ left: -this.step(), behavior: 'smooth' });
        },
        start() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            this.stop();
            this.timer = setInterval(() => this.next(), 6000);
        },
        stop() {
            clearInterval(this.timer);
        },
    }));
});

document.documentElement.classList.add('js');
initReveal();
Alpine.start();
