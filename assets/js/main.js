/* ============================================================
   Wicaksana Digital - Main JavaScript
   ============================================================ */

(function () {
    'use strict';

    /* ---- Mobile menu toggle ---- */
    const toggle   = document.getElementById('menu-toggle');
    const menu     = document.getElementById('mobile-menu');
    const iconOpen  = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');

    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            const isOpen = !menu.classList.contains('hidden');
            menu.classList.toggle('hidden', isOpen);
            iconOpen.classList.toggle('hidden', !isOpen);
            iconClose.classList.toggle('hidden', isOpen);
            toggle.setAttribute('aria-expanded', String(!isOpen));
        });

        // Close menu on outside click
        document.addEventListener('click', function (e) {
            if (!toggle.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
                iconOpen.classList.remove('hidden');
                iconClose.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Close menu on resize to desktop
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 768) {
                menu.classList.add('hidden');
                iconOpen.classList.remove('hidden');
                iconClose.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ---- Scroll-reveal with IntersectionObserver ---- */
    function initScrollReveal() {
        const elements = document.querySelectorAll('[data-reveal]');
        if (!elements.length) return;

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const el    = entry.target;
                    const delay = el.dataset.delay || '0';
                    el.style.animationDelay = delay + 'ms';
                    el.classList.add('animate-fade-in-up');
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.12 });

        elements.forEach(function (el) {
            el.style.opacity = '0';
            observer.observe(el);
        });
    }

    /* ---- Sticky header shadow on scroll ---- */
    function initStickyHeader() {
        const header = document.querySelector('header');
        if (!header) return;
        window.addEventListener('scroll', function () {
            if (window.scrollY > 10) {
                header.classList.add('shadow-md');
                header.classList.remove('shadow-sm');
            } else {
                header.classList.remove('shadow-md');
                header.classList.add('shadow-sm');
            }
        }, { passive: true });
    }

    /* ---- Smooth anchor scroll ---- */
    function initAnchorScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    const offset = 72; // navbar height
                    const top    = target.getBoundingClientRect().top + window.scrollY - offset;
                    window.scrollTo({ top: top, behavior: 'smooth' });
                }
            });
        });
    }

    /* ---- Contact form basic validation ---- */
    function initContactForm() {
        const form = document.getElementById('contact-form');
        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const name    = form.querySelector('[name="nama"]');
            const email   = form.querySelector('[name="email"]');
            const message = form.querySelector('[name="pesan"]');
            const btn     = form.querySelector('button[type="submit"]');
            let valid = true;

            [name, email, message].forEach(function (field) {
                if (!field) return;
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    valid = false;
                } else {
                    field.classList.remove('border-red-500');
                }
            });

            if (!valid) {
                showAlert(form, 'Harap isi semua kolom yang wajib diisi.', 'error');
                return;
            }

            // Redirect to WhatsApp with message
            const waNum = '62895361262940';
            const text  = encodeURIComponent(
                'Halo Wicaksana Digital,\n\nNama: ' + name.value +
                '\nEmail: ' + email.value +
                '\nPesan: ' + message.value
            );
            window.open('https://wa.me/' + waNum + '?text=' + text, '_blank');

            btn.textContent = 'Pesan Terkirim!';
            btn.disabled    = true;
            setTimeout(function () {
                btn.textContent = 'Kirim Pesan';
                btn.disabled    = false;
                form.reset();
            }, 3000);
        });
    }

    function showAlert(parent, msg, type) {
        let existing = parent.querySelector('.form-alert');
        if (existing) existing.remove();
        const div = document.createElement('div');
        div.className = 'form-alert mt-3 px-4 py-3 rounded-lg text-sm font-medium ' +
            (type === 'error' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-green-50 text-green-700 border border-green-200');
        div.textContent = msg;
        parent.appendChild(div);
        setTimeout(function () { div.remove(); }, 4000);
    }

    /* ---- Init all ---- */
    document.addEventListener('DOMContentLoaded', function () {
        initScrollReveal();
        initStickyHeader();
        initAnchorScroll();
        initContactForm();
    });

})();
