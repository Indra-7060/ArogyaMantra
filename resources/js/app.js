import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import {
    createIcons, Menu, X, ChevronDown, ChevronRight, ChevronLeft, ShoppingBag, Heart, Search, User, Phone, Mail, MapPin, Clock,
    ArrowRight, ArrowLeft, Plus, Minus, Trash2, Check, CheckCircle2, Leaf, Flower, Flower2, Sparkles, Sparkle, Droplet, Droplets, Hand,
    Cloud, Waves, FlaskConical, HeartPulse, Wind, Salad, Moon, Smile, Activity, Sun, ScanFace, Eraser, Hourglass, CircleDot,
    Palette, CircleDashed, UserRound, Layers, Crosshair, PenTool, Syringe, TestTube, TestTubes, Atom, Zap, Radio, AudioWaveform,
    Snowflake, Ribbon, Link, Paperclip, Scissors, Bug, Stethoscope, GraduationCap, Award, BookOpen, Users, Quote, Star, Package,
    Truck, ShieldCheck, Calendar, MessageCircle, Camera, Globe, CirclePlay, LogOut, LayoutDashboard, ShoppingCart, Tag, Boxes,
    ClipboardList, Image, FileText, Settings, Megaphone, CircleHelp, Inbox, Scale, Filter, SlidersHorizontal, Eye, EyeOff, Pencil,
    Archive, RotateCcw, Upload, ExternalLink, Info, AlertTriangle, Sprout, Gem, Home, Clipboard, Receipt, Store, Gift, Lock,
    ChevronUp, MoveRight, Send, Wallet, Banknote, Ellipsis, Flame, Mountain, Orbit, ArrowUpRight, Images, ArrowDown,
    CreditCard, XCircle, RefreshCw, Pause, Play, Bone, Dumbbell, PersonStanding,
} from 'lucide';

window.Alpine = Alpine;
Alpine.plugin(collapse);

const icons = {
    Menu, X, ChevronDown, ChevronRight, ChevronLeft, ShoppingBag, Heart, Search, User, Phone, Mail, MapPin, Clock, ArrowRight, ArrowLeft,
    Plus, Minus, Trash2, Check, CheckCircle2, Leaf, Flower, Flower2, Sparkles, Sparkle, Droplet, Droplets, Hand, Cloud, Waves, FlaskConical,
    HeartPulse, Wind, Salad, Moon, Smile, Activity, Sun, ScanFace, Eraser, Hourglass, CircleDot, Palette, CircleDashed, UserRound, Layers,
    Crosshair, PenTool, Syringe, TestTube, TestTubes, Atom, Zap, Radio, AudioWaveform, Snowflake, Ribbon, Link, Paperclip, Scissors, Bug,
    Stethoscope, GraduationCap, Award, BookOpen, Users, Quote, Star, Package, Truck, ShieldCheck, Calendar, MessageCircle, Camera, Globe, CirclePlay,
    LogOut, LayoutDashboard, ShoppingCart, Tag, Boxes, ClipboardList, Image, FileText, Settings, Megaphone, CircleHelp,
    Inbox, Scale, Filter, SlidersHorizontal, Eye, EyeOff, Pencil, Archive, RotateCcw, Upload, ExternalLink, Info, AlertTriangle, Sprout,
    Gem, Home, Clipboard, Receipt, Store, Gift, Lock, ChevronUp, MoveRight, Send, Wallet, Banknote, Ellipsis, Flame, Mountain, Orbit,
    ArrowUpRight, Images, ArrowDown, CreditCard, XCircle, RefreshCw, Pause, Play, Bone, Dumbbell, PersonStanding,
};
const renderIcons = () => createIcons({ icons, attrs: { 'stroke-width': 1.6, 'aria-hidden': 'true' } });
window.renderIcons = renderIcons;

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;

