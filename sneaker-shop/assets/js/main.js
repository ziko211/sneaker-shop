// ============================================================
// SNEAKER SHOP - Main JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- MOBILE NAV TOGGLE ----
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            mainNav.classList.toggle('open');
            navToggle.classList.toggle('active');
        });
    }

    // ---- QUANTITY SELECTORS ----
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.parentElement.querySelector('.qty-input');
            if (!input) return;
            let val = parseInt(input.value) || 1;
            if (this.dataset.action === 'increase') val = Math.min(val + 1, 99);
            if (this.dataset.action === 'decrease') val = Math.max(val - 1, 1);
            input.value = val;
        });
    });

    // ---- CART QUANTITY LIVE UPDATE ----
    document.querySelectorAll('.cart-qty-input').forEach(input => {
        input.addEventListener('change', function () {
            let val = parseInt(this.value) || 1;
            if (val < 1) val = 1;
            if (val > 99) val = 99;
            this.value = val;
        });
    });

    // ---- PRICE RANGE SLIDER ----
    const priceRange = document.getElementById('priceRange');
    const priceDisplay = document.getElementById('priceDisplay');
    if (priceRange && priceDisplay) {
        priceRange.addEventListener('input', function () {
            priceDisplay.textContent = 'DH 0 - DH ' + this.value;
        });
    }

    // ---- ALERT AUTO DISMISS ----
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // ---- PRODUCT CARD HOVER EFFECTS ----
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', function () {
            this.style.zIndex = '10';
        });
        card.addEventListener('mouseleave', function () {
            this.style.zIndex = '';
        });
    });

    // ---- STICKY HEADER SHADOW ----
    const header = document.querySelector('.main-header');
    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                header.style.boxShadow = '0 4px 24px rgba(0,0,0,0.12)';
            } else {
                header.style.boxShadow = '0 2px 16px rgba(0,0,0,0.08)';
            }
        });
    }

    // ---- NEWSLETTER FORM ----
    const newsletterBtn = document.querySelector('.newsletter-form button');
    const newsletterInput = document.querySelector('.newsletter-form input');
    if (newsletterBtn && newsletterInput) {
        newsletterBtn.addEventListener('click', function () {
            const email = newsletterInput.value.trim();
            if (email && email.includes('@')) {
                newsletterInput.value = '';
                newsletterBtn.textContent = '✓ Subscribed!';
                newsletterBtn.style.background = '#1a7c40';
                setTimeout(() => {
                    newsletterBtn.textContent = 'Subscribe';
                    newsletterBtn.style.background = '';
                }, 3000);
            }
        });
    }

    // ---- SMOOTH SCROLL FOR ANCHOR LINKS ----
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ---- ADD TO CART ANIMATION ----
    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.addEventListener('click', function () {
            const original = this.textContent;
            this.textContent = '✓ Added!';
            this.style.background = '#1a7c40';
            setTimeout(() => {
                this.textContent = original;
                this.style.background = '';
            }, 1500);
        });
    });

    // ---- CONFIRM DELETE ----
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm || 'Are you sure?')) {
                e.preventDefault();
            }
        });
    });

    // ---- ADMIN SIDEBAR TOGGLE (MOBILE) ----
    const adminToggle = document.getElementById('adminSidebarToggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    if (adminToggle && adminSidebar) {
        adminToggle.addEventListener('click', function () {
            adminSidebar.style.transform = adminSidebar.style.transform === 'translateX(0px)' ? '' : 'translateX(0)';
        });
    }

    // ---- IMAGE PREVIEW FOR ADMIN FORMS ----
    const imgUrlInput = document.getElementById('productImage');
    const imgPreview = document.getElementById('imagePreview');
    if (imgUrlInput && imgPreview) {
        imgUrlInput.addEventListener('input', function () {
            if (this.value) {
                imgPreview.src = this.value;
                imgPreview.style.display = 'block';
            } else {
                imgPreview.style.display = 'none';
            }
        });
    }

    // ---- FADE IN ON SCROLL (INTERSECTION OBSERVER) ----
    const fadeEls = document.querySelectorAll('.product-card, .stat-card, .feature-item, .category-card');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        fadeEls.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    }
});
