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
    CreditCard, XCircle, RefreshCw,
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
    ArrowUpRight, Images, ArrowDown, CreditCard, XCircle, RefreshCw,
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

document.documentElement.classList.add('js');
document.addEventListener('DOMContentLoaded', () => { renderIcons(); initReveal(); initParallax(); initCounters(); });
Alpine.start();