async function api(url, method = 'GET', body = null) {
    const res = await fetch(url, {
        method,
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest' },
        body: body ? JSON.stringify(body) : null,
        credentials: 'same-origin',
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const msg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Something went wrong. Please try again.');
        throw new Error(msg);
    }
    return data;
}

/* ---------------- Cart store (drawer + header count) ---------------- */
document.addEventListener('alpine:init', () => {
    Alpine.store('cart', {
        open: false,
        loading: false,
        items: [],
        totals: { count: window.__cartCount || 0 },
        pulse: false,
        error: null,
        toast: null,
        get count() { return this.totals.count || 0; },
        set(data) { this.items = data.items; this.totals = data.totals; this.$nextTick?.(); setTimeout(renderIcons); },
        async load() {
            try { this.set(await api('/cart/data')); } catch (e) { this.error = e.message; }
        },
        async show() { this.open = true; document.body.style.overflow = 'hidden'; await this.load(); },
        hide() { this.open = false; document.body.style.overflow = ''; },
        async add(productId, quantity = 1, variantId = null, openDrawer = true) {
            this.loading = true; this.error = null;
            try {
                const data = await api('/cart/add', 'POST', { product_id: productId, quantity, variant_id: variantId });
                this.set(data.cart);
                this.pulse = true; setTimeout(() => (this.pulse = false), 500);
                this.notify(data.message);
                if (openDrawer) { this.open = true; document.body.style.overflow = 'hidden'; }
                return true;
            } catch (e) { this.notify(e.message, 'error'); return false; } finally { this.loading = false; }
        },
        async update(itemId, quantity) {
            try { this.set((await api(`/cart/items/${itemId}`, 'PATCH', { quantity })).cart); } catch (e) { this.notify(e.message, 'error'); }
        },
        async remove(itemId) {
            try { this.set((await api(`/cart/items/${itemId}`, 'DELETE')).cart); } catch (e) { this.notify(e.message, 'error'); }
        },
        notify(message, type = 'success') {
            this.toast = { message, type, id: Date.now() };
            const id = this.toast.id;
            setTimeout(() => { if (this.toast?.id === id) this.toast = null; }, 3500);
        },
    });
});

/* ---------------- Wishlist toggle ---------------- */
window.wishlistToggle = async (el, productSlug) => {
    try {
        const data = await api(`/account/wishlist/${encodeURIComponent(productSlug)}`, 'POST');
        el.dataset.active = data.in_wishlist ? '1' : '0';
        Alpine.store('cart').notify(data.message);
    } catch (e) {
        if (e.message.toLowerCase().includes('unauthenticated')) { window.location = '/login'; return; }
        Alpine.store('cart').notify(e.message, 'error');
    }
};

/* ---------------- Scroll reveal with stagger ---------------- */
function initReveal() {
    const els = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) { els.forEach((el) => el.classList.add('is-visible')); return; }
    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        [...group.querySelectorAll(':scope > [data-reveal]')].forEach((el, i) => el.style.setProperty('--reveal-delay', `${Math.min(i, 6) * 90}ms`));
    });
    // An image reveal starts fully clipped (clip-path), which the browser counts as zero visible
    // area, so it would never intersect. Watch its unclipped parent instead and reveal the image.
    const targets = new Map();
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            (targets.get(entry.target) || []).forEach((el) => el.classList.add('is-visible'));
            io.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    els.forEach((el) => {
        const watch = el.dataset.reveal === 'image' && el.parentElement ? el.parentElement : el;
        if (!targets.has(watch)) targets.set(watch, []);
        targets.get(watch).push(el);
        io.observe(watch);
    });
}

