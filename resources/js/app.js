function initScrollReveals(instantMorph = false) {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;

    if (instantMorph || !('IntersectionObserver' in window)) {
        items.forEach((el) => {
            el.classList.remove('reveal-on-scroll');
            el.classList.add('is-visible');
        });
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const delay = entry.target.getAttribute('data-reveal-delay');
                    if (delay) {
                        entry.target.style.transitionDelay = `${delay}ms`;
                    }
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.05,
            rootMargin: '0px 0px -10px 0px',
        }
    );

    items.forEach((el) => {
        if (!el.classList.contains('is-visible')) {
            el.classList.add('reveal-on-scroll');
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                requestAnimationFrame(() => el.classList.add('is-visible'));
            } else {
                observer.observe(el);
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', () => initScrollReveals(false));
document.addEventListener('livewire:navigated', () => initScrollReveals(false));
document.addEventListener('livewire:initialized', () => {
    if (window.Livewire) {
        window.Livewire.hook('morph.updated', () => {
            initScrollReveals(true);
        });
    }
});
