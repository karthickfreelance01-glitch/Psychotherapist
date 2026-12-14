(() => {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(pointer: fine)').matches;

    const nav = document.querySelector('.site-nav');
    const backTop = document.querySelector('.back-top');
    const onScroll = () => {
        const y = window.scrollY;
        nav?.classList.toggle('scrolled', y > 20);
        backTop?.classList.toggle('show', y > 600);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    backTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    const revealEls = document.querySelectorAll('[data-reveal], .video-frame');
    if ('IntersectionObserver' in window && !reduceMotion) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => entry.target.classList.add('is-visible'), delay);
                io.unobserve(entry.target);
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach((el) => io.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    if (finePointer && !reduceMotion) {
        document.querySelectorAll('[data-tilt]').forEach((card) => {
            const max = parseFloat(card.dataset.tilt) || 8;
            if (!card.querySelector('.tilt-glare')) {
                const glare = document.createElement('span');
                glare.className = 'tilt-glare';
                card.appendChild(glare);
            }
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width;
                const py = (e.clientY - r.top) / r.height;
                card.classList.add('tilting');
                card.style.setProperty('--ty', `${(px - 0.5) * max * 2}deg`);
                card.style.setProperty('--tx', `${(0.5 - py) * max * 2}deg`);
                card.style.setProperty('--gx', `${px * 100}%`);
                card.style.setProperty('--gy', `${py * 100}%`);
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('tilting');
                card.style.setProperty('--tx', '0deg');
                card.style.setProperty('--ty', '0deg');
            });
        });

        document.querySelectorAll('.scene3d').forEach((scene) => {
            const inner = scene.querySelector('.scene-inner');
            const host = scene.closest('section, .auth-art') || scene;
            host.addEventListener('mousemove', (e) => {
                const r = host.getBoundingClientRect();
                const px = (e.clientX - r.left) / r.width - 0.5;
                const py = (e.clientY - r.top) / r.height - 0.5;
                inner.style.setProperty('--ry', `${-14 + px * 22}deg`);
                inner.style.setProperty('--rx', `${8 - py * 16}deg`);
            });
            host.addEventListener('mouseleave', () => {
                inner.style.removeProperty('--ry');
                inner.style.removeProperty('--rx');
            });
        });
    }

    const counters = document.querySelectorAll('[data-count]');
    const runCounter = (el) => {
        const target = parseFloat(el.dataset.count);
        const prefix = el.dataset.prefix || '';
        const suffix = el.dataset.suffix || '';
        const duration = 1600;
        const start = performance.now();
        const fmt = (n) => prefix + Math.round(n).toLocaleString('en-IN') + suffix;
        if (reduceMotion) { el.textContent = fmt(target); return; }
        const tick = (now) => {
            const p = Math.min((now - start) / duration, 1);
            el.textContent = fmt(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };
    if ('IntersectionObserver' in window) {
        const co = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) { runCounter(entry.target); co.unobserve(entry.target); }
            });
        }, { threshold: 0.5 });
        counters.forEach((el) => co.observe(el));
    } else {
        counters.forEach(runCounter);
    }

    document.querySelectorAll('.ring-fg[data-progress]').forEach((ring) => {
        const r = ring.r.baseVal.value;
        const c = 2 * Math.PI * r;
        ring.style.strokeDasharray = c;
        ring.style.strokeDashoffset = c;
        requestAnimationFrame(() => setTimeout(() => {
            ring.style.strokeDashoffset = c * (1 - parseFloat(ring.dataset.progress) / 100);
        }, 200));
    });

    document.querySelectorAll('.player').forEach((player) => {
        const video = player.querySelector('video');
        const overlay = player.querySelector('.player-overlay');
        if (!video || !overlay) return;
        overlay.addEventListener('click', () => {
            video.setAttribute('controls', '');
            video.play();
        });
        video.addEventListener('play', () => player.classList.add('playing'));
        video.addEventListener('ended', () => {
            player.classList.remove('playing');
            video.removeAttribute('controls');
        });
    });

    if (finePointer && !reduceMotion) {
        document.querySelectorAll('.video-card').forEach((card) => {
            const video = card.querySelector('.thumb-video');
            if (!video || card.classList.contains('is-static')) return;
            card.addEventListener('mouseenter', () => {
                card.classList.add('previewing');
                video.play().catch(() => {});
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('previewing');
                video.pause();
                video.currentTime = 0.5;
            });
        });
    }

    document.querySelectorAll('[data-scroll-play]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            const target = document.querySelector(btn.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            const overlay = target.querySelector('.player-overlay');
            setTimeout(() => overlay?.click(), 700);
        });
    });

    document.querySelectorAll('.pw-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => document.body.classList.toggle('sidebar-open'));
    });
    document.querySelector('.sidebar-backdrop')?.addEventListener('click', () => document.body.classList.remove('sidebar-open'));

    const stack = document.createElement('div');
    stack.className = 'toast-stack';
    stack.setAttribute('aria-live', 'polite');
    document.body.appendChild(stack);
    window.showToast = (message, icon = 'fa-check') => {
        const t = document.createElement('div');
        t.className = 'toast-x';
        t.innerHTML = `<i class="fa-solid ${icon}"></i><span></span>`;
        t.querySelector('span').textContent = message;
        stack.appendChild(t);
        setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 400); }, 3200);
    };

    document.querySelectorAll('form[data-demo]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }
            const btn = form.querySelector('[type="submit"]');
            const original = btn?.innerHTML;
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Please wait…';
            }
            setTimeout(() => {
                window.showToast(form.dataset.demo || 'Saved successfully');
                if (form.dataset.redirect) {
                    setTimeout(() => { window.location.href = form.dataset.redirect; }, 700);
                } else if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = original;
                }
            }, 700);
        });
    });

    document.querySelectorAll('[data-toast]').forEach((el) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            window.showToast(el.dataset.toast);
        });
    });

    document.querySelectorAll('[data-chars]').forEach((input) => {
        const out = document.getElementById(input.dataset.chars);
        const max = input.getAttribute('maxlength');
        const update = () => { if (out) out.textContent = `${input.value.length}${max ? ' / ' + max : ''}`; };
        input.addEventListener('input', update);
        update();
    });

    document.querySelectorAll('[data-preview]').forEach((input) => {
        const targets = input.dataset.preview.split(',').map((id) => document.getElementById(id.trim()));
        const update = () => targets.forEach((t) => { if (t) t.textContent = input.value || input.placeholder; });
        input.addEventListener('input', update);
    });

    document.querySelectorAll('[data-filter-table]').forEach((input) => {
        const table = document.querySelector(input.dataset.filterTable);
        input.addEventListener('input', () => {
            const q = input.value.trim().toLowerCase();
            table?.querySelectorAll('tbody tr').forEach((tr) => {
                tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    });

    document.querySelectorAll('[data-filter-status]').forEach((select) => {
        const table = document.querySelector(select.dataset.filterStatus);
        select.addEventListener('change', () => {
            const v = select.value.toLowerCase();
            table?.querySelectorAll('tbody tr').forEach((tr) => {
                tr.style.display = !v || (tr.dataset.status || '').toLowerCase() === v ? '' : 'none';
            });
        });
    });
})();
