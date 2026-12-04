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

const initialiseProjectFilters = () => {
    const filterButtons = [...document.querySelectorAll('[data-project-filter]')];
    const projectCards = [...document.querySelectorAll('[data-project-card]')];
    const projectSummaries = [...document.querySelectorAll('.project-caption[data-project-card]')];
    const emptyState = document.querySelector('[data-project-empty]');
    const resultLabel = document.querySelector('[data-project-result]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!filterButtons.length) {
        return;
    }

    const categoryFor = (category) => {
        const normalized = category.toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();

        if (normalized.includes('automation')) {
            return 'automation';
        }

        if (normalized.includes('video') || normalized.includes('editing') || normalized.includes('film')) {
            return 'video-editing';
        }

        if (normalized.includes('pubmat') || normalized.includes('publication') || normalized.includes('design') || normalized.includes('graphic')) {
            return 'pubmats-design';
        }

        if (normalized.includes('photography') || normalized.includes('photo')) {
            return 'photography';
        }

        if (normalized.includes('web') || normalized.includes('software') || normalized.includes('development') || normalized.includes('programming') || normalized.includes('website')) {
            return 'web';
        }

        return normalized.replaceAll(' ', '-');
    };

    const matchesCategory = (projectCategory, selectedCategory) => {
        if (selectedCategory === 'all') {
            return true;
        }

        const normalizedCategory = projectCategory.toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();

        if (selectedCategory === 'internship') {
            return normalizedCategory.includes('internship') || normalizedCategory.includes('intern');
        }

        return categoryFor(projectCategory) === selectedCategory;
    };

    const selectCategory = (category, selectedButton) => {
        filterButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button === selectedButton));
        });

        projectCards.forEach((card) => {
            const shouldShow = matchesCategory(card.dataset.projectCategory || '', category);

            if (shouldShow) {
                card.hidden = false;
                card.setAttribute('aria-hidden', 'false');

                if (!prefersReducedMotion) {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(6px)';
                    requestAnimationFrame(() => {
                        card.style.opacity = '1';
                        card.style.transform = '';
                    });
                }
            } else if (!card.hidden) {
                card.setAttribute('aria-hidden', 'true');

                if (prefersReducedMotion) {
                    card.hidden = true;
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(6px)';
                    window.setTimeout(() => {
                        if (card.getAttribute('aria-hidden') === 'true') {
                            card.hidden = true;
                        }
                    }, 200);
                }
            }
        });

        const visibleCount = projectSummaries.filter((summary) => {
            return matchesCategory(summary.dataset.projectCategory || '', category);
        }).length;

        if (resultLabel) {
            resultLabel.textContent = `${visibleCount} ${visibleCount === 1 ? 'project' : 'projects'}`;
        }

        if (emptyState) {
            emptyState.hidden = visibleCount > 0;
        }
    };

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => selectCategory(button.dataset.projectFilter, button));
    });

    const selectedButton = filterButtons.find((button) => button.getAttribute('aria-pressed') === 'true') || filterButtons[0];
    selectCategory(selectedButton.dataset.projectFilter, selectedButton);
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseProjectFilters, { once: true });
} else {
    initialiseProjectFilters();
}

const initialiseProjectCarousels = () => {
    document.querySelectorAll('[data-project-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        const slides = [...carousel.querySelectorAll('[data-carousel-slide]')];
        const previousButton = carousel.querySelector('[data-carousel-prev]');
        const nextButton = carousel.querySelector('[data-carousel-next]');
        const status = carousel.querySelector('[data-carousel-status]');

        if (!track || !slides.length || !previousButton || !nextButton || !status) {
            return;
        }

        let activeIndex = 0;
        carousel.classList.add('project-carousel-enhanced');

        const visibleSlideCount = () => {
            const configuredCount = Number.parseInt(getComputedStyle(carousel).getPropertyValue('--carousel-visible-items'), 10);

            return Math.min(slides.length, configuredCount || 3);
        };

        const showSlides = (index = activeIndex) => {
            const visibleCount = visibleSlideCount();
            const maxStartIndex = Math.max(0, slides.length - visibleCount);
            const slideWidth = slides[0].getBoundingClientRect().width;
            const gap = Number.parseFloat(getComputedStyle(track).gap) || 0;

            activeIndex = Math.max(0, Math.min(index, maxStartIndex));
            track.style.transform = `translate3d(-${activeIndex * (slideWidth + gap)}px, 0, 0)`;

            slides.forEach((slide, slideIndex) => {
                const isVisible = slideIndex >= activeIndex && slideIndex < activeIndex + visibleCount;

                slide.setAttribute('aria-hidden', String(!isVisible));
                slide.inert = !isVisible;
            });

            previousButton.disabled = activeIndex === 0;
            nextButton.disabled = activeIndex >= maxStartIndex;
            status.textContent = `${activeIndex + 1}–${Math.min(activeIndex + visibleCount, slides.length)} / ${slides.length}`;
            previousButton.closest('.project-carousel-controls').hidden = slides.length <= visibleCount;
        };

        previousButton.addEventListener('click', () => showSlides(activeIndex - 1));
        nextButton.addEventListener('click', () => showSlides(activeIndex + 1));
        carousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showSlides(activeIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                showSlides(activeIndex + 1);
            }
        });

        showSlides(0);
        window.addEventListener('resize', () => showSlides(), { passive: true });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseProjectCarousels, { once: true });
} else {
    initialiseProjectCarousels();
}

const initialiseParallax = () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const parallaxSections = [...document.querySelectorAll('.hero-section, .section-block')];

    if (prefersReducedMotion || !parallaxSections.length) {
        return;
    }

    let animationFrame = null;

    const updateParallax = () => {
        parallaxSections.forEach((section) => {
            const bounds = section.getBoundingClientRect();
            const sectionCenter = bounds.top + bounds.height / 2;
            const distanceFromCenter = window.innerHeight / 2 - sectionCenter;
            const parallaxOffset = Math.max(-44, Math.min(44, distanceFromCenter * 0.055));

            section.style.setProperty('--parallax-offset', `${parallaxOffset.toFixed(1)}px`);
        });

        animationFrame = null;
    };

    const scheduleParallaxUpdate = () => {
        if (animationFrame !== null) {
            return;
        }

        animationFrame = window.requestAnimationFrame(updateParallax);
    };

    window.addEventListener('scroll', scheduleParallaxUpdate, { passive: true });
    window.addEventListener('resize', scheduleParallaxUpdate, { passive: true });
    scheduleParallaxUpdate();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseParallax, { once: true });
} else {
    initialiseParallax();
}