/* ---------------- Subtle parallax (large screens, motion allowed) ---------------- */
function initParallax() {
    const els = [...document.querySelectorAll('[data-parallax]')];
    const allowed = window.matchMedia('(prefers-reduced-motion: no-preference) and (min-width: 768px)');
    if (!els.length || !allowed.matches) return;
    let ticking = false;
    const update = () => {
        const vh = window.innerHeight;
        els.forEach((el) => {
            const r = el.parentElement.getBoundingClientRect();
            if (r.bottom < 0 || r.top > vh) return;
            const speed = parseFloat(el.dataset.parallax) || 0.12;
            // The 1.08 scale leaves 4% spare on each side; never shift further than that,
            // or the photo's own edge slides into its frame (seen on tablets).
            const limit = Math.max(0, r.height * 0.04 - 1);
            const raw = (r.top + r.height / 2 - vh / 2) * -speed;
            const offset = Math.max(-limit, Math.min(limit, raw));
            el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0) scale(1.08)`;
        });
        ticking = false;
    };
    window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    update();
}

/* ---------------- Count-up for factual figures ---------------- */
function initCounters() {
    const els = document.querySelectorAll('[data-count]');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!els.length || reduce || !('IntersectionObserver' in window)) return; // final values are already in the HTML
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target; io.unobserve(el);
            const target = parseInt(el.dataset.count, 10); const start = performance.now(); const dur = 1400;
            const step = (now) => {
                const p = Math.min((now - start) / dur, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step);
            };
            el.textContent = '0';
            requestAnimationFrame(step);
        });
    }, { threshold: 0.6 });
    els.forEach((el) => io.observe(el));
}

/**
 * Home hero slideshow: whole slides (photo + copy) move sideways by themselves every 6 s, always forwards.
 * A copy of the first slide sits after the last one: the show slides onto that copy, then jumps (without
 * animation) back to the real first slide, so it never rewinds through every slide. Previous / next buttons
 * appear on hover; using one restarts the 6 s wait. It waits while keyboard focus is inside and while the tab is hidden. Off for reduced motion.
 */
Alpine.data('heroCarousel', (count) => ({
    index: 0,
    count,
    timer: null,
    focused: false,
    jumping: false,
    stopped: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    init() {
        if (this.count > 1) this.appendFirstSlideCopy();
        this.start();
        document.addEventListener('visibilitychange', () => (document.hidden ? this.stop() : this.start()));
        // Fetch the other slides' photos shortly after load so they are ready before they slide in.
        setTimeout(() => this.$el.querySelectorAll('img[loading="lazy"]').forEach((img) => { img.loading = 'eager'; }), 1200);
    },
    appendFirstSlideCopy() {
        const copy = this.$refs.track.firstElementChild.cloneNode(true);
        [copy, ...copy.querySelectorAll('*')].forEach((el) => [...el.attributes]
            .filter((attr) => /^(x-|:|@)/.test(attr.name))
            .forEach((attr) => el.removeAttribute(attr.name)));
        copy.setAttribute('aria-hidden', 'true');
        copy.inert = true;
        copy.querySelector('h1')?.setAttribute('role', 'presentation');
        this.$refs.track.appendChild(copy);
    },
    start() {
        if (this.count < 2 || this.timer) return;
        this.timer = setInterval(() => {
            if (this.focused || this.stopped || document.hidden) return;
            if (this.index >= this.count) { this.loopBack(); return; }
            this.index += 1;
        }, 6000);
    },
    stop() { clearInterval(this.timer); this.timer = null; },
    next() { this.move(1); },
    previous() { this.move(-1); },
    move(step) {
        if (this.jumping || this.index >= this.count) return; // still wrapping round
        this.stop();
        this.start();
        if (this.stopped) { this.index = (this.index + step + this.count) % this.count; return; } // reduced motion: no slide, so no copy
        if (this.index + step < 0) { this.jumpTo(this.count, () => { this.index = this.count - 1; }); return; }
        this.index += step;
    },
    // After sliding onto the copy of the first slide, jump to the real one without animation.
    loopBack() {
        if (this.index >= this.count) this.jumpTo(0);
    },
    jumpTo(index, afterwards = () => {}) {
        this.jumping = true;
        this.index = index;
        this.$nextTick(() => {
            this.$refs.track.getBoundingClientRect();
            requestAnimationFrame(() => { this.jumping = false; afterwards(); });
        });
    },
}));

/**
 * Featured products slider: the row glides left at a constant speed without stopping, like a marquee.
 * The cards are rendered twice; once the row has moved by one full set it wraps back by exactly that
 * distance, which looks identical, so the motion is seamless and endless. No on-screen controls.
 * Stays still when every card already fits, while keyboard focus is inside, and for reduced motion.
 */
Alpine.data('productSlider', (count) => ({
    count,
    offset: 0,
    loopWidth: 0,
    fits: true,
    focused: false,
    speed: 40, // pixels per second
    stopped: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    init() {
        // The copies are only for the loop: keep them out of the keyboard tab order.
        this.$el.querySelectorAll('[data-slider-copy] a, [data-slider-copy] button').forEach((el) => el.setAttribute('tabindex', '-1'));
        this.measure();
        new ResizeObserver(() => this.measure()).observe(this.$el);
        let last = performance.now();
        const frame = (now) => {
            const elapsed = Math.min(now - last, 100); // a long gap (hidden tab) must not jump the row
            last = now;
            if (!this.fits && !this.focused && !this.stopped && this.loopWidth > 0) {
                this.offset = (this.offset + (this.speed * elapsed) / 1000) % this.loopWidth;
                this.$refs.track.style.transform = `translate3d(${-this.offset}px, 0, 0)`;
            }
            requestAnimationFrame(frame);
        };
        requestAnimationFrame(frame);
    },
    measure() {
        const track = this.$refs.track;
        const copy = track.querySelector('[data-slider-copy]');
        if (!copy) return;
        // Distance from the first card to its copy = one full set of cards including gaps.
        this.loopWidth = copy.offsetLeft - track.firstElementChild.offsetLeft;
        this.fits = this.loopWidth <= this.$el.clientWidth + 1;
        if (this.fits) {
            this.offset = 0;
            track.style.transform = '';
        } else {
            this.offset %= this.loopWidth;
        }
    },
}));

document.documentElement.classList.add('js');
document.addEventListener('DOMContentLoaded', () => { renderIcons(); initReveal(); initParallax(); initCounters(); });
Alpine.start();
