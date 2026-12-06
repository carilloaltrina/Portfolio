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
    document.querySelectorAll('.glass-card, .git-entry, .project-caption, .credentials-card, .experience-photos figure').forEach((glassElement) => {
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

const initialiseCertificateCarousel = () => {
    document.querySelectorAll('.credentials-card ul').forEach((track) => {
        const carousel = document.createElement('div');
        const slides = [...track.querySelectorAll('li')];
        const certificateImageSources = [...track.parentElement.querySelectorAll('[data-certificate-image-source]')];
        const previousButton = document.createElement('button');
        const nextButton = document.createElement('button');
        const controls = document.createElement('div');
        const dots = document.createElement('div');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let activeIndex = 0;
        let autoplayTimer = null;
        let pointerStartX = null;

        if (!slides.length || !track.parentElement) {
            return;
        }

        certificateImageSources.forEach((source) => {
            const imageSlide = document.createElement('li');
            const title = document.createElement('strong');
            const caption = document.createElement('span');

            title.textContent = source.dataset.certificateImageCaption || 'Certificate image';
            caption.textContent = 'Certificate document';
            imageSlide.dataset.certificateImageUrl = source.dataset.certificateImageUrl;
            imageSlide.dataset.certificateImageAlt = source.dataset.certificateImageAlt || title.textContent;
            imageSlide.append(title, caption);
            track.append(imageSlide);
            slides.push(imageSlide);
        });

        carousel.className = 'certificate-carousel';
        carousel.setAttribute('data-certificate-carousel', '');
        carousel.setAttribute('aria-label', 'Certificates');
        carousel.setAttribute('aria-roledescription', 'carousel');
        carousel.tabIndex = 0;
        track.classList.add('certificate-track');
        track.setAttribute('data-certificate-track', '');
        track.setAttribute('aria-live', 'polite');
        track.parentElement.insertBefore(carousel, track);
        carousel.append(track);

        const photoThemes = ['ai', 'security', 'database'];
        slides.forEach((slide, slideIndex) => {
            const title = slide.querySelector('strong')?.textContent?.trim() || '';
            const issuerAndYear = slide.querySelector('span')?.textContent?.trim() || '';
            const yearMatch = issuerAndYear.match(/(20\d{2})\s*$/);
            const year = yearMatch?.[1] || '';
            const issuer = yearMatch
                ? issuerAndYear.slice(0, yearMatch.index).replace(/[\s\W]+$/u, '')
                : issuerAndYear;
            const photo = document.createElement('div');
            const content = document.createElement('div');
            const yearChip = document.createElement('span');
            const titleHeading = document.createElement('h4');
            const tearLine = document.createElement('div');
            const issuerText = document.createElement('p');

            slide.className = `certificate-ticket certificate-ticket--${slideIndex + 1}`;
            slide.classList.add('glass-card');
            slide.dataset.depthReveal = 'card';
            slide.setAttribute('data-certificate-slide', '');
            slide.setAttribute('role', 'group');
            slide.setAttribute('aria-roledescription', 'slide');
            slide.setAttribute('aria-label', `Certificate ${slideIndex + 1} of ${slides.length}`);
            slide.addEventListener('pointermove', (event) => {
                if (event.pointerType !== 'mouse') {
                    return;
                }

                const bounds = slide.getBoundingClientRect();
                slide.style.setProperty('--mx', `${event.clientX - bounds.left}px`);
                slide.style.setProperty('--my', `${event.clientY - bounds.top}px`);
            }, { passive: true });
            photo.className = `certificate-photo certificate-photo--${photoThemes[slideIndex % photoThemes.length]}`;
            photo.setAttribute('aria-hidden', 'true');
            if (slide.dataset.certificateImageUrl) {
                const certificateImage = document.createElement('img');
                photo.classList.add('certificate-photo--document');
                certificateImage.src = slide.dataset.certificateImageUrl;
                certificateImage.alt = slide.dataset.certificateImageAlt || title;
                certificateImage.loading = 'lazy';
                certificateImage.decoding = 'async';
                photo.replaceChildren(certificateImage);
                photo.setAttribute('aria-hidden', 'false');
            }
            content.className = 'certificate-card-content';
            yearChip.className = 'certificate-year';
            yearChip.textContent = year;
            titleHeading.textContent = title;
            tearLine.className = 'certificate-tear-line';
            tearLine.setAttribute('aria-hidden', 'true');
            issuerText.className = 'certificate-issuer';
            issuerText.textContent = issuer;
            content.append(yearChip, titleHeading, tearLine, issuerText);
            slide.replaceChildren(photo, content);
        });

        controls.className = 'certificate-controls';
        previousButton.className = 'certificate-arrow';
        previousButton.type = 'button';
        previousButton.setAttribute('aria-label', 'Previous certificate');
        previousButton.textContent = '←';
        nextButton.className = 'certificate-arrow';
        nextButton.type = 'button';
        nextButton.setAttribute('aria-label', 'Next certificate');
        nextButton.textContent = '→';
        dots.className = 'certificate-dots';
        dots.setAttribute('role', 'group');
        dots.setAttribute('aria-label', 'Choose a certificate');

        const dotButtons = slides.map((slide, slideIndex) => {
            const dot = document.createElement('button');
            dot.className = 'certificate-dot';
            dot.type = 'button';
            dot.setAttribute('data-certificate-dot', '');
            dot.setAttribute('aria-label', `Show certificate ${slideIndex + 1}`);
            dot.setAttribute('aria-current', String(slideIndex === 0));
            dot.addEventListener('click', () => selectSlide(slideIndex));
            dots.append(dot);

            return dot;
        });

        controls.append(previousButton, dots, nextButton);
        carousel.append(controls);

        const selectSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                let offset = slideIndex - activeIndex;
                if (offset > slides.length / 2) {
                    offset -= slides.length;
                } else if (offset < -slides.length / 2) {
                    offset += slides.length;
                }

                const distance = Math.abs(offset);
                slide.style.transform = `translate3d(calc(-50% + ${offset * 70}%), 0, -${distance * 160}px) rotateY(${-offset * 38}deg) scale(${1 - distance * .08})`;
                slide.style.opacity = String(1 - distance * .4);
                slide.style.filter = distance === 0 ? 'none' : 'brightness(.55) blur(1.5px)';
                slide.style.zIndex = String(10 - distance);
                slide.setAttribute('aria-hidden', String(distance > 0));
                slide.inert = distance > 0;
                dotButtons[slideIndex].setAttribute('aria-current', String(slideIndex === activeIndex));
            });
        };

        previousButton.addEventListener('click', () => selectSlide(activeIndex - 1));
        nextButton.addEventListener('click', () => selectSlide(activeIndex + 1));
        carousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                selectSlide(activeIndex - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                selectSlide(activeIndex + 1);
            }
        });
        carousel.addEventListener('pointerdown', (event) => {
            pointerStartX = event.clientX;
        }, { passive: true });
        carousel.addEventListener('pointerup', (event) => {
            if (pointerStartX === null) {
                return;
            }

            const swipeDistance = event.clientX - pointerStartX;
            if (Math.abs(swipeDistance) > 45) {
                selectSlide(activeIndex + (swipeDistance < 0 ? 1 : -1));
            }
            pointerStartX = null;
        }, { passive: true });
        carousel.addEventListener('pointercancel', () => {
            pointerStartX = null;
        }, { passive: true });

        const updateAutoplay = () => {
            if (autoplayTimer !== null) {
                window.clearInterval(autoplayTimer);
                autoplayTimer = null;
            }

            if (!reducedMotion.matches) {
                autoplayTimer = window.setInterval(() => selectSlide(activeIndex + 1), 3200);
            }
        };

        reducedMotion.addEventListener('change', updateAutoplay);
        selectSlide(activeIndex);
        updateAutoplay();
        window.addEventListener('pagehide', () => {
            if (autoplayTimer !== null) {
                window.clearInterval(autoplayTimer);
            }
        }, { once: true });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseCertificateCarousel, { once: true });
} else {
    initialiseCertificateCarousel();
}

