<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff7fa">
    <meta name="description" content="Altrina Carillo's work, multimedia projects, tools, and experience.">
    <title>Altrina Carillo — Portfolio</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@1,400;1,500&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
                --font-serif: 'Playfair Display', Georgia, serif;
                --color-paper: #fff7fa;
                --color-ink: #402d36;
                --color-blush: #edacc3;
            }
            html { scroll-padding-top: 2rem; }
            body { min-width: 320px; }
        </style>
    @endif
</head>
<body class="relative min-w-[320px] overflow-x-hidden bg-paper font-sans text-ink antialiased selection:bg-blush selection:text-ink">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-40 -top-32 size-[34rem] rounded-full bg-[#f6d5e2]/65 blur-3xl"></div>
        <div class="absolute -right-48 top-[38rem] size-[38rem] rounded-full bg-[#e9def3]/65 blur-3xl"></div>
        <div class="absolute -bottom-48 left-1/3 size-[32rem] rounded-full bg-[#f9e5eb]/70 blur-3xl"></div>
    </div>

    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <header class="sticky top-3 z-20 mt-3 rounded-2xl border border-white/80 bg-white/65 px-4 shadow-[0_12px_40px_rgba(111,66,86,.08)] backdrop-blur-2xl sm:px-6">
            <div class="flex min-h-16 items-center justify-between gap-4">
                <a href="#home" class="flex shrink-0 items-center gap-3" aria-label="Altrina Carillo home">
                    <span class="grid size-10 place-items-center rounded-full border border-white/80 bg-[#f1cedb]/75 text-sm font-bold tracking-tight text-ink shadow-sm">AC</span>
                    <span class="hidden text-sm font-semibold tracking-tight sm:inline">Altrina Carillo</span>
                </a>
                <nav aria-label="Main navigation" class="flex items-center gap-1 text-xs font-medium text-ink/65 sm:gap-2 sm:text-sm">
                    <a class="rounded-full px-3 py-2 transition hover:bg-white/70 hover:text-ink sm:px-4" href="#work">Work</a>
                    <a class="rounded-full px-3 py-2 transition hover:bg-white/70 hover:text-ink sm:px-4" href="#projects">Projects</a>
                    <a class="rounded-full px-3 py-2 transition hover:bg-white/70 hover:text-ink sm:px-4" href="#about">About</a>
                </nav>
                <a href="#about" class="hidden rounded-full bg-ink px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#70445b] sm:inline-flex sm:text-sm">Get in touch <span class="ml-2" aria-hidden="true">&nearr;</span></a>
            </div>
        </header>

        <main id="home">
            <section class="grid gap-12 py-16 sm:py-24 lg:grid-cols-[1.2fr_.8fr] lg:items-center lg:gap-16 lg:py-28">
                <div>
                    <p class="mb-7 inline-flex items-center gap-2.5 rounded-full border border-white/80 bg-white/55 px-4 py-2 text-xs font-semibold uppercase tracking-[.16em] text-ink/60 shadow-sm backdrop-blur-xl"><span class="size-2 rounded-full bg-[#be7892]"></span> Work · Creative projects · About</p>
                    <h1 class="max-w-4xl text-[clamp(3.5rem,9vw,8.5rem)] font-medium leading-[.88] tracking-[-.075em]">A collection<br>of things I&rsquo;ve<br><span class="font-serif italic font-normal tracking-[-.07em] text-[#a45f7b]">made &amp; learned.</span></h1>
                    <div class="mt-10 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                        <p class="max-w-xl text-base leading-relaxed text-ink/65 sm:text-lg">I&rsquo;m Altrina. This is my space for sharing my work experience, multimedia projects, creative experiments, and the tools I use along the way.</p>
                        <a href="#projects" class="group flex size-12 shrink-0 items-center justify-center rounded-full border border-white/80 bg-white/65 text-xl shadow-md backdrop-blur-xl transition hover:-rotate-45 hover:bg-white" aria-label="Scroll to projects">&darr;</a>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-2 text-xs font-medium text-ink/60 sm:text-sm">
                        <span class="rounded-full border border-white/80 bg-white/45 px-3 py-2 backdrop-blur-lg">Video editing</span>
                        <span class="rounded-full border border-white/80 bg-white/45 px-3 py-2 backdrop-blur-lg">Photography</span>
                        <span class="rounded-full border border-white/80 bg-white/45 px-3 py-2 backdrop-blur-lg">Automation workflows</span>
                    </div>
                </div>
                <aside class="relative min-h-[370px] overflow-hidden rounded-[2rem] border border-white/85 bg-white/35 p-6 shadow-[0_24px_70px_rgba(111,66,86,.12)] backdrop-blur-2xl sm:min-h-[440px] sm:p-8" aria-label="Portfolio highlights">
                    <div class="absolute -right-10 -top-14 size-64 rounded-full border border-white/80 sm:size-80"></div>
                    <div class="absolute -right-1 top-5 size-52 rounded-full border border-white/70 sm:size-64"></div>
                    <div class="absolute left-7 top-7 grid size-14 rotate-[-9deg] place-items-center rounded-2xl border border-white/80 bg-[#f0cddb]/80 text-2xl shadow-lg backdrop-blur-xl sm:left-9 sm:top-9 sm:size-16">&#10022;</div>
                    <p class="absolute right-7 top-9 text-right text-[10px] font-semibold leading-relaxed tracking-[.18em] text-ink/45 sm:right-9 sm:top-10 sm:text-xs">CREATIVE<br>CURIOUS<br>ALWAYS LEARNING</p>
                    <div class="absolute bottom-7 left-7 right-7 rounded-2xl border border-white/90 bg-white/65 p-5 shadow-[0_14px_45px_rgba(111,66,86,.1)] backdrop-blur-2xl sm:bottom-9 sm:left-9 sm:right-9 sm:p-6">
                        <div class="mb-5 flex items-center justify-between"><span class="text-xs font-semibold uppercase tracking-[.16em] text-ink/50">Currently building</span><span class="size-2.5 rounded-full bg-[#be7892] ring-4 ring-[#be7892]/15"></span></div>
                        <p class="text-2xl font-medium leading-tight tracking-tight sm:text-3xl">Creative work,<br>organized in one place.</p>
                        <div class="mt-6 flex flex-wrap gap-2 border-t border-ink/10 pt-4 text-[10px] font-semibold uppercase tracking-[.1em] text-ink/45 sm:text-xs"><span>Work history</span><span>·</span><span>Media</span><span>·</span><span>Tools</span></div>
                    </div>
                </aside>
            </section>

            <section id="work" class="scroll-mt-28 border-t border-white/80 py-16 sm:py-24">
                <div class="mb-9 flex flex-col gap-4 sm:mb-12 sm:flex-row sm:items-end sm:justify-between">
                    <div><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">01 · Work &amp; experience</p><h2 class="text-4xl font-medium tracking-[-.06em] sm:text-6xl">Where I&rsquo;ve worked.</h2></div>
                    <p class="max-w-sm text-sm leading-relaxed text-ink/55">Roles, responsibilities, and experience. Add or update entries in the Supabase <code class="rounded bg-white/70 px-1.5 py-0.5">work_experiences</code> table.</p>
                </div>
                @if (! $supabaseDatabaseIsConfigured)
                    <div class="rounded-3xl border border-white/85 bg-white/45 p-6 text-sm leading-relaxed text-ink/60 shadow-sm backdrop-blur-xl sm:p-8">Connect Supabase to show your work history here. Your role, organization, dates, and description will appear as timeline cards.</div>
                @elseif ($experiences->isEmpty())
                    <div class="rounded-3xl border border-white/85 bg-white/45 p-6 text-sm leading-relaxed text-ink/60 shadow-sm backdrop-blur-xl sm:p-8">No experience entries yet. Add your first role in Supabase to fill out this section.</div>
                @else
                    <div class="grid gap-4 lg:grid-cols-2">
                        @foreach ($experiences as $experience)
                            <article class="rounded-3xl border border-white/85 bg-white/55 p-6 shadow-[0_12px_36px_rgba(111,66,86,.07)] backdrop-blur-xl sm:p-8">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"><div><p class="text-xs font-semibold uppercase tracking-[.14em] text-[#a45f7b]">{{ $experience->organization }}</p><h3 class="mt-2 text-xl font-semibold tracking-tight sm:text-2xl">{{ $experience->role }}</h3></div><span class="w-fit rounded-full border border-white/90 bg-white/65 px-3 py-1.5 text-xs font-medium text-ink/55">{{ $experience->start_date->format('M Y') }} — {{ $experience->is_current ? 'Present' : ($experience->end_date?->format('M Y') ?? '') }}</span></div>
                                @if ($experience->location)<p class="mt-2 text-sm text-ink/45">{{ $experience->location }}</p>@endif
                                <p class="mt-5 whitespace-pre-line text-sm leading-relaxed text-ink/65">{{ $experience->description }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section id="projects" class="scroll-mt-28 border-t border-white/80 py-16 sm:py-24">
                <div class="mb-9 flex flex-col gap-5 sm:mb-12">
                    <div><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">02 · Multimedia &amp; projects</p><h2 class="text-4xl font-medium tracking-[-.06em] sm:text-6xl">A flexible canvas.</h2></div>
                    <nav class="sticky top-20 z-10 -mx-2 overflow-x-auto border-b border-ink/10 bg-paper/85 px-2 backdrop-blur-xl" aria-label="Project categories">
                        <div class="flex min-w-max gap-6 sm:gap-8" role="tablist">
                            <button class="border-b-2 border-[#a45f7b] px-1 py-4 text-xs font-semibold text-ink transition sm:text-sm" type="button" role="tab" aria-selected="true" aria-controls="project-gallery" data-project-tab="all">All work</button>
                            <button class="border-b-2 border-transparent px-1 py-4 text-xs font-semibold text-ink/55 transition hover:border-[#a45f7b]/40 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a45f7b] sm:text-sm" type="button" role="tab" aria-selected="false" aria-controls="project-gallery" data-project-tab="publication-materials">Publication Materials</button>
                            <button class="border-b-2 border-transparent px-1 py-4 text-xs font-semibold text-ink/55 transition hover:border-[#a45f7b]/40 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a45f7b] sm:text-sm" type="button" role="tab" aria-selected="false" aria-controls="project-gallery" data-project-tab="video-editing">Video Edits</button>
                            <button class="border-b-2 border-transparent px-1 py-4 text-xs font-semibold text-ink/55 transition hover:border-[#a45f7b]/40 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a45f7b] sm:text-sm" type="button" role="tab" aria-selected="false" aria-controls="project-gallery" data-project-tab="automation-software">Automation / Software</button>
                        </div>
                    </nav>
                    <p class="max-w-2xl text-sm leading-relaxed text-ink/55">Photos, video edits, automation diagrams, and more. Upload media to Supabase Storage, then add its file path to a project asset.</p>
                </div>
                @if (! $supabaseDatabaseIsConfigured)
                    <div class="rounded-3xl border border-white/85 bg-white/45 p-6 text-sm leading-relaxed text-ink/60 shadow-sm backdrop-blur-xl sm:p-8">Connect Supabase to show your projects here. Media cards keep their original proportions, so portrait photos display in full instead of being cropped.</div>
                @else
                    <div id="project-gallery" class="columns-1 gap-5 sm:columns-2 xl:columns-3" role="tabpanel" aria-label="All work">
                        @foreach ($projects as $project)
                            <article class="mb-5 inline-block w-full break-inside-avoid overflow-hidden rounded-[1.7rem] border border-white/90 bg-white/50 p-3 shadow-[0_14px_42px_rgba(111,66,86,.09)] backdrop-blur-xl transition duration-200" data-project-card data-project-category="{{ $project->category }}">
                                @foreach ($project->assets as $asset)
                                    @if ($asset->public_url)
                                        <figure class="mb-3 overflow-hidden rounded-[1.2rem] bg-[#f6e9ef]/70">
                                            @if ($asset->asset_type === 'video')
                                                <video class="h-auto max-h-[78vh] w-full object-contain" controls preload="metadata" aria-label="{{ $asset->alt_text ?: $project->title }}"><source src="{{ $asset->public_url }}"></video>
                                            @else
                                                <img class="h-auto w-full object-contain" src="{{ $asset->public_url }}" alt="{{ $asset->alt_text ?: $project->title }}" loading="lazy">
                                            @endif
                                            @if ($asset->caption)<figcaption class="px-4 py-3 text-xs leading-relaxed text-ink/55">{{ $asset->caption }}</figcaption>@endif
                                        </figure>
                                    @endif
                                @endforeach
                                <div class="p-3 sm:p-4">
                                    <div class="flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-[.14em] text-[#a45f7b]"><span>{{ $project->category }}</span>@if ($project->completed_at)<span class="text-ink/30">·</span><span class="text-ink/45">{{ $project->completed_at->format('Y') }}</span>@endif</div>
                                    <h3 class="mt-2 text-xl font-semibold tracking-tight">{{ $project->title }}</h3>
                                    @if ($project->client_name)<p class="mt-1 text-xs text-ink/45">{{ $project->client_name }}</p>@endif
                                    <p class="mt-3 text-sm leading-relaxed text-ink/65">{{ $project->summary }}</p>
                                    @if ($project->description)<p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-ink/55">{{ $project->description }}</p>@endif
                                    @if ($project->project_url)<a class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-[#8b536c] hover:text-ink" href="{{ $project->project_url }}" target="_blank" rel="noreferrer">View project <span aria-hidden="true">&nearr;</span></a>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <p class="hidden rounded-3xl border border-white/85 bg-white/45 p-6 text-sm leading-relaxed text-ink/60 shadow-sm backdrop-blur-xl sm:p-8" data-project-empty>No projects are listed in this category yet.</p>
                @endif
            </section>

            <section id="about" class="scroll-mt-28 border-t border-white/80 py-16 sm:py-24">
                <div class="mb-9 sm:mb-12"><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">03 · About &amp; contact</p><h2 class="text-4xl font-medium tracking-[-.06em] sm:text-6xl">A little more about me.</h2></div>
                <div class="grid gap-5 lg:grid-cols-[1.05fr_.95fr]">
                    <article class="rounded-[1.8rem] border border-white/90 bg-white/55 p-6 shadow-[0_14px_42px_rgba(111,66,86,.08)] backdrop-blur-2xl sm:p-9">
                        <p class="text-xs font-semibold uppercase tracking-[.16em] text-[#a45f7b]">Hello, I&rsquo;m Altrina</p>
                        <h3 class="mt-4 max-w-xl text-3xl font-medium leading-tight tracking-[-.045em] sm:text-4xl">Creative, curious, and always finding a new tool to learn.</h3>
                        <p class="mt-5 max-w-2xl text-sm leading-relaxed text-ink/65 sm:text-base">I bring together work experience, creative projects, and the tools I use to make them. I&rsquo;m interested in multimedia storytelling, video editing, photography, and practical automation workflows.</p>
                        <div class="mt-8 border-t border-ink/10 pt-6">
                            <h4 class="text-xs font-semibold uppercase tracking-[.14em] text-ink/45">Contact</h4>
                            <div class="mt-4 flex flex-col gap-3 text-sm">
                                @if ($portfolioEmail)<a class="w-fit font-medium text-[#8b536c] hover:text-ink" href="mailto:{{ $portfolioEmail }}">{{ $portfolioEmail }}</a>@endif
                                @if ($portfolioPhone)<a class="w-fit font-medium text-[#8b536c] hover:text-ink" href="tel:{{ preg_replace('/[^0-9+]/', '', $portfolioPhone) }}">{{ $portfolioPhone }}</a>@endif
                                <a class="w-fit font-medium text-[#8b536c] hover:text-ink" href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer">GitHub profile &nearr;</a>
                                @unless ($portfolioEmail || $portfolioPhone)<p class="text-ink/50">Email and phone details are being added. For now, you can connect with me through GitHub.</p>@endunless
                            </div>
                        </div>
                    </article>
                    <article class="rounded-[1.8rem] border border-white/90 bg-white/55 p-6 shadow-[0_14px_42px_rgba(111,66,86,.08)] backdrop-blur-2xl sm:p-9">
                        <div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-xs font-semibold uppercase tracking-[.16em] text-[#a45f7b]">Tools &amp; skills</p><h3 class="mt-2 text-2xl font-semibold tracking-tight">What I work with.</h3></div><span class="rounded-full bg-[#f1d8e3]/75 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.1em] text-ink/55">Managed in Supabase</span></div>
                        @if (! $supabaseDatabaseIsConfigured)
                            <p class="mt-6 rounded-2xl border border-white/90 bg-white/55 p-4 text-sm leading-relaxed text-ink/60">Connect Supabase to list your tools here. Add a skill row whenever you learn a new tool.</p>
                        @elseif ($skills->isEmpty())
                            <p class="mt-6 rounded-2xl border border-white/90 bg-white/55 p-4 text-sm leading-relaxed text-ink/60">No skills added yet. Add names and categories in the Supabase <code>skills</code> table.</p>
                        @else
                            <div class="mt-6 space-y-6">
                                @foreach ($skills as $category => $categorySkills)
                                    <div><h4 class="mb-3 text-xs font-semibold uppercase tracking-[.14em] text-ink/45">{{ $category }}</h4><div class="flex flex-wrap gap-2">@foreach ($categorySkills as $skill)<span class="rounded-full border border-white/90 bg-white/65 px-3 py-2 text-sm font-medium text-ink/70">{{ $skill->name }}@if ($skill->proficiency)<span class="ml-1.5 text-xs text-ink/40">· {{ $skill->proficiency }}</span>@endif</span>@endforeach</div></div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                </div>
            </section>
        </main>

        <footer class="flex flex-col gap-2 border-t border-white/80 py-6 text-xs text-ink/45 sm:flex-row sm:items-center sm:justify-between"><span>&copy; {{ date('Y') }} Altrina Carillo</span><span>Work · Projects · About</span><a href="#home" class="transition hover:text-ink">Back to top &uarr;</a></footer>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = [...document.querySelectorAll('[data-project-tab]')];
            const projectCards = [...document.querySelectorAll('[data-project-card]')];
            const gallery = document.querySelector('#project-gallery');
            const emptyState = document.querySelector('[data-project-empty]');

            if (!tabs.length || !gallery) {
                return;
            }

            const categoryFor = (category) => {
                const normalized = category.toLowerCase().replace(/[^a-z0-9]+/g, ' ').trim();

                if (normalized.includes('video') || normalized.includes('editing') || normalized.includes('film')) {
                    return 'video-editing';
                }

                if (normalized.includes('pubmat') || normalized.includes('publication') || normalized.includes('design') || normalized.includes('graphic')) {
                    return 'publication-materials';
                }

                if (normalized.includes('automation') || normalized.includes('web') || normalized.includes('software') || normalized.includes('development') || normalized.includes('programming') || normalized.includes('website')) {
                    return 'automation-software';
                }

                return normalized.replaceAll(' ', '-');
            };

            const selectCategory = (category, selectedTab) => {
                let visibleCount = 0;

                tabs.forEach((tab) => {
                    const isSelected = tab === selectedTab;
                    tab.setAttribute('aria-selected', String(isSelected));
                    tab.classList.toggle('border-[#a45f7b]', isSelected);
                    tab.classList.toggle('border-transparent', !isSelected);
                    tab.classList.toggle('text-ink', isSelected);
                    tab.classList.toggle('text-ink/60', !isSelected);
                });

                projectCards.forEach((card) => {
                    const shouldShow = category === 'all' || categoryFor(card.dataset.projectCategory || '') === category;

                    if (shouldShow) {
                        visibleCount += 1;
                        card.hidden = false;
                        card.setAttribute('aria-hidden', 'false');
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(6px)';
                        requestAnimationFrame(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        });
                    } else if (!card.hidden) {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(6px)';
                        card.setAttribute('aria-hidden', 'true');
                        window.setTimeout(() => {
                            if (card.getAttribute('aria-hidden') === 'true') {
                                card.hidden = true;
                            }
                        }, 200);
                    }
                });

                gallery.setAttribute('aria-label', `${selectedTab.textContent.trim()} projects`);

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            };

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => selectCategory(tab.dataset.projectTab, tab));
                tab.addEventListener('keydown', (event) => {
                    if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) {
                        return;
                    }

                    event.preventDefault();
                    const nextIndex = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
                    tabs[nextIndex].focus();
                    tabs[nextIndex].click();
                });
            });

            selectCategory('all', tabs[0]);
        });
    </script>
</body>
</html>
