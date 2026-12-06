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

const initialiseGlassSpotlights = () => {
    document.querySelectorAll('.glass-card, .git-entry, .project-caption, .credentials-card, .about-card, .experience-photos figure').forEach((glassElement) => {
        glassElement.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse') {
                return;
            }

            const bounds = glassElement.getBoundingClientRect();
            glassElement.style.setProperty('--mx', `${event.clientX - bounds.left}px`);
            glassElement.style.setProperty('--my', `${event.clientY - bounds.top}px`);
        }, { passive: true });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseGlassSpotlights, { once: true });
} else {
    initialiseGlassSpotlights();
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
        const viewport = carousel.querySelector('.project-carousel-viewport');
        const previousButton = carousel.querySelector('[data-carousel-prev]');
        const nextButton = carousel.querySelector('[data-carousel-next]');
        const status = carousel.querySelector('[data-carousel-status]');

        if (!track || !viewport || !slides.length || !previousButton || !nextButton || !status) {
            return;
        }

        const projectName = carousel.getAttribute('aria-label') || 'Project';
        let activeIndex = 0;
        let animatedPosition = 0;
        let animationFrame = 0;
        const reduceMotionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
        let reduceMotion = reduceMotionPreference.matches;
        const EASE = 0.05;
        const PERSPECTIVE = 1400;
        const DEPTH_STEP = 110;
        const ROTATE_DEG = 16;
        const OVERLAP = 0.66;
        const DESKTOP_STAGE_HEIGHT = 500;
        const MOBILE_STAGE_HEIGHT = 350;
        const clamp = (index) => Math.max(0, Math.min(index, slides.length - 1));

        carousel.classList.add('project-carousel-enhanced');
        carousel.setAttribute('role', 'region');
        carousel.setAttribute('tabindex', '0');
        if (!carousel.hasAttribute('aria-label')) {
            carousel.setAttribute('aria-label', `${projectName} image carousel`);
        }
        viewport.style.perspective = `${PERSPECTIVE}px`;

        if (slides.length === 1) {
            carousel.classList.add('project-carousel-single');
        }

        const stageHeight = () => window.matchMedia('(max-width: 640px)').matches
            ? MOBILE_STAGE_HEIGHT
            : DESKTOP_STAGE_HEIGHT;

        const slideWidths = () => slides.map((slide) => {
            const image = slide.querySelector('img');
            const sourceWidth = image?.naturalWidth || Number(image?.getAttribute('width')) || 1;
            const sourceHeight = image?.naturalHeight || Number(image?.getAttribute('height')) || 1;

            return stageHeight() * sourceWidth / sourceHeight;
        });

        const centersForWidths = (widths) => {
            let previousWidthTotal = 0;

            return widths.map((width) => {
                const center = previousWidthTotal + width / 2;
                previousWidthTotal += width * OVERLAP;

                return center;
            });
        };

        const centerAt = (position, centers) => {
            const lowerIndex = Math.floor(position);
            const upperIndex = Math.min(Math.ceil(position), centers.length - 1);
            const progress = position - lowerIndex;

            return centers[lowerIndex] + (centers[upperIndex] - centers[lowerIndex]) * progress;
        };

        const updateStageHeight = () => {
            viewport.style.height = `${stageHeight()}px`;
            slides.forEach((slide) => {
                const image = slide.querySelector('img');
                if (image) {
                    image.style.height = `${stageHeight()}px`;
                }
            });
        };

        const selectSlide = (index) => {
            activeIndex = clamp(index);
            status.textContent = `${Math.max(1, activeIndex)}-${Math.min(slides.length, activeIndex + 2)} / ${slides.length}`;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === activeIndex;
                const image = slide.querySelector('img');

                slide.setAttribute('aria-label', `Image ${slideIndex + 1} of ${slides.length}`);
                slide.setAttribute('aria-hidden', String(Math.abs(slideIndex - activeIndex) > 2));
                slide.inert = Math.abs(slideIndex - activeIndex) > 2;

                if (image) {
                    image.loading = isActive ? 'eager' : 'lazy';
                }
            });

            previousButton.disabled = activeIndex === 0;
            nextButton.disabled = activeIndex === slides.length - 1;
            previousButton.closest('.project-carousel-controls').hidden = slides.length <= 1;
        };

        const animateSlides = () => {
            animatedPosition += (activeIndex - animatedPosition) * (reduceMotion ? 1 : EASE);
            const widths = slideWidths();
            const centers = centersForWidths(widths);
            const activeCenter = centerAt(animatedPosition, centers);

            slides.forEach((slide, slideIndex) => {
                const distance = slideIndex - animatedPosition;
                const depth = Math.min(Math.abs(distance), 3);
                const rotation = Math.max(-1, Math.min(1, -distance)) * Math.min(depth, 1.4) * ROTATE_DEG;
                const scale = 1 - depth * 0.04;
                const horizontalOffset = centers[slideIndex] - activeCenter;

                slide.style.height = `${stageHeight()}px`;
                slide.style.transform = `translate3d(calc(-50% + ${horizontalOffset}px), 0, ${-depth * DEPTH_STEP}px) rotateY(${rotation}deg) scale(${scale})`;
                slide.style.opacity = depth < .5 ? '1' : depth < 1.5 ? '.62' : depth < 2.5 ? '.28' : '0';
                slide.style.zIndex = String(100 - Math.round(depth * 10));
            });

            animationFrame = window.requestAnimationFrame(animateSlides);
        };

        const selectAndAnimate = (index) => {
            const nextIndex = clamp(index);
            if (nextIndex !== activeIndex) {
                selectSlide(nextIndex);
            }
        };

        previousButton.addEventListener('click', () => selectAndAnimate(activeIndex - 1));
        nextButton.addEventListener('click', () => selectAndAnimate(activeIndex + 1));
        carousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                selectAndAnimate(activeIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                selectAndAnimate(activeIndex + 1);
            }
        });

        let pointerStartX = null;
        viewport.addEventListener('pointerdown', (event) => {
            pointerStartX = event.clientX;
        }, { passive: true });
        viewport.addEventListener('pointerup', (event) => {
            if (pointerStartX === null) {
                return;
            }

            const swipeDistance = event.clientX - pointerStartX;
            if (Math.abs(swipeDistance) > 45) {
                selectAndAnimate(activeIndex + (swipeDistance < 0 ? 1 : -1));
            }
            pointerStartX = null;
        }, { passive: true });
        viewport.addEventListener('pointercancel', () => {
            pointerStartX = null;
        }, { passive: true });

        slides.forEach((slide) => {
            slide.addEventListener('click', () => selectAndAnimate(slides.indexOf(slide)));
            slide.querySelector('img')?.addEventListener('load', updateStageHeight);
        });

        reduceMotionPreference.addEventListener('change', (event) => {
            reduceMotion = event.matches;
            if (reduceMotion) {
                animatedPosition = activeIndex;
            }
        });

        updateStageHeight();
        selectSlide(activeIndex);
        animationFrame = window.requestAnimationFrame(animateSlides);
        window.addEventListener('resize', () => {
            updateStageHeight();
        }, { passive: true });
        window.addEventListener('pagehide', () => window.cancelAnimationFrame(animationFrame), { once: true });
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
