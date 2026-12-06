<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff7fa">
    <meta name="description" content="Altrina Carillo is an IT graduate working across web development, IoT, automation, multimedia, and visual design.">
    <title>Altrina Carillo — Portfolio</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif;
                --font-mono: 'JetBrains Mono', ui-monospace, monospace;
                --font-display: 'Bricolage Grotesque', sans-serif;
                --color-paper: #fff7fa;
                --color-ink: #2a1722;
                --color-blush: #edacc3;
            }
        </style>
    @endif
</head>
<body>
    <div class="page-canvas">
        <div class="site-shell">
            <header class="site-header">
                <nav class="nav-bar" aria-label="Main navigation">
                    <a class="nav-brand" href="#home" aria-label="Altrina Carillo home">
                        <span class="brand-name">Altrina Carillo</span>
                    </a>
                    <div class="nav-links">
                        <a href="#experience">EXPERIENCES</a>
                        <a href="#projects">PROJECTS</a>
                        <a href="#skills">SKILLS</a>
                        <a href="#credentials">CERTIFICATION</a>
                        <a href="#about">ABOUT</a>
                    </div>
                    <div class="nav-actions">
                        <a class="button button-dark" href="#about">Get in Touch <span aria-hidden="true">&nearr;</span></a>
                    </div>
                </nav>
            </header>

            <main id="home">
                <section class="hero-section" aria-labelledby="hero-title">
                    <div class="hero-copy" data-reveal>
                        <p class="hero-badge"><span class="availability-dot" aria-hidden="true"></span> Available for work and freelance projects</p>
                        <h1 class="hero-title" id="hero-title">Hi, I&rsquo;m<br><span class="hero-highlight">Altrina.</span><br><span class="hero-outline">I turn ideas</span><br>into useful<br>digital<br>experiences.</h1>
                        <p class="hero-intro">I&rsquo;m an IT graduate combining web development, practical automation, and visual storytelling. I help teams make their ideas work, look polished, and feel easy to use.</p>
                        <div class="hero-actions">
                            <a class="button button-primary" href="#projects">Explore selected work <span aria-hidden="true">&darr;</span></a>
                            <a class="button button-secondary" href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer">GitHub <span aria-hidden="true">&nearr;</span></a>
                        </div>
                        <div class="tag-list" aria-label="Creative disciplines">
                            <x-tag>Web development</x-tag>
                            <x-tag>IoT</x-tag>
                            <x-tag>Multimedia</x-tag>
                            <x-tag>Automation</x-tag>
                        </div>
                    </div>

                    <div class="workspace-stage" data-reveal>
                        <x-glass-card class="editor-window">
                            <x-window-bar filename="altrina.ts" />
                            <div class="editor-tabs" aria-hidden="true"><span class="editor-tab-active">altrina.ts</span><span>portfolio</span><span>main</span></div>
                            <div class="code-scroll" tabindex="0" aria-label="Altrina's profile code sample">
                                <pre><code><span class="code-line-number">1</span><span class="syntax-keyword">const</span> altrina = {
<span class="code-line-number">2</span>  name: <span class="syntax-string">"Altrina Carillo"</span>,
<span class="code-line-number">3</span>  role: <span class="syntax-string">"IT graduate &amp; multidisciplinary creator"</span>,
<span class="code-line-number">4</span>  also: [<span class="syntax-string">"IoT prototyping"</span>, <span class="syntax-string">"multimedia"</span>,
<span class="code-line-number">5</span>         <span class="syntax-string">"workflow automation"</span>],
<span class="code-line-number">6</span>  stack: [
@foreach ($skills->flatten() as $skill)
<span class="code-line-number">{{ $loop->iteration + 6 }}</span>    <span class="syntax-string">{{ json_encode($skill->name) }}</span>@unless ($loop->last),@endunless
@endforeach
<span class="code-line-number">{{ $skills->flatten()->count() + 7 }}</span>  ],
<span class="code-line-number">{{ $skills->flatten()->count() + 8 }}</span>  based: <span class="syntax-string">"Mexico, Pampanga, Philippines"</span>,
<span class="code-line-number">{{ $skills->flatten()->count() + 9 }}</span>  status: <span class="syntax-string">"open to projects"</span>,
<span class="code-line-number">{{ $skills->flatten()->count() + 10 }}</span>};</code></pre>
                            </div>
                        </x-glass-card>

                        <x-terminal-block class="hero-terminal" filename="terminal — zsh">
                            <div><span class="terminal-prompt">altrina@portfolio:~$</span> cd projects &amp;&amp; ls</div>
                            <div class="terminal-output">
                                @if (! $supabaseDatabaseIsConfigured)
                                    <span class="syntax-comment"># connect Supabase to list published projects</span>
                                @elseif ($projects->isEmpty())
                                    <span class="syntax-comment"># no published project folders yet</span>
                                @else
                                    @foreach ($projects as $project)
                                        <span>{{ $project->slug }}</span>@unless ($loop->last)<br>@endunless
                                    @endforeach
                                @endif
                            </div>
                            <div><span class="terminal-prompt">altrina@portfolio:~/projects$</span><span class="terminal-cursor" aria-hidden="true"></span></div>
                        </x-terminal-block>

                        <figure class="portrait-sticker" data-reveal>
                            <x-window-bar filename="portrait.jpg" />
                            <div class="portrait-image">
                                <img src="{{ $portfolioPortraitUrl ?: asset('images/altrina-carillo.jpg') }}" alt="Altrina Carillo celebrating her university graduation" fetchpriority="high">
                            </div>
                        </figure>
                        <span class="hero-sticker hero-sticker--grad">IT Grad &rsquo;26</span>
                        <span class="hero-sticker hero-sticker--stack">Laravel &middot; IoT &middot; Design</span>
                    </div>
                </section>

                <div class="hero-marquee marquee-clip" aria-hidden="true">
                    <div class="marquee-strip">
                        <div class="marquee-track"><span>WEB DEV <b>&#10022;</b> IoT <b>&#10022;</b> AUTOMATION <b>&#10022;</b> MULTIMEDIA <b>&#10022;</b> VISUAL DESIGN <b>&#10022;</b> </span><span>WEB DEV <b>&#10022;</b> IoT <b>&#10022;</b> AUTOMATION <b>&#10022;</b> MULTIMEDIA <b>&#10022;</b> VISUAL DESIGN <b>&#10022;</b> </span></div>
                    </div>
                </div>

                <section class="section-block experience-section" id="experience" aria-labelledby="experience-title">
                    <div class="section-head" data-reveal>
                        <div>
                            <p class="section-kicker">01 / career</p>
                            <h2 class="section-title" id="experience-title">Work <span class="title-outline">&amp; experience.</span></h2>
                        </div>
                        <p class="section-note">A running log of the places, people, and responsibilities that shaped how I work.</p>
                    </div>

                    <x-terminal-block filename="git log --career" data-reveal>
                        @if ($experiences->isEmpty())
                            <div class="git-log">
                                @foreach ([
                                    [
                                        'period' => 'Jul 2026 → Present',
                                        'role' => 'Multimedia Specialist',
                                        'organization' => 'SogoGoods Global Supply Chain, OPC · Full-time',
                                        'responsibilities' => [
                                            'Edit and retouch jewelry product photography for commercial campaigns.',
                                            'Create AI-assisted advertising videos and digital marketing assets.',
                                        ],
                                    ],
                                    [
                                        'period' => 'Aug 2026 → Dec 2026',
                                        'role' => 'IT Instructor · Part-time',
                                        'organization' => 'STI College Angeles',
                                        'responsibilities' => [
                                            'Teach introductory Java programming and Database Management Systems.',
                                            'Lead hands-on lessons and guide students through practical programming exercises.',
                                        ],
                                    ],
                                    [
                                        'period' => 'Jan 2026',
                                        'role' => 'Web & Graphics Designer Intern',
                                        'organization' => 'PSAU Office of Innovation',
                                        'responsibilities' => [
                                            'Develop Laravel and PHP components for monitoring and fund-matching systems.',
                                            'Design brochures and leaflets, and assist with service inquiries and appointments.',
                                        ],
                                    ],
                                ] as $experience)
                                    <article class="git-entry">
                                        <h3 class="git-title"><span class="git-dot" aria-hidden="true">&#9679;</span>{{ $experience['period'] }} &middot; {{ $experience['role'] }}</h3>
                                        <p class="git-org">{{ $experience['organization'] }}</p>
                                        <div class="git-lines">
                                            @foreach ($experience['responsibilities'] as $responsibility)
                                                <p class="git-line"><span class="git-line-mark" aria-hidden="true">&#9474;</span><span>{{ $responsibility }}</span></p>
                                            @endforeach
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="git-log">
                                @foreach ($experiences as $experience)
                                    <article class="git-entry">
                                        <h3 class="git-title"><span class="git-dot" aria-hidden="true">&#9679;</span>{{ $experience->start_date->format('M Y') }}@if ($experience->is_current) &rarr; Present @elseif ($experience->end_date) &rarr; {{ $experience->end_date->format('M Y') }} @endif &middot; {{ $experience->role }}</h3>
                                        <p class="git-org">{{ $experience->organization }}@if ($experience->location) · {{ $experience->location }}@endif</p>
                                        <div class="git-lines">
                                            @foreach (preg_split('/\r\n|\r|\n/', trim($experience->description)) as $responsibility)
                                                @if (filled($responsibility))
                                                    <p class="git-line"><span class="git-line-mark" aria-hidden="true">│</span><span>{{ $responsibility }}</span></p>
                                                @endif
                                            @endforeach
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </x-terminal-block>

                    <div class="experience-photos" role="group" aria-label="Photos from Altrina's experience">
                        @foreach ($experiencePhotos as $photo)
                            <figure data-reveal>
                                <div class="experience-photo">
                                    @if ($photo['url'])
                                        <img src="{{ $photo['url'] }}" alt="{{ $photo['label'] }}" loading="lazy">
                                    @else
                                        <span class="experience-photo-placeholder">// add photo</span>
                                    @endif
                                </div>
                                <figcaption>{{ $photo['label'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </section>

                <section class="section-block projects-section" id="projects" aria-labelledby="projects-title">
                    <div class="section-head" data-reveal>
                        <div>
                            <p class="section-kicker">02 / Some of my work</p>
                            <h2 class="section-title" id="projects-title">PROJECTS.</h2>
                        </div>
                        <p class="section-note">A selection of web, IoT, and automation work. Choose a focus to explore the projects most relevant to you.</p>
                    </div>

                    <div class="filter-bar" role="group" aria-label="Filter projects by category">
                        <button class="filter-button" type="button" aria-pressed="true" data-project-filter="all">All</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="web">Web</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="internship">Internship</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="pubmats-design">Pubmats &amp; Design</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="video-editing">Video edit</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="photography">Photography</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="automation">Automation</button>
                        <span class="filter-result" data-project-result aria-live="polite"></span>
                    </div>

                    @php
                        $ipMonitoringScreenshots = [
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/web-intern/625269727_1226700652998693_7419018137130121237_n.png',
                                'alt' => 'Intellectual Property Monitoring System dashboard with technology summary cards and recent entries.',
                                'caption' => 'IP monitoring dashboard',
                                'width' => 1699,
                                'height' => 650,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/web-intern/625402601_1381059403347326_8619625157455465484_n.png',
                                'alt' => 'Technology application form for editing classification and documentation details.',
                                'caption' => 'Technology application form',
                                'width' => 893,
                                'height' => 874,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/web-intern/627143550_1382633356502695_8977626744875222726_n.png',
                                'alt' => 'IP monitoring system dashboard showing application records and status information.',
                                'caption' => 'Application records and status',
                                'width' => 1919,
                                'height' => 1033,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/web-intern/627674318_1989456211976863_2394302507614562958_n.png',
                                'alt' => 'Technology application form with commercialization and transfer details.',
                                'caption' => 'Commercialization and transfer details',
                                'width' => 885,
                                'height' => 770,
                            ],
                        ];
                        $fundingPortalScreenshots = [
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/web-intern/638867538_938570911954717_7932661816473042564_n.png',
                                'alt' => 'Funding portal staff interfaces for login, funder directory management, and staff records.',
                                'caption' => 'Funder directory and staff management',
                                'width' => 1172,
                                'height' => 364,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/web-intern/640401366_1070209395969747_5606597526563357321_n.png',
                                'alt' => 'Technology Business Incubator landing page introducing funding support for startups and MSMEs.',
                                'caption' => 'Technology Business Incubator landing page',
                                'width' => 1920,
                                'height' => 1080,
                            ],
                        ];
                        $topClassScreenshots = [
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/top-class/Screenshot%202026-12-06%20163331.png',
                                'alt' => 'Top Class Jewelry product design project screenshot 1.',
                                'caption' => 'Top Class Jewelry project image 1',
                                'width' => null,
                                'height' => null,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/top-class/Screenshot%202026-12-06%20163402.png',
                                'alt' => 'Top Class Jewelry product design project screenshot 2.',
                                'caption' => 'Top Class Jewelry project image 2',
                                'width' => null,
                                'height' => null,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/top-class/Screenshot%202026-12-06%20163422.png',
                                'alt' => 'Top Class Jewelry product design project screenshot 3.',
                                'caption' => 'Top Class Jewelry project image 3',
                                'width' => null,
                                'height' => null,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/top-class/Screenshot%202026-12-06%20163441.png',
                                'alt' => 'Top Class Jewelry product design project screenshot 4.',
                                'caption' => 'Top Class Jewelry project image 4',
                                'width' => null,
                                'height' => null,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/top-class/Screenshot%202026-12-06%20163522.png',
                                'alt' => 'Top Class Jewelry product design project screenshot 5.',
                                'caption' => 'Top Class Jewelry project image 5',
                                'width' => null,
                                'height' => null,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/top-class/Screenshot%202026-12-06%20163609.png',
                                'alt' => 'Top Class Jewelry product design project screenshot 6.',
                                'caption' => 'Top Class Jewelry project image 6',
                                'width' => null,
                                'height' => null,
                            ],
                        ];
                        $bluemiraVideos = [
                            'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_videos/bluemira-vid/Showcasing_diamond_jewelry_details_e516c822.mp4',
                            'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_videos/bluemira-vid/Videos2026-11-23_180724_393.mp4',
                            'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_videos/bluemira-vid/Videos2026-11-24_175535_173.mp4',
                        ];
                        $bluemiraImages = [
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/bluemira/600fcf8b-2558-4b96-bfa6-78576a10ffd4.png',
                                'alt' => 'Bluemira Jewelry image 1.',
                                'caption' => 'Bluemira Jewelry image 1',
                                'width' => null,
                                'height' => null,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/bluemira/aec48c59-0616-4964-9f1e-a5d215f302d6.png',
                                'alt' => 'Bluemira Jewelry image 2.',
                                'caption' => 'Bluemira Jewelry image 2',
                                'width' => null,
                                'height' => null,
                            ],
                            [
                                'url' => 'https://wxhbpfwxwdpwvfqsnjyu.supabase.co/storage/v1/object/public/portfolio_images/bluemira/f2457755-e126-4068-9ae9-51b7e4e174df.png',
                                'alt' => 'Bluemira Jewelry image 3.',
                                'caption' => 'Bluemira Jewelry image 3',
                                'width' => null,
                                'height' => null,
                            ],
                        ];
                    @endphp

                    @if (! $supabaseDatabaseIsConfigured || $projects->isEmpty())
                        @php
                            $resumeProjects = [
                                [
                                    'title' => 'IoT-Based Tilapia Fingerling Sorting System',
                                    'category' => 'IoT / Automation',
                                    'summary' => 'An academic capstone exploring controlled water flow to sort tilapia fingerlings, with sensing, weighing, and remote monitoring components.',
                                    'tools' => 'ESP32, load cell, infrared sensors, Android Studio, Firebase',
                                ],
                                [
                                    'title' => 'IP and Monitoring System Project',
                                    'category' => 'Web',
                                    'summary' => 'A web system for managing intellectual property records, applications, and commercialization details, developed during my internship with the PSAU Office of Innovation.',
                                    'tools' => 'Laravel, PHP',
                                    'screenshot_group' => 'ip-monitoring',
                                ],
                                [
                                    'title' => 'Technology Business Incubator Funding Portal',
                                    'category' => 'Web',
                                    'summary' => 'A funding portal connecting startups and MSMEs with capital, with staff tools for managing the funder directory and program information.',
                                    'tools' => 'Laravel, PHP',
                                    'screenshot_group' => 'funding-portal',
                                ],
                                [
                                    'title' => 'Coffee Shop Website',
                                    'category' => 'Web',
                                    'summary' => 'A coffee shop website built as a web development project, applying front-end design and server-side scripting.',
                                    'tools' => 'HTML, CSS, PHP, XAMPP',
                                ],
                                [
                                    'title' => 'Email Notification Workflow',
                                    'category' => 'Automation',
                                    'summary' => 'An automated email notification workflow designed to reduce manual follow-up.',
                                    'tools' => 'Zapier',
                                ],
                            ];
                        @endphp
                        <div class="project-masonry" id="project-gallery" aria-label="Portfolio projects">
                            @foreach ($resumeProjects as $project)
                                <article class="project-entry" data-reveal>
                                    <x-glass-card class="project-caption" data-project-card data-project-category="{{ isset($project['screenshot_group']) ? 'Web, Internship' : $project['category'] }}">
                                        <div class="project-meta">
                                            @if (isset($project['screenshot_group']))
                                                <x-tag>Internship</x-tag><x-tag>Web</x-tag>
                                            @else
                                                <x-tag>{{ $project['category'] }}</x-tag>
                                            @endif
                                        </div>
                                        <h3 class="project-title">{{ $project['title'] }}</h3>
                                        <p class="project-description">{{ $project['summary'] }}</p>
                                        <p class="project-tools">// tools: {{ $project['tools'] }}</p>
                                    </x-glass-card>
                                    @if (($project['screenshot_group'] ?? null) === 'ip-monitoring')
                                        <x-project-screenshot-gallery :screenshots="$ipMonitoringScreenshots" category="Web, Internship" />
                                    @elseif (($project['screenshot_group'] ?? null) === 'funding-portal')
                                        <x-project-screenshot-gallery :screenshots="$fundingPortalScreenshots" category="Web, Internship" />
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        @php
                            $projectImageDimensions = [
                                'kamote.png' => [1044, 1228],
                                'Screenshot 2026-12-02 203113.png' => [2254, 1602],
                                'Screenshot 2026-12-02 203125.png' => [2265, 1606],
                                'Screenshot 2026-12-02 203215.png' => [2269, 1597],
                                'Screenshot 2026-12-02 203251.png' => [2253, 1593],
                                'Screenshot 2026-12-02 203302.png' => [2260, 1600],
                                'Screenshot 2026-12-02 203241.png' => [2246, 1599],
                                'Screenshot 2026-12-02 203318.png' => [2248, 1597],
                                'Screenshot 2026-12-02 203342.png' => [2239, 1590],
                                'Screenshot 2026-12-02 203351.png' => [2248, 1605],
                                'Screenshot 2026-12-02 215733.png' => [1115, 1590],
                                'Screenshot 2026-12-02 215743.png' => [1121, 1558],
                                'Screenshot 2026-12-02 215755.png' => [1120, 1572],
                                'Screenshot 2026-12-02 203427.png' => [1097, 1553],
                                'automation_first.png' => [791, 898],
                            ];
                        @endphp
                        <div class="project-masonry" id="project-gallery" aria-label="Portfolio projects">
                            @php
                                $hasIpMonitoringProject = false;
                                $hasFundingPortalProject = false;
                            @endphp
                            @foreach ($projects as $project)
                                @php
                                    $projectSearchText = strtolower($project->title.' '.$project->summary.' '.$project->description.' '.($project->client_name ?? ''));
                                    $isIpMonitoringProject = str_contains($projectSearchText, 'monitor')
                                        || str_contains($projectSearchText, 'intellectual property');
                                    $isFundingPortalProject = str_contains($projectSearchText, 'fund')
                                        || str_contains($projectSearchText, 'incubat');
                                    $isTopClassProject = str_contains($projectSearchText, 'top class');
                                    $isBluemiraProject = str_contains($projectSearchText, 'bluemira');
                                    $isCombinedInternshipProject = $isIpMonitoringProject && $isFundingPortalProject;
                                    $isInternshipProject = $isIpMonitoringProject
                                        || $isFundingPortalProject
                                        || str_contains($projectSearchText, 'intern')
                                        || str_contains($projectSearchText, 'office of innovation');
                                    $hasIpMonitoringProject = $hasIpMonitoringProject || ($isIpMonitoringProject && ! $isCombinedInternshipProject);
                                    $hasFundingPortalProject = $hasFundingPortalProject || ($isFundingPortalProject && ! $isCombinedInternshipProject);
                                    $projectFilterCategories = $isInternshipProject ? 'Web, Internship' : $project->category;
                                @endphp
                                @unless ($isCombinedInternshipProject)
                                <article class="project-entry" data-reveal>
                                    <x-glass-card class="project-caption" data-project-card data-project-category="{{ $projectFilterCategories }}">
                                        <div class="project-meta">
                                            @if ($isInternshipProject)
                                                <x-tag>Internship</x-tag><x-tag>Web</x-tag>
                                            @else
                                                <x-tag>{{ $project->category }}</x-tag>
                                            @endif
                                            @if ($project->completed_at)<span>{{ $project->completed_at->format('Y') }}</span>@endif
                                        </div>
                                        <h3 class="project-title">{{ $project->title }}</h3>
                                        @if ($project->client_name)<p class="project-org">{{ $project->client_name }}</p>@endif
                                        <p class="project-description">{{ $project->summary }}</p>
                                        @if ($project->description)<p class="project-description">{{ $project->description }}</p>@endif
                                        <p class="project-tools">// tools: not specified in project entry</p>
                                        @if ($project->project_url)<a class="project-link" href="{{ $project->project_url }}" target="_blank" rel="noreferrer">View project <span aria-hidden="true">&nearr;</span></a>@endif
                                    </x-glass-card>
                                    @if ($project->assets->isNotEmpty())
                                    <div class="project-carousel" data-project-carousel role="region" aria-roledescription="carousel" aria-label="{{ $project->title }} image carousel" tabindex="0">
                                        <div class="project-carousel-viewport">
                                            <div class="project-media-grid project-carousel-track" data-carousel-track>
                                        @foreach ($project->assets as $asset)
                                            @if ($asset->public_url)
                                                @php
                                                    [$imageWidth, $imageHeight] = $projectImageDimensions[basename($asset->storage_path)] ?? [null, null];
                                                @endphp
                                                    @if ($asset->asset_type === 'video')
                                                <figure class="project-image-tile project-carousel-video" data-carousel-slide data-project-card data-project-category="{{ $projectFilterCategories }}" aria-label="Video {{ $loop->iteration }} of {{ $loop->count }}">
                                                        <video controls preload="metadata" aria-label="{{ $asset->alt_text ?: $project->title }}"><source src="{{ $asset->public_url }}"></video>
                                                        @if ($asset->caption)<figcaption>{{ $asset->caption }}</figcaption>@endif
                                                </figure>
                                                    @else
                                                <button class="project-image-tile project-carousel-slide" type="button" data-carousel-slide data-project-card data-project-category="{{ $projectFilterCategories }}" aria-label="Image {{ $loop->iteration }} of {{ $loop->count }}">
                                                        <img
                                                            @if ($imageWidth && $imageHeight) width="{{ $imageWidth }}" height="{{ $imageHeight }}" @endif
                                                            src="{{ $asset->public_url }}"
                                                            alt="{{ $asset->alt_text ?: $project->title }}"
                                                            loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                                            decoding="async"
                                                        >
                                                </button>
                                                    @endif
                                            @endif
                                        @endforeach
                                            </div>
                                        </div>
                                        <div class="project-carousel-controls">
                                            <button class="project-carousel-button" type="button" data-carousel-prev aria-label="Previous image" disabled>&larr;</button>
                                            <span class="project-carousel-status" data-carousel-status aria-live="polite">1-{{ min(3, $project->assets->count()) }} / {{ $project->assets->count() }}</span>
                                            <button class="project-carousel-button" type="button" data-carousel-next aria-label="Next image">&rarr;</button>
                                        </div>
                                    </div>
                                    @endif
                                    @if ($isIpMonitoringProject)
                                        <x-project-screenshot-gallery :screenshots="$ipMonitoringScreenshots" category="Web, Internship" />
                                    @elseif ($isFundingPortalProject)
                                        <x-project-screenshot-gallery :screenshots="$fundingPortalScreenshots" category="Web, Internship" />
                                    @elseif ($isTopClassProject)
                                        <x-project-screenshot-gallery :screenshots="$topClassScreenshots" :category="$project->category" />
                                    @endif
                                    @if ($isBluemiraProject)
                                        <x-project-screenshot-gallery :screenshots="$bluemiraImages" :category="$project->category" />
                                        <div class="project-carousel" data-project-carousel role="region" aria-roledescription="carousel" aria-label="{{ $project->title }} videos" tabindex="0">
                                            <div class="project-carousel-viewport">
                                                <div class="project-media-grid project-carousel-track" data-carousel-track>
                                                    @foreach ($bluemiraVideos as $videoUrl)
                                                        <figure class="project-image-tile project-carousel-video" data-carousel-slide data-project-card data-project-category="{{ $projectFilterCategories }}" aria-label="Video {{ $loop->iteration }} of {{ $loop->count }}">
                                                            <video controls preload="metadata" aria-label="Bluemira Jewelry video {{ $loop->iteration }}"><source src="{{ $videoUrl }}" type="video/mp4"></video>
                                                        </figure>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="project-carousel-controls">
                                                <button class="project-carousel-button" type="button" data-carousel-prev aria-label="Previous video" disabled>&larr;</button>
                                                <span class="project-carousel-status" data-carousel-status aria-live="polite">1-{{ min(3, count($bluemiraVideos)) }} / {{ count($bluemiraVideos) }}</span>
                                                <button class="project-carousel-button" type="button" data-carousel-next aria-label="Next video">&rarr;</button>
                                            </div>
                                        </div>
                                    @endif
                                </article>
                                @endunless
                            @endforeach
                            @unless ($hasIpMonitoringProject)
                                <article class="project-entry" data-reveal>
                                    <x-glass-card class="project-caption" data-project-card data-project-category="Web, Internship">
                                        <div class="project-meta"><x-tag>Internship</x-tag><x-tag>Web</x-tag></div>
                                        <h3 class="project-title">IP and Monitoring System Project</h3>
                                        <p class="project-description">A web system for managing intellectual property records, applications, and commercialization details, developed during my internship with the PSAU Office of Innovation.</p>
                                        <p class="project-tools">// tools: Laravel, PHP</p>
                                    </x-glass-card>
                                    <x-project-screenshot-gallery :screenshots="$ipMonitoringScreenshots" category="Web, Internship" />
                                </article>
                            @endunless
                            @unless ($hasFundingPortalProject)
                                <article class="project-entry" data-reveal>
                                    <x-glass-card class="project-caption" data-project-card data-project-category="Web, Internship">
                                        <div class="project-meta"><x-tag>Internship</x-tag><x-tag>Web</x-tag></div>
                                        <h3 class="project-title">Technology Business Incubator Funding Portal</h3>
                                        <p class="project-description">A funding portal connecting startups and MSMEs with capital, with staff tools for managing the funder directory and program information.</p>
                                        <p class="project-tools">// tools: Laravel, PHP</p>
                                    </x-glass-card>
                                    <x-project-screenshot-gallery :screenshots="$fundingPortalScreenshots" category="Web, Internship" />
                                </article>
                            @endunless
                        </div>
                        <p class="empty-state" data-project-empty hidden>No projects are listed in this category yet.</p>
                    @endif
                </section>

                <section class="section-block skills-section" id="skills" aria-labelledby="skills-title">
                    <div class="section-head skills-copy" data-depth-reveal="left">
                        <div>
                            <p class="section-kicker">03 / capabilities</p>
                            <h2 class="section-title" id="skills-title">Tools &amp; <span class="title-outline">skills.</span></h2>
                        </div>
                        <p class="section-note">I can support a project from its first working prototype through to the details that make it clear and useful.</p>
                    </div>
                    @php
                        $skillGroups = $skills->isEmpty()
                            ? collect([
                                'web' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel'],
                                'programming' => ['Java', 'C++', 'Python (basic)'],
                                'data & IoT' => ['MySQL', 'Firebase', 'Android Studio', 'ESP32', 'Arduino'],
                                'creative' => ['Photoshop', 'Canva', 'CapCut'],
                                'automation & AI' => ['Zapier', 'OpenAI', 'Claude', 'Gemini'],
                            ])
                            : $skills->map(fn ($categorySkills) => $categorySkills->pluck('name'));
                    @endphp
                    <div class="skills-content-layout">
                        <div class="skill-groups-grid">
                            @foreach ($skillGroups as $category => $categorySkills)
                                @php
                                    $categorySlug = \Illuminate\Support\Str::slug($category);
                                    $categoryLabel = match (strtolower($category)) {
                                        'web' => 'Web',
                                        'programming' => 'Programming',
                                        'data & iot' => 'Data & IoT',
                                        'creative' => 'Creative',
                                        'automation & ai' => 'Automation & AI',
                                        default => \Illuminate\Support\Str::headline($category),
                                    };
                                @endphp
                                <x-glass-card class="skill-group-card skill-group-card--{{ $categorySlug }}" data-depth-reveal="card">
                                    <h3>{{ $categoryLabel }}</h3>
                                    <div class="skill-chip-list">
                                        @foreach ($categorySkills as $skill)
                                            <span class="skill-chip">{{ is_string($skill) ? $skill : $skill->name }}</span>
                                        @endforeach
                                    </div>
                                </x-glass-card>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="section-block credentials-section" id="credentials" aria-labelledby="credentials-title">
                    <div class="section-head" data-depth-reveal="right">
                        <div>
                            <p class="section-kicker">04 / technical development</p>
                            <h2 class="section-title" id="credentials-title"><span class="title-outline">Relevant</span> <span class="title-gradient">training.</span></h2>
                        </div>
                        <p class="section-note">Additional training in cybersecurity, databases, and applied AI.</p>
                    </div>
                    <div class="credentials-layout credentials-layout--focused">
                        <x-glass-card class="credentials-card" data-depth-reveal="card">
                            <h3>IT training &amp; certificates</h3>
                            <ul>
                                <li><strong>Introduction to Modern AI</strong><span>Cisco Networking Academy Program · DICT-ITU DTC · 2026</span></li>
                                <li><strong>Cyber Threat Monitoring Level 1</strong><span>Blue Phenix Skills Training Center Corp. · 2026</span></li>
                                <li><strong>Introduction to SQL &amp; MongoDB</strong><span>Simplilearn · 2024</span></li>
                            </ul>
                        </x-glass-card>
                    </div>
                </section>

                <section class="section-block about-section" id="about" aria-labelledby="about-title">
                    <div class="section-head" data-depth-reveal="left">
                        <div>
                            <p class="section-kicker">05 / let&rsquo;s work together</p>
                            <h2 class="section-title" id="about-title">Have a <span class="title-outline">project</span> <span class="title-gradient">in mind?</span></h2>
                        </div>
                    </div>
                    <div class="about-layout">
                        <x-glass-card class="about-contact-card" data-depth-reveal="card">
                            <div class="about-contact-grid">
                                <div class="about-copy">
                            <p class="section-kicker">Information Technology graduate · 2026</p>
                            <p class="about-lede">I connect technical problem-solving with creative production.</p>
                            <p>My work spans Laravel and PHP applications, database-backed systems, IoT prototypes, and practical automations. I also create visual content through product photography editing, graphic design, and AI-assisted video. I enjoy documenting what I build and helping others understand how it works.</p>
                            <p class="project-org">B.S. Information Technology · Pampanga State Agricultural University</p>
                            <p class="project-tools">// based in Mexico, Pampanga, Philippines</p>
                                </div>
                                <div class="about-contact-content">
                            <div class="contact-content">
                                <h3 class="about-contact-title"><span class="prompt">$</span> Let&rsquo;s talk about what you&rsquo;re building:</h3>
                                <p class="contact-line">github: <a href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer">github.com/carilloaltrina</a></p>
                                @if ($portfolioEmail)<p class="contact-line">email: {{ $portfolioEmail }}</p>@endif
                                @if ($portfolioPhone)<p class="contact-line">phone: {{ $portfolioPhone }}</p>@endif
                                @unless ($portfolioEmail || $portfolioPhone)
                                    <p class="contact-line">Send me a message on GitHub to discuss a role, project, or collaboration.</p>
                                @endunless
                                <div class="contact-actions">
                                    <a class="button button-secondary" href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer">GitHub <span aria-hidden="true">&nearr;</span></a>
                                    @if ($portfolioEmail)<a class="button button-secondary" href="mailto:{{ $portfolioEmail }}">Email</a>@endif
                                    @if ($portfolioPhone)<a class="button button-secondary" href="tel:{{ preg_replace('/[^0-9+]/', '', $portfolioPhone) }}">Call</a>@endif
                                </div>
                            </div>
                                </div>
                            </div>
                        </x-glass-card>
                    </div>
                </section>
            </main>

            <footer class="site-footer">
                <p class="footer-outline" aria-hidden="true">ALTRINA CARILLO</p>
                <div class="footer-bottom">
                    <small>&copy; {{ date('Y') }} Altrina Carillo</small>
                    <small>Work / Projects / About</small>
                    <a href="#home">Back to top &uarr;</a>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
