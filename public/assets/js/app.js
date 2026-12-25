(function () {
    'use strict';

    var STORAGE_KEY = 'mihir_portfolio_theme';
    var root = document.documentElement;

    function getPreferredTheme() {
        try {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved === 'dark' || saved === 'light') {
                return saved;
            }
        } catch (e) {}

        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            return 'dark';
        }
        return 'light';
    }

    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        var btn = document.getElementById('theme-toggle');
        if (btn) {
            var label = btn.querySelector('.theme-label');
            if (label) {
                label.textContent = theme === 'dark' ? 'Light' : 'Dark';
            }
            btn.setAttribute('aria-label', 'Switch to ' + (theme === 'dark' ? 'light' : 'dark') + ' theme');
            btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        }
    }

    applyTheme(getPreferredTheme());

    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(root.getAttribute('data-theme') || getPreferredTheme());

        var themeBtn = document.getElementById('theme-toggle');
        if (themeBtn) {
            themeBtn.addEventListener('click', function () {
                var current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                try {
                    localStorage.setItem(STORAGE_KEY, next);
                } catch (e) {}
                applyTheme(next);
            });
        }

        var menuBtn = document.getElementById('menu-toggle');
        var navLinks = document.getElementById('primary-nav-links');
        if (menuBtn && navLinks) {
            menuBtn.addEventListener('click', function () {
                var isOpen = navLinks.classList.toggle('open');
                menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            navLinks.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    navLinks.classList.remove('open');
                    menuBtn.setAttribute('aria-expanded', 'false');
                });
            });
        }

        // Client-side progressive enhancement for contact form
        var contactForm = document.getElementById('contact-form');
        if (contactForm) {
            contactForm.addEventListener('submit', function (event) {
                var name = contactForm.querySelector('[name="name"]');
                var email = contactForm.querySelector('[name="email"]');
                var subject = contactForm.querySelector('[name="subject"]');
                var message = contactForm.querySelector('[name="message"]');
                var hasError = false;

                contactForm.querySelectorAll('.client-error').forEach(function (el) {
                    el.remove();
                });

                function showError(input, text) {
                    hasError = true;
                    var err = document.createElement('div');
                    err.className = 'field-error client-error';
                    err.textContent = text;
                    input.parentNode.appendChild(err);
                }

                if (name && name.value.trim().length < 2) {
                    showError(name, 'Please enter your name (at least 2 characters).');
                }
                if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
                    showError(email, 'Please enter a valid email address.');
                }
                if (subject && subject.value.trim().length < 3) {
                    showError(subject, 'Please enter a subject (at least 3 characters).');
                }
                if (message && message.value.trim().length < 10) {
                    showError(message, 'Please enter a message (at least 10 characters).');
                }

                if (hasError) {
                    event.preventDefault();
                }
            });
        }

        // Lightbox gallery for project screenshots
        var galleryTriggers = document.querySelectorAll('.gallery-trigger');
        if (galleryTriggers.length > 0) {
            var modal = document.createElement('div');
            modal.className = 'lightbox';
            modal.setAttribute('role', 'dialog');
            modal.setAttribute('aria-modal', 'true');
            modal.setAttribute('aria-label', 'Project Screenshot Gallery');
            modal.innerHTML =
                '<div class="lightbox-dialog">' +
                    '<div class="lightbox-media"><img src="" alt=""></div>' +
                    '<div class="lightbox-bar">' +
                        '<div class="lightbox-caption"></div>' +
                        '<div class="lightbox-controls">' +
                            '<button type="button" class="btn btn-secondary btn-sm lightbox-prev" aria-label="Previous screenshot">Prev</button>' +
                            '<span class="lightbox-counter" style="font-size:0.84rem;color:var(--text-muted);"></span>' +
                            '<button type="button" class="btn btn-secondary btn-sm lightbox-next" aria-label="Next screenshot">Next</button>' +
                            '<button type="button" class="btn btn-primary btn-sm lightbox-close" aria-label="Close gallery">Close</button>' +
                        '</div>' +
                    '</div>' +
                '</div>';
            document.body.appendChild(modal);

            var lbImg = modal.querySelector('.lightbox-media img');
            var lbCap = modal.querySelector('.lightbox-caption');
            var lbCounter = modal.querySelector('.lightbox-counter');
            var lbPrev = modal.querySelector('.lightbox-prev');
            var lbNext = modal.querySelector('.lightbox-next');
            var lbClose = modal.querySelector('.lightbox-close');

            var items = [];
            var currentIndex = 0;
            var lastFocused = null;

            function renderSlide() {
                if (!items.length) return;
                var item = items[currentIndex];
                lbImg.src = item.src;
                lbImg.alt = item.alt || '';
                lbCap.textContent = item.caption || item.alt || '';
                lbCounter.textContent = (currentIndex + 1) + ' / ' + items.length;
                var multi = items.length > 1;
                lbPrev.style.display = multi ? '' : 'none';
                lbNext.style.display = multi ? '' : 'none';
                lbCounter.style.display = multi ? '' : 'none';
            }

            function closeModal() {
                modal.classList.remove('open');
                if (lastFocused) {
                    lastFocused.focus();
                }
            }

            galleryTriggers.forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    try {
                        items = JSON.parse(trigger.getAttribute('data-gallery-images') || '[]');
                    } catch (e) {
                        items = [];
                    }
                    if (!items.length) return;
                    currentIndex = parseInt(trigger.getAttribute('data-gallery-index') || '0', 10) || 0;
                    lastFocused = trigger;
                    renderSlide();
                    modal.classList.add('open');
                    lbClose.focus();
                });
            });

            lbPrev.addEventListener('click', function () {
                currentIndex = (currentIndex - 1 + items.length) % items.length;
                renderSlide();
            });

            lbNext.addEventListener('click', function () {
                currentIndex = (currentIndex + 1) % items.length;
                renderSlide();
            });

            lbClose.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });

            document.addEventListener('keydown', function (e) {
                if (!modal.classList.contains('open')) return;
                if (e.key === 'Escape') closeModal();
                if (e.key === 'ArrowLeft' && items.length > 1) {
                    currentIndex = (currentIndex - 1 + items.length) % items.length;
                    renderSlide();
                }
                if (e.key === 'ArrowRight' && items.length > 1) {
                    currentIndex = (currentIndex + 1) % items.length;
                    renderSlide();
                }
            });
        }
    });
})();