const initialiseSectionDetails = () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealItems = [...document.querySelectorAll('.skills-section [data-depth-reveal], .credentials-section [data-depth-reveal], .about-section [data-depth-reveal]')];
    const navLinks = [...document.querySelectorAll('.nav-links a[href^="#"]')];
    const navSections = navLinks
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);
    const parallaxSections = [...document.querySelectorAll('.skills-section, .credentials-section, .about-section')];

    document.querySelectorAll('.about-contact-card .about-copy').forEach((aboutCopy) => {
        const education = aboutCopy.querySelector('.project-org');
        const location = aboutCopy.querySelector('.project-tools');
        if (!education || !location) {
            return;
        }

        const educationItems = education.textContent.trim().split(/\s*(?:\u00c2\u00b7|\u00b7)\s*/u);
        const pills = document.createElement('div');
        pills.className = 'about-pills';
        pills.setAttribute('aria-label', 'Education and location');

        [educationItems[0], educationItems[1], location.textContent.trim().replace(/^\/\/\s*/, '')]
            .filter(Boolean)
            .forEach((label) => {
                const pill = document.createElement('span');
                pill.className = 'about-pill';
                pill.textContent = label;
                pills.append(pill);
            });

        education.replaceWith(pills);
        location.remove();
    });

    if (!reducedMotion && 'IntersectionObserver' in window && revealItems.length) {
        const revealObserver = new IntersectionObserver((entries, activeObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                const revealItem = entry.target;
                revealItem.style.opacity = '1';
                revealItem.style.filter = 'blur(0)';
                revealItem.style.translate = '0 0';
                revealItem.style.scale = '1';
                activeObserver.unobserve(revealItem);
            });
        }, { threshold: .12, rootMargin: '0px 0px -36px 0px' });

        revealItems.forEach((revealItem, index) => {
            const revealDirection = revealItem.dataset.depthReveal;
            revealItem.style.opacity = '0';
            revealItem.style.filter = 'blur(10px)';
            revealItem.style.translate = revealDirection === 'left' ? '-36px 0' : revealDirection === 'right' ? '36px 0' : '0 70px';
            revealItem.style.scale = '.95';
            revealItem.style.transition = 'opacity 700ms cubic-bezier(.2,.8,.2,1), filter 700ms cubic-bezier(.2,.8,.2,1), translate 700ms cubic-bezier(.2,.8,.2,1), scale 700ms cubic-bezier(.2,.8,.2,1)';
            revealItem.style.transitionDelay = `${(index % 5) * 90}ms`;
            revealObserver.observe(revealItem);
        });
    }

    if ('IntersectionObserver' in window && navSections.length) {
        const navObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                navLinks.forEach((link) => {
                    const isCurrent = link.getAttribute('href') === `#${entry.target.id}`;
                    link.classList.toggle('is-active', isCurrent);
                    if (isCurrent) {
                        link.setAttribute('aria-current', 'location');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });
            });
        }, { rootMargin: '-35% 0px -55% 0px' });

        navSections.forEach((section) => navObserver.observe(section));
    }

    if (!reducedMotion && parallaxSections.length) {
        let animationFrame = null;
        const updateGhostParallax = () => {
            parallaxSections.forEach((section) => {
                const bounds = section.getBoundingClientRect();
                const sectionCenter = bounds.top + bounds.height / 2;
                const offset = Math.max(-34, Math.min(34, (window.innerHeight / 2 - sectionCenter) * .035));
                section.style.setProperty('--ghost-shift', `${offset.toFixed(1)}px`);
            });
            animationFrame = null;
        };
        const scheduleGhostParallax = () => {
            if (animationFrame === null) {
                animationFrame = window.requestAnimationFrame(updateGhostParallax);
            }
        };

        window.addEventListener('scroll', scheduleGhostParallax, { passive: true });
        window.addEventListener('resize', scheduleGhostParallax, { passive: true });
        scheduleGhostParallax();
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseSectionDetails, { once: true });
} else {
    initialiseSectionDetails();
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
            carousel.setAttribute('aria-label', `${projectName} media carousel`);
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
            const video = slide.querySelector('video');
            const driveVideo = slide.querySelector('[data-drive-video]');
            const sourceWidth = image?.naturalWidth || video?.videoWidth || (driveVideo ? 16 : Number(image?.getAttribute('width')) || 1);
            const sourceHeight = image?.naturalHeight || video?.videoHeight || (driveVideo ? 9 : Number(image?.getAttribute('height')) || 1);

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
                const video = slide.querySelector('video');
                if (image) {
                    image.style.height = `${stageHeight()}px`;
                }
                if (video) {
                    video.style.height = `${stageHeight()}px`;
                }
                const driveVideo = slide.querySelector('[data-drive-video]');
                if (driveVideo) {
                    driveVideo.style.height = `${stageHeight()}px`;
                }
            });
        };

        let carouselIsVisible = false;
        const syncActiveVideoPlayback = () => {
            slides.forEach((slide, slideIndex) => {
                const video = slide.querySelector('video');
                const driveVideo = slide.querySelector('[data-drive-video]');
                if (!video && !driveVideo) {
                    return;
                }

                const isActiveAndVisible = carouselIsVisible && slideIndex === activeIndex;

                if (driveVideo) {
                    const embedUrl = isActiveAndVisible ? driveVideo.dataset.driveVideoUrl : 'about:blank';
                    if (driveVideo.src !== embedUrl) {
                        driveVideo.src = embedUrl;
                    }
                }

                if (!video) {
                    return;
                }

                if (isActiveAndVisible && !reduceMotion) {
                    video.muted = true;
                    video.playsInline = true;
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            });
        };

        if ('IntersectionObserver' in window) {
            const carouselVisibilityObserver = new IntersectionObserver(([entry]) => {
                carouselIsVisible = entry.isIntersecting;
                syncActiveVideoPlayback();
            }, { threshold: 0.15 });
            carouselVisibilityObserver.observe(carousel);
        } else {
            carouselIsVisible = true;
        }

        const selectSlide = (index) => {
            activeIndex = clamp(index);
            status.textContent = `${Math.max(1, activeIndex)}-${Math.min(slides.length, activeIndex + 2)} / ${slides.length}`;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === activeIndex;
                const image = slide.querySelector('img');

                const mediaLabel = slide.querySelector('video, [data-drive-video]') ? 'Video' : 'Image';
                slide.setAttribute('aria-label', `${mediaLabel} ${slideIndex + 1} of ${slides.length}`);
                slide.setAttribute('aria-hidden', String(Math.abs(slideIndex - activeIndex) > 2));
                slide.inert = Math.abs(slideIndex - activeIndex) > 2;

                if (image) {
                    image.loading = isActive ? 'eager' : 'lazy';
                }
            });

            syncActiveVideoPlayback();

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
            slide.querySelector('video')?.addEventListener('loadedmetadata', updateStageHeight, { once: true });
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
