<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff7fa">
    <meta name="description" content="The portfolio of Alex Morgan, an independent designer and developer creating thoughtful digital experiences.">
    <title>Alex Morgan — Independent Designer & Developer</title>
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
        <header class="flex items-center justify-between border-b border-ink/10 py-5">
            <a href="#home" class="flex items-center gap-3" aria-label="Alex Morgan home">
                <span class="grid size-10 place-items-center rounded-full bg-ink text-sm font-bold tracking-tight text-white">AM</span>
                <span class="text-sm font-semibold tracking-tight">Alex Morgan<span class="text-ink/40">®</span></span>
            </a>
            <nav aria-label="Main navigation" class="hidden items-center gap-9 text-sm text-ink/65 md:flex">
                <a class="transition hover:text-ink" href="#work">Work</a>
                <a class="transition hover:text-ink" href="#about">About</a>
                <a class="transition hover:text-ink" href="#contact">Contact</a>
            </nav>
            <a href="mailto:hello@example.com" class="rounded-full border border-ink/15 px-4 py-2.5 text-xs font-semibold transition hover:border-ink hover:bg-ink hover:text-white sm:px-5 sm:text-sm">Let’s talk <span aria-hidden="true">↗</span></a>
        </header>

        <main id="home">
            <section class="grid gap-12 py-16 sm:py-24 lg:grid-cols-[1.3fr_.7fr] lg:items-end lg:gap-16 lg:py-28">
                <div>
                    <p class="mb-7 flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[.2em] text-ink/55"><span class="size-2 rounded-full bg-blush"></span> Independent designer & developer</p>
                    <h1 class="max-w-4xl text-[clamp(3.5rem,9vw,8.5rem)] font-medium leading-[.88] tracking-[-.075em]">Making the<br><span class="font-serif italic font-normal tracking-[-.07em]">digital</span> feel<br>more human<span class="text-blush">.</span></h1>
                    <div class="mt-10 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                        <p class="max-w-md text-base leading-relaxed text-ink/65 sm:text-lg">I’m Alex, a designer and developer partnering with good people to make useful, distinctive things for the web.</p>
                        <a href="#work" class="group flex size-12 shrink-0 items-center justify-center rounded-full bg-blush text-xl transition hover:-rotate-45" aria-label="Scroll to selected work">↓</a>
                    </div>
                </div>
                <aside class="relative min-h-[340px] overflow-hidden rounded-[2rem] bg-[#f3dce5] p-6 sm:min-h-[420px] sm:p-8" aria-label="Introduction">
                    <div class="absolute -right-10 -top-14 size-64 rounded-full border border-ink/10 sm:size-80"></div>
                    <div class="absolute -right-1 top-5 size-52 rounded-full border border-ink/10 sm:size-64"></div>
                    <div class="absolute bottom-8 left-7 right-7 rounded-2xl bg-paper/90 p-5 backdrop-blur sm:bottom-9 sm:left-9 sm:right-9 sm:p-6">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-[.16em] text-ink/50">Currently available</span>
                            <span class="size-2.5 rounded-full bg-blush ring-4 ring-blush/20"></span>
                        </div>
                        <p class="text-2xl font-medium leading-tight tracking-tight sm:text-3xl">Thoughtful ideas,<br>made to work.</p>
                        <div class="mt-6 flex items-center justify-between border-t border-ink/10 pt-4 text-xs text-ink/50"><span>Based in Manila, PH</span><span>Working worldwide ↗</span></div>
                    </div>
                    <div class="absolute left-7 top-7 grid size-14 rotate-[-9deg] place-items-center rounded-2xl bg-blush text-xl shadow-lg sm:left-9 sm:top-9 sm:size-16">✳</div>
                    <p class="absolute right-7 top-9 text-right text-xs leading-relaxed text-ink/45 sm:right-9 sm:top-10">DESIGN<br>✳ DEVELOPMENT<br>STRATEGY</p>
                </aside>
            </section>

            <section id="work" class="border-t border-ink/10 py-16 sm:py-24">
                <div class="mb-9 flex items-end justify-between sm:mb-12">
                    <div><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">Selected work · 2023—{{ date('Y') }}</p><h2 class="text-4xl font-medium tracking-[-.06em] sm:text-6xl">A few good things.</h2></div>
                    <span class="hidden pb-2 text-sm text-ink/45 sm:block">01 — 03</span>
                </div>
                <div class="grid gap-5 md:grid-cols-2">
                    <a href="#contact" class="group md:row-span-2">
                        <div class="relative flex min-h-[380px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-[#f1dce5] p-8 sm:min-h-[520px]">
                            <div class="absolute left-7 top-7 rounded-full bg-white/60 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.14em]">Brand · Digital</div>
                            <div class="relative w-full max-w-sm rotate-[-5deg] rounded-2xl bg-[#8e5d72] p-7 text-white shadow-2xl transition duration-500 group-hover:rotate-[-2deg] group-hover:scale-[1.03] sm:p-10">
                                <div class="mb-16 flex items-center justify-between text-xs text-white/60"><span>FIELDNOTES</span><span>01 / 03</span></div>
                                <p class="font-serif text-5xl italic leading-[.95] tracking-tight sm:text-6xl">Make room<br>for wonder.</p>
                                <div class="mt-14 flex items-center justify-between border-t border-white/20 pt-4 text-xs text-white/60"><span>A slower kind of travel</span><span>↗</span></div>
                                <div class="absolute -right-5 -top-5 grid size-16 place-items-center rounded-full bg-blush text-xl text-ink">✳</div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-1 pt-4"><div><h3 class="font-semibold">Fieldnotes — A new way out</h3><p class="mt-1 text-sm text-ink/50">Identity, art direction, website</p></div><span class="grid size-10 shrink-0 place-items-center rounded-full border border-ink/15 transition group-hover:bg-ink group-hover:text-white">↗</span></div>
                    </a>
                    <a href="#contact" class="group">
                        <div class="relative flex min-h-[260px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-[#f4dce5] p-7 sm:min-h-[340px]">
                            <div class="absolute left-6 top-6 rounded-full bg-white/60 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.14em]">Product · UI/UX</div>
                            <div class="flex w-full max-w-[290px] rotate-[4deg] items-center gap-4 rounded-[1.4rem] bg-[#fff8fa] p-5 shadow-xl transition duration-500 group-hover:rotate-0 group-hover:scale-[1.03]">
                                <div class="grid size-12 shrink-0 place-items-center rounded-2xl bg-[#d998b2] text-xl">☼</div><div class="min-w-0 flex-1"><p class="text-[10px] uppercase tracking-[.15em] text-ink/45">little rituals</p><p class="mt-1 truncate text-lg font-medium">A softer morning</p></div><span class="text-xl">→</span>
                            </div>
                            <div class="absolute bottom-7 right-8 rotate-[-8deg] rounded-xl bg-[#ead3df] px-4 py-3 text-xs shadow-md">take it slow ☁</div>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-1 pt-4"><div><h3 class="font-semibold">Daylight — Little rituals</h3><p class="mt-1 text-sm text-ink/50">Product strategy, mobile experience</p></div><span class="grid size-10 shrink-0 place-items-center rounded-full border border-ink/15 transition group-hover:bg-ink group-hover:text-white">↗</span></div>
                    </a>
                    <a href="#contact" class="group">
                        <div class="relative flex min-h-[260px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-[#e9e0ed] p-7 sm:min-h-[340px]">
                            <div class="absolute left-6 top-6 rounded-full bg-white/60 px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[.14em]">Web · Development</div>
                            <div class="relative w-full max-w-[310px] rounded-xl bg-[#fff8fa] p-5 shadow-xl transition duration-500 group-hover:-translate-y-2 sm:p-6">
                                <div class="mb-8 flex gap-1.5"><span class="size-2 rounded-full bg-[#e7a698]"></span><span class="size-2 rounded-full bg-[#e3c478]"></span><span class="size-2 rounded-full bg-[#9fb991]"></span></div>
                                <p class="text-xs text-ink/45">GOOD THINGS, GROWN WELL</p><p class="mt-2 font-serif text-4xl italic tracking-tight">Rooted in<br>the everyday.</p>
                                <div class="mt-7 flex items-center justify-between border-t border-ink/10 pt-3 text-[10px] text-ink/45"><span>SHOP THE COLLECTION</span><span>↗</span></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-4 px-1 pt-4"><div><h3 class="font-semibold">Common Ground — Grown well</h3><p class="mt-1 text-sm text-ink/50">E-commerce, creative development</p></div><span class="grid size-10 shrink-0 place-items-center rounded-full border border-ink/15 transition group-hover:bg-ink group-hover:text-white">↗</span></div>
                    </a>
                </div>
            </section>

            <section id="about" class="grid gap-10 border-t border-ink/10 py-16 sm:py-24 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
                <div><p class="mb-3 text-xs font-semibold uppercase tracking-[.2em] text-ink/45">A little about me</p><h2 class="text-4xl font-medium leading-[1.02] tracking-[-.06em] sm:text-6xl">Curious by nature.<br><span class="font-serif italic font-normal">Careful by design.</span></h2></div>
                <div class="grid gap-8 sm:grid-cols-2 sm:gap-10">
                    <p class="text-lg leading-relaxed text-ink/65">I bring a hands-on approach to design and development, helping teams turn big ideas into clear, considered digital experiences. Good work starts with listening, asking better questions, and sweating the small stuff.</p>
                    <div><p class="mb-4 text-xs font-semibold uppercase tracking-[.16em] text-ink/45">A few things I do</p><ul class="space-y-3 text-sm"><li class="flex justify-between border-b border-ink/10 pb-3"><span>Digital product design</span><span class="text-ink/40">01</span></li><li class="flex justify-between border-b border-ink/10 pb-3"><span>Creative development</span><span class="text-ink/40">02</span></li><li class="flex justify-between border-b border-ink/10 pb-3"><span>Brand & art direction</span><span class="text-ink/40">03</span></li><li class="flex justify-between border-b border-ink/10 pb-3"><span>Webflow & Laravel</span><span class="text-ink/40">04</span></li></ul></div>
                </div>
            </section>

            <section id="contact" class="mb-8 overflow-hidden rounded-[2rem] bg-[#f4dce5] px-6 py-12 text-ink sm:px-12 sm:py-16 lg:px-16 lg:py-20">
                <div class="grid gap-10 lg:grid-cols-[1fr_auto] lg:items-end"><div><p class="mb-5 text-xs font-semibold uppercase tracking-[.2em] text-ink/55">Have a good one in mind?</p><h2 class="max-w-3xl text-5xl font-medium leading-[.95] tracking-[-.065em] sm:text-7xl">Let’s make<br><span class="font-serif italic font-normal text-[#a45f7b]">something matter.</span></h2></div><a href="mailto:hello@example.com" class="flex w-fit items-center gap-4 rounded-full bg-ink px-6 py-4 text-sm font-semibold text-white transition hover:scale-[1.03]">Start a conversation <span class="text-lg">↗</span></a></div>
                <div class="mt-14 flex flex-col gap-4 border-t border-ink/15 pt-5 text-xs text-ink/55 sm:flex-row sm:items-center sm:justify-between"><span>Available for select projects · {{ date('Y') }}</span><div class="flex gap-6"><a class="transition hover:text-ink" href="https://www.linkedin.com/" target="_blank" rel="noreferrer">LinkedIn ↗</a><a class="transition hover:text-ink" href="https://www.instagram.com/" target="_blank" rel="noreferrer">Instagram ↗</a><a class="transition hover:text-ink" href="mailto:hello@example.com">Email ↗</a></div></div>
            </section>
        </main>
        <footer class="flex flex-col gap-2 pb-7 text-xs text-ink/40 sm:flex-row sm:items-center sm:justify-between"><span>© {{ date('Y') }} Alex Morgan. Made with care.</span><a href="#home" class="transition hover:text-ink">Back to top ↑</a></footer>
    </div>
</body>
</html>
