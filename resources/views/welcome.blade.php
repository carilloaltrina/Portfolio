<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff7fa">
    <meta name="description" content="Altrina Carillo's portfolio: learning, building, and sharing thoughtful web experiences with Laravel and modern front-end tools.">
    <title>Altrina Carillo — Web Developer</title>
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
<body class="bg-paper font-sans text-ink antialiased selection:bg-blush selection:text-ink">
    <div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-12">
        <header class="border-b border-ink/10 py-5">
            <div class="flex items-center justify-between gap-4">
                <a href="#home" class="flex shrink-0 items-center gap-3" aria-label="Altrina Carillo home">
                    <span class="grid size-10 place-items-center rounded-full bg-ink text-sm font-bold tracking-tight text-white">AC</span>
                    <span class="text-sm font-semibold tracking-tight">Altrina Carillo</span>
                </a>
                <a href="#contact" class="rounded-full border border-ink/15 px-4 py-2.5 text-xs font-semibold transition hover:border-ink hover:bg-ink hover:text-white sm:px-5 sm:text-sm">Let&rsquo;s connect <span aria-hidden="true">&rarr;</span></a>
            </div>
            <nav aria-label="Main navigation" class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-xs text-ink/65 sm:gap-x-9 sm:text-sm">
                <a class="transition hover:text-ink" href="#work">Work</a>
                <a class="transition hover:text-ink" href="#about">About</a>
                <a class="transition hover:text-ink" href="#skills">Skills</a>
                <a class="transition hover:text-ink" href="#process">Process</a>
                <a class="transition hover:text-ink" href="#railway">Deployment</a>
            </nav>
        </header>

        <main id="home">
            <section class="grid gap-12 py-16 sm:py-24 lg:grid-cols-[1.2fr_.8fr] lg:items-center lg:gap-16 lg:py-28">
                <div>
                    <p class="mb-7 flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[.2em] text-ink/55"><span class="size-2 rounded-full bg-blush"></span> Web development learner &amp; maker</p>
                    <h1 class="max-w-4xl text-[clamp(3.5rem,9vw,8.5rem)] font-medium leading-[.88] tracking-[-.075em]">Learning by<br><span class="font-serif italic font-normal tracking-[-.07em]">building</span> for<br>the web<span class="text-blush">.</span></h1>
                    <div class="mt-10 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                        <p class="max-w-xl text-base leading-relaxed text-ink/65 sm:text-lg">Hi, I&rsquo;m Altrina. I&rsquo;m growing my web development skills by making practical, responsive projects with Laravel and modern front-end tools. This is where I share what I&rsquo;m learning and building.</p>
                        <a href="#work" class="group flex size-12 shrink-0 items-center justify-center rounded-full bg-blush text-xl transition hover:-rotate-45" aria-label="Scroll to selected work">&darr;</a>
                    </div>
                    <div class="mt-8 flex flex-wrap gap-2 text-xs font-medium text-ink/65 sm:text-sm">
                        <span class="rounded-full border border-ink/10 px-3 py-2">PHP &amp; Laravel</span>
                        <span class="rounded-full border border-ink/10 px-3 py-2">Blade &amp; Tailwind CSS</span>
                        <span class="rounded-full border border-ink/10 px-3 py-2">Git &amp; GitHub</span>
                    </div>
                </div>
                <aside class="relative min-h-[390px] overflow-hidden rounded-[2rem] bg-[#f3dce5] p-6 sm:min-h-[450px] sm:p-8" aria-label="Current learning focus">
                    <div class="absolute -right-10 -top-14 size-64 rounded-full border border-ink/10 sm:size-80"></div>
                    <div class="absolute -right-1 top-5 size-52 rounded-full border border-ink/10 sm:size-64"></div>
                    <div class="absolute left-7 top-7 grid size-14 rotate-[-9deg] place-items-center rounded-2xl bg-blush text-2xl shadow-lg sm:left-9 sm:top-9 sm:size-16">&#10022;</div>
                    <p class="absolute right-7 top-9 text-right text-xs leading-relaxed text-ink/45 sm:right-9 sm:top-10">CURIOUS<br>CREATIVE<br>ALWAYS LEARNING</p>
                    <div class="absolute bottom-7 left-7 right-7 rounded-2xl bg-paper/95 p-5 backdrop-blur sm:bottom-9 sm:left-9 sm:right-9 sm:p-6">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-[.16em] text-ink/50">What I&rsquo;m exploring</span>
                            <span class="size-2.5 rounded-full bg-blush ring-4 ring-blush/20"></span>
                        </div>
                        <p class="text-2xl font-medium leading-tight tracking-tight sm:text-3xl">From first sketch<br>to working site.</p>
                        <div class="mt-6 grid grid-cols-3 gap-2 border-t border-ink/10 pt-4 text-[10px] font-semibold uppercase tracking-[.08em] text-ink/50 sm:text-xs">
                            <span>Structure</span><span>Design</span><span>Deployment</span>
                        </div>
                    </div>
                </aside>
            </section>

            <section id="work" class="border-t border-ink/10 py-16 sm:py-24">
                <div class="mb-9 flex flex-col gap-4 sm:mb-12 sm:flex-row sm:items-end sm:justify-between">
                    <div><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">Selected work &amp; practice</p><h2 class="text-4xl font-medium tracking-[-.06em] sm:text-6xl">Things I&rsquo;ve been building.</h2></div>
                    <p class="max-w-sm text-sm leading-relaxed text-ink/55">A mix of real learning projects and clearly marked design concepts. I&rsquo;m adding to this collection as I grow.</p>
                </div>
                <div class="grid gap-7 md:grid-cols-2">
                    <article class="group md:row-span-2">
                        <a href="https://github.com/carilloaltrina/Portfolio/tree/laravel-portfolio" target="_blank" rel="noreferrer" class="block" aria-label="View the portfolio project on GitHub">
                            <div class="relative flex min-h-[380px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-[#f1dce5] p-8 sm:min-h-[520px]">
                                <div class="absolute left-7 top-7 rounded-full bg-white/70 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.14em]">Featured · In progress</div>
                                <div class="relative w-full max-w-sm rotate-[-4deg] rounded-2xl bg-[#8e5d72] p-7 text-white shadow-2xl transition duration-500 group-hover:rotate-[-1deg] group-hover:scale-[1.03] sm:p-10">
                                    <div class="mb-16 flex items-center justify-between text-xs text-white/65"><span>ALTRINA CARRILLO</span><span>01 / 01</span></div>
                                    <p class="font-serif text-5xl italic leading-[.95] tracking-tight sm:text-6xl">A little<br>work in<br>progress.</p>
                                    <div class="mt-14 flex items-center justify-between border-t border-white/20 pt-4 text-xs text-white/65"><span>Laravel · Blade · Tailwind</span><span>&nearr;</span></div>
                                    <div class="absolute -right-5 -top-5 grid size-16 place-items-center rounded-full bg-blush text-xl text-ink">&#10022;</div>
                                </div>
                            </div>
                        </a>
                        <div class="flex items-start justify-between gap-4 px-1 pt-4">
                            <div><h3 class="font-semibold">Personal portfolio website</h3><p class="mt-1 text-sm leading-relaxed text-ink/55">A responsive, single-page portfolio built with Laravel Blade and Tailwind CSS. My current focus is refining the design and learning how to deploy a Laravel app.</p><p class="mt-3 text-xs font-medium text-ink/45">Laravel 13 · PHP · Blade · Tailwind CSS · Railway (next)</p></div>
                            <a href="https://github.com/carilloaltrina/Portfolio/tree/laravel-portfolio" target="_blank" rel="noreferrer" class="grid size-10 shrink-0 place-items-center rounded-full border border-ink/15 transition hover:bg-ink hover:text-white" aria-label="View source on GitHub">&nearr;</a>
                        </div>
                    </article>

                    <article class="group">
                        <div class="relative flex min-h-[260px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-[#f4dce5] p-7 sm:min-h-[340px]">
                            <div class="absolute left-6 top-6 rounded-full bg-white/70 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.14em]">Self-initiated concept</div>
                            <div class="flex w-full max-w-[290px] rotate-[4deg] items-center gap-4 rounded-[1.4rem] bg-[#fff8fa] p-5 shadow-xl transition duration-500 group-hover:rotate-0 group-hover:scale-[1.03]">
                                <div class="grid size-12 shrink-0 place-items-center rounded-2xl bg-[#d998b2] text-xl">&#9788;</div><div class="min-w-0 flex-1"><p class="text-[10px] uppercase tracking-[.15em] text-ink/45">little rituals</p><p class="mt-1 truncate text-lg font-medium">A softer morning</p></div><span class="text-xl">&rarr;</span>
                            </div>
                            <div class="absolute bottom-7 right-8 rotate-[-8deg] rounded-xl bg-[#ead3df] px-4 py-3 text-xs shadow-md">take it slow &#9729;</div>
                        </div>
                        <div class="px-1 pt-4"><h3 class="font-semibold">Daylight — mindful routine app</h3><p class="mt-1 text-sm leading-relaxed text-ink/55">A visual concept for a calm daily-planning experience. This practice piece explores soft colors, simple hierarchy, and making a small screen feel welcoming.</p><p class="mt-3 text-xs font-medium text-ink/45">Concept only · UI exploration · Mobile-first</p></div>
                    </article>

                    <article class="group">
                        <div class="relative flex min-h-[260px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-[#e9e0ed] p-7 sm:min-h-[340px]">
                            <div class="absolute left-6 top-6 rounded-full bg-white/70 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.14em]">Self-initiated concept</div>
                            <div class="relative w-full max-w-[310px] rounded-xl bg-[#fff8fa] p-5 shadow-xl transition duration-500 group-hover:-translate-y-2 sm:p-6">
                                <div class="mb-8 flex gap-1.5"><span class="size-2 rounded-full bg-[#e7a698]"></span><span class="size-2 rounded-full bg-[#e3c478]"></span><span class="size-2 rounded-full bg-[#9fb991]"></span></div>
                                <p class="text-xs text-ink/45">GOOD THINGS, GROWN WELL</p><p class="mt-2 font-serif text-4xl italic tracking-tight">Rooted in<br>the everyday.</p>
                                <div class="mt-7 flex items-center justify-between border-t border-ink/10 pt-3 text-[10px] text-ink/45"><span>SHOP THE COLLECTION</span><span>&nearr;</span></div>
                            </div>
                        </div>
                        <div class="px-1 pt-4"><h3 class="font-semibold">Common Ground — local shop concept</h3><p class="mt-1 text-sm leading-relaxed text-ink/55">A landing-page concept for a small home-and-garden shop. The exercise focuses on clear product storytelling and a friendly storefront layout.</p><p class="mt-3 text-xs font-medium text-ink/45">Concept only · E-commerce layout · Web design</p></div>
                    </article>
                </div>
            </section>

            <section id="about" class="grid gap-10 border-t border-ink/10 py-16 sm:py-24 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
                <div><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">A little about me</p><h2 class="text-4xl font-medium leading-[1.02] tracking-[-.06em] sm:text-6xl">Curious by nature.<br><span class="font-serif italic font-normal">Learning by doing.</span></h2></div>
                <div class="grid gap-8 sm:grid-cols-2 sm:gap-10">
                    <div class="space-y-4 text-base leading-relaxed text-ink/65 sm:text-lg"><p>I&rsquo;m Altrina, an aspiring web developer who enjoys turning ideas into clear, useful web experiences. I learn best by building, reviewing what works, and improving the details.</p><p>This portfolio is my first step toward sharing that process: a real Laravel app, a responsive pink visual system, and a deployment path I&rsquo;m learning to manage.</p></div>
                    <div><p class="mb-4 text-xs font-semibold uppercase tracking-[.16em] text-ink/45">What matters to me</p><ul class="space-y-3 text-sm"><li class="flex justify-between border-b border-ink/10 pb-3"><span>Clear, accessible interfaces</span><span class="text-ink/40">01</span></li><li class="flex justify-between border-b border-ink/10 pb-3"><span>Responsive layouts</span><span class="text-ink/40">02</span></li><li class="flex justify-between border-b border-ink/10 pb-3"><span>Learning through practice</span><span class="text-ink/40">03</span></li><li class="flex justify-between border-b border-ink/10 pb-3"><span>Small details, done carefully</span><span class="text-ink/40">04</span></li></ul></div>
                </div>
            </section>

            <section id="skills" class="border-t border-ink/10 py-16 sm:py-24">
                <div class="mb-9 sm:mb-12"><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">Tools &amp; learning</p><h2 class="text-4xl font-medium tracking-[-.06em] sm:text-6xl">My growing toolkit.</h2><p class="mt-4 max-w-2xl text-base leading-relaxed text-ink/60">These are the tools I&rsquo;m practicing with and the areas I&rsquo;m developing through projects.</p></div>
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="rounded-2xl border border-ink/10 bg-white/45 p-5 sm:p-6"><span class="text-xs font-semibold uppercase tracking-[.16em] text-[#a45f7b]">01 · Back end</span><h3 class="mt-5 text-xl font-semibold">Laravel &amp; PHP</h3><p class="mt-2 text-sm leading-relaxed text-ink/55">Routing, Blade templates, application structure, and the basics of building a maintainable Laravel site.</p></article>
                    <article class="rounded-2xl border border-ink/10 bg-white/45 p-5 sm:p-6"><span class="text-xs font-semibold uppercase tracking-[.16em] text-[#a45f7b]">02 · Front end</span><h3 class="mt-5 text-xl font-semibold">HTML &amp; Tailwind</h3><p class="mt-2 text-sm leading-relaxed text-ink/55">Responsive layouts, clear typography, color systems, and thoughtful interaction details.</p></article>
                    <article class="rounded-2xl border border-ink/10 bg-white/45 p-5 sm:p-6"><span class="text-xs font-semibold uppercase tracking-[.16em] text-[#a45f7b]">03 · Workflow</span><h3 class="mt-5 text-xl font-semibold">Git &amp; GitHub</h3><p class="mt-2 text-sm leading-relaxed text-ink/55">Tracking changes, working with branches, and keeping project files organized and backed up.</p></article>
                    <article class="rounded-2xl border border-ink/10 bg-white/45 p-5 sm:p-6"><span class="text-xs font-semibold uppercase tracking-[.16em] text-[#a45f7b]">04 · Next up</span><h3 class="mt-5 text-xl font-semibold">Deployment</h3><p class="mt-2 text-sm leading-relaxed text-ink/55">Learning to build production assets and deploy this Laravel app through Railway.</p></article>
                </div>
            </section>

            <section id="process" class="grid gap-10 border-t border-ink/10 py-16 sm:py-24 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
                <div><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">How I approach a project</p><h2 class="text-4xl font-medium leading-[1.02] tracking-[-.06em] sm:text-6xl">Thoughtful steps.<br><span class="font-serif italic font-normal">Steady progress.</span></h2></div>
                <div class="grid gap-0 sm:grid-cols-2">
                    <article class="border-b border-ink/10 py-5 sm:border-r sm:pr-7"><span class="text-xs font-semibold text-[#a45f7b]">01</span><h3 class="mt-3 font-semibold">Understand</h3><p class="mt-2 text-sm leading-relaxed text-ink/55">Get clear on the goal, who the site is for, and what a useful first version needs to do.</p></article>
                    <article class="border-b border-ink/10 py-5 sm:pl-7"><span class="text-xs font-semibold text-[#a45f7b]">02</span><h3 class="mt-3 font-semibold">Shape</h3><p class="mt-2 text-sm leading-relaxed text-ink/55">Organize content and sketch a layout that makes the important parts easy to find.</p></article>
                    <article class="border-b border-ink/10 py-5 sm:border-b-0 sm:border-r sm:pr-7"><span class="text-xs font-semibold text-[#a45f7b]">03</span><h3 class="mt-3 font-semibold">Build</h3><p class="mt-2 text-sm leading-relaxed text-ink/55">Turn the design into a responsive page, then connect it to the right framework and tools.</p></article>
                    <article class="py-5 sm:pl-7"><span class="text-xs font-semibold text-[#a45f7b]">04</span><h3 class="mt-3 font-semibold">Improve</h3><p class="mt-2 text-sm leading-relaxed text-ink/55">Test the experience on different screens, fix rough edges, and keep learning from each iteration.</p></article>
                </div>
            </section>

            <section id="railway" class="mb-8 grid gap-8 rounded-[2rem] bg-[#f3dce5] px-6 py-10 sm:px-10 sm:py-12 lg:grid-cols-[1fr_auto] lg:items-center lg:px-14">
                <div><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/50">Where this project is headed</p><h2 class="text-3xl font-medium tracking-[-.05em] sm:text-4xl">Next stop: Railway.</h2><p class="mt-4 max-w-2xl text-sm leading-relaxed text-ink/65 sm:text-base">This portfolio is a Laravel application, so it needs a PHP-capable host. I&rsquo;m preparing to deploy it on Railway, where the app can run as Laravel rather than as a static GitHub Pages site. No database is needed for this portfolio yet.</p></div>
                <div class="flex flex-wrap gap-2 text-xs font-semibold text-ink/65"><span class="rounded-full bg-white/70 px-3 py-2">GitHub branch: laravel-portfolio</span><span class="rounded-full bg-white/70 px-3 py-2">Railway: planned</span></div>
            </section>

            <section id="contact" class="mb-8 overflow-hidden rounded-[2rem] bg-ink px-6 py-12 text-white sm:px-12 sm:py-16 lg:px-16 lg:py-20">
                <div class="grid gap-10 lg:grid-cols-[1fr_auto] lg:items-end"><div><p class="mb-5 text-xs font-semibold uppercase tracking-[.2em] text-white/50">Thanks for stopping by</p><h2 class="max-w-3xl text-5xl font-medium leading-[.95] tracking-[-.065em] sm:text-7xl">I&rsquo;m just<br><span class="font-serif italic font-normal text-blush">getting started.</span></h2><p class="mt-6 max-w-xl text-base leading-relaxed text-white/65">I&rsquo;m building my skills one project at a time. Follow along, take a look at the code, or say hello through GitHub.</p></div><a href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer" class="flex w-fit items-center gap-4 rounded-full bg-blush px-6 py-4 text-sm font-semibold text-ink transition hover:scale-[1.03]">Visit my GitHub <span class="text-lg">&nearr;</span></a></div>
                <div class="mt-14 flex flex-col gap-4 border-t border-white/15 pt-5 text-xs text-white/50 sm:flex-row sm:items-center sm:justify-between"><span>Open to learning, feedback, and new opportunities</span><a class="transition hover:text-white" href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer">github.com/carilloaltrina &nearr;</a></div>
            </section>
        </main>
        <footer class="flex flex-col gap-2 pb-7 text-xs text-ink/40 sm:flex-row sm:items-center sm:justify-between"><span>&copy; {{ date('Y') }} Altrina Carillo. Made with care.</span><span>Laravel · Tailwind CSS · Built while learning</span><a href="#home" class="transition hover:text-ink">Back to top &uarr;</a></footer>
    </div>
</body>
</html>
