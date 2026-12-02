const initialiseScrollReveals = () => {
    const revealItems = [...document.querySelectorAll('[data-reveal]')];
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion || !('IntersectionObserver' in window) || !revealItems.length) {
        return;
    }

    const observer = new IntersectionObserver((entries, activeObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            const revealItem = entry.target;

            revealItem.style.opacity = '1';
            revealItem.style.transform = 'translate3d(0, 0, 0)';
            activeObserver.unobserve(revealItem);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -36px 0px',
    });

    revealItems.forEach((revealItem, index) => {
        revealItem.style.opacity = '0';
        revealItem.style.transform = 'translate3d(0, 18px, 0)';
        revealItem.style.transition = 'opacity 650ms cubic-bezier(.2,.65,.3,1), transform 650ms cubic-bezier(.2,.65,.3,1)';
        revealItem.style.transitionDelay = `${(index % 3) * 80}ms`;
        revealItem.style.willChange = 'opacity, transform';
        revealItem.addEventListener('transitionend', (event) => {
            if (event.target !== revealItem || event.propertyName !== 'opacity') {
                return;
            }

            revealItem.style.opacity = '';
            revealItem.style.transform = '';
            revealItem.style.transition = '';
            revealItem.style.transitionDelay = '';
            revealItem.style.willChange = '';
        }, { once: true });
        observer.observe(revealItem);
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseScrollReveals, { once: true });
} else {
    initialiseScrollReveals();
}
