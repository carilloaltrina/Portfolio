<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff7fa">
    <meta name="description" content="Altrina Carillo's web, multimedia, and creative work.">
    <title>Altrina Carillo — Portfolio</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
                --font-mono: 'JetBrains Mono', ui-monospace, monospace;
                --font-display: 'Bricolage Grotesque', 'DM Sans', sans-serif;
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
                        <span class="brand-mark">&lt;AC /&gt;</span>
                        <span class="brand-name">Altrina Carillo</span>
                    </a>
                    <div class="nav-links">
                        <a href="#experience">./experience</a>
                        <a href="#projects">./projects</a>
                        <a href="#skills">./skills</a>
                        <a href="#about">./about</a>
                    </div>
                    <div class="nav-actions">
                        <a class="button button-dark" href="#about">Say hello <span aria-hidden="true">&nearr;</span></a>
                    </div>
                </nav>
            </header>

            <main id="home">
                <section class="hero-section" aria-labelledby="hero-title">
                    <div class="hero-copy" data-reveal>
                        <p class="hero-badge"><span class="availability-dot" aria-hidden="true"></span> Open to projects</p>
                        <h1 class="hero-title" id="hero-title">Hi, I&rsquo;m Altrina.<br>I build <span class="hero-highlight">for the web.</span></h1>
                        <p class="hero-intro">I create for the web and work across video editing, photography, and automation workflows. I&rsquo;m curious about the details that make useful things feel personal.</p>
                        <div class="hero-actions">
                            <a class="button button-primary" href="#projects">View projects <span aria-hidden="true">&darr;</span></a>
                            <a class="button button-secondary" href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer">GitHub <span aria-hidden="true">&nearr;</span></a>
                        </div>
                        <div class="tag-list" aria-label="Creative disciplines">
                            <x-tag>&lt;Web /&gt;</x-tag>
                            <x-tag>&lt;Video /&gt;</x-tag>
                            <x-tag>&lt;Photo /&gt;</x-tag>
                            <x-tag>&lt;Automation /&gt;</x-tag>
                        </div>
                    </div>

                    <div class="workspace-stage" data-reveal>
                        <x-glass-card class="editor-window">
                            <x-window-bar filename="altrina.ts" />
                            <div class="editor-tabs" aria-hidden="true"><span class="editor-tab-active">altrina.ts</span><span>portfolio</span><span>main</span></div>
                            <div class="code-scroll" tabindex="0" aria-label="Altrina's profile code sample">
                                <pre><code><span class="code-line-number">1</span><span class="syntax-keyword">const</span> altrina = {
<span class="code-line-number">2</span>  name: <span class="syntax-string">"Altrina Carillo"</span>,
<span class="code-line-number">3</span>  role: <span class="syntax-string">"Web developer &amp; multimedia creator"</span>,
<span class="code-line-number">4</span>  also: [<span class="syntax-string">"video editing"</span>, <span class="syntax-string">"photography"</span>,
<span class="code-line-number">5</span>         <span class="syntax-string">"automation workflows"</span>],
<span class="code-line-number">6</span>  stack: [
@foreach ($skills->flatten() as $skill)
<span class="code-line-number">{{ $loop->iteration + 6 }}</span>    <span class="syntax-string">{{ json_encode($skill->name) }}</span>@unless ($loop->last),@endunless
@endforeach
<span class="code-line-number">{{ $skills->flatten()->count() + 7 }}</span>  ],
<span class="code-line-number">{{ $skills->flatten()->count() + 8 }}</span>  based: <span class="syntax-comment">null // add when ready</span>,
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
                                @if ($portfolioPortraitUrl)
                                    <img src="{{ $portfolioPortraitUrl }}" alt="Portrait of Altrina" fetchpriority="high">
                                @else
                                    <span aria-hidden="true">AC</span>
                                @endif
                            </div>
                        </figure>
                    </div>
                </section>

                <div class="marquee-clip" aria-hidden="true">
                    <div class="marquee-strip">
                        <div class="marquee-track">
                            <span>WEB <b>&lt;/&gt;</b> VIDEO <b>&lt;/&gt;</b> PHOTO <b>&lt;/&gt;</b> AUTOMATION <b>&lt;/&gt;</b> PUBMATS <b>&lt;/&gt;</b> &nbsp;</span>
                            <span>WEB <b>&lt;/&gt;</b> VIDEO <b>&lt;/&gt;</b> PHOTO <b>&lt;/&gt;</b> AUTOMATION <b>&lt;/&gt;</b> PUBMATS <b>&lt;/&gt;</b> &nbsp;</span>
                        </div>
                    </div>
                </div>

                <section class="section-block experience-section" id="experience" aria-labelledby="experience-title">
                    <div class="section-head" data-reveal>
                        <div>
                            <p class="section-kicker">01 / git log --career</p>
                            <h2 class="section-title" id="experience-title">Work &amp; experience.</h2>
                        </div>
                        <p class="section-note">A running log of the places, people, and responsibilities that shaped how I work.</p>
                    </div>

                    <x-terminal-block filename="git log --career" data-reveal>
                        @if (! $supabaseDatabaseIsConfigured)
                            <p class="experience-empty"><span class="terminal-prompt">$</span> Connect Supabase to show your work history here. Your role, organization, dates, and description will appear as timeline cards.</p>
                        @elseif ($experiences->isEmpty())
                            <p class="experience-empty"><span class="terminal-prompt">$</span> No experience entries yet. Add your first role in Supabase to fill out this section.</p>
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
                            <p class="section-kicker">02 / selected files</p>
                            <h2 class="section-title" id="projects-title">A flexible canvas.</h2>
                        </div>
                        <p class="section-note">Projects across code, image, motion, and the systems that help ideas get made.</p>
                    </div>

                    <div class="filter-bar" role="group" aria-label="Filter projects by category">
                        <button class="filter-button" type="button" aria-pressed="true" data-project-filter="all">All</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="web">Web</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="pubmats-design">Pubmats &amp; Design</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="video-editing">Video edit</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="photography">Photography</button>
                        <button class="filter-button" type="button" aria-pressed="false" data-project-filter="automation">Automation</button>
                    </div>

                    @if (! $supabaseDatabaseIsConfigured)
                        <div class="empty-state">Connect Supabase to show your projects here. Media cards keep their original proportions, so portrait photos display in full instead of being cropped.</div>
                    @elseif ($projects->isEmpty())
                        <div class="empty-state">No projects are listed in this category yet.</div>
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
                            @foreach ($projects as $project)
                                <article class="project-entry">
                                    <x-glass-card class="project-caption" data-project-card data-project-category="{{ $project->category }}">
                                        <div class="project-meta">
                                            <x-tag>{{ $project->category }}</x-tag>
                                            @if ($project->completed_at)<span>{{ $project->completed_at->format('Y') }}</span>@endif
                                        </div>
                                        <h3 class="project-title">{{ $project->title }}</h3>
                                        @if ($project->client_name)<p class="project-org">{{ $project->client_name }}</p>@endif
                                        <p class="project-description">{{ $project->summary }}</p>
                                        @if ($project->description)<p class="project-description">{{ $project->description }}</p>@endif
                                        <p class="project-tools">// tools: not specified in project entry</p>
                                        @if ($project->project_url)<a class="project-link" href="{{ $project->project_url }}" target="_blank" rel="noreferrer">View project <span aria-hidden="true">&nearr;</span></a>@endif
                                    </x-glass-card>
                                    <div class="project-media-grid">
                                        @foreach ($project->assets as $asset)
                                            @if ($asset->public_url)
                                                @php
                                                    [$imageWidth, $imageHeight] = $projectImageDimensions[basename($asset->storage_path)] ?? [null, null];
                                                @endphp
                                                <figure class="project-image-tile" data-project-card data-project-category="{{ $project->category }}">
                                                    @if ($asset->asset_type === 'video')
                                                        <video controls preload="metadata" aria-label="{{ $asset->alt_text ?: $project->title }}"><source src="{{ $asset->public_url }}"></video>
                                                    @else
                                                        <img
                                                            @if ($imageWidth && $imageHeight) width="{{ $imageWidth }}" height="{{ $imageHeight }}" @endif
                                                            src="{{ $asset->public_url }}"
                                                            alt="{{ $asset->alt_text ?: $project->title }}"
                                                            loading="lazy"
                                                            decoding="async"
                                                        >
                                                    @endif
                                                    @if ($asset->caption)<figcaption>{{ $asset->caption }}</figcaption>@endif
                                                </figure>
                                            @endif
                                        @endforeach
                                    </div>
                                </article>
                            @endforeach
                        </div>
                        <p class="empty-state" data-project-empty hidden>No projects are listed in this category yet.</p>
                    @endif
                </section>

                <section class="section-block skills-section" id="skills" aria-labelledby="skills-title">
                    <div class="skills-layout">
                        <div class="skills-copy" data-reveal>
                            <p class="section-kicker">03 / package.json</p>
                            <h2 class="section-title" id="skills-title">Tools &amp; skills.</h2>
                            <p>The tools and techniques I reach for while building, editing, designing, and finding a better workflow.</p>
                        </div>
                        <div class="skills-window" data-reveal>
                            <x-window-bar filename="package.json" />
                            @if (! $supabaseDatabaseIsConfigured)
                                <div class="skills-empty">Connect Supabase to list your tools here. Add a skill row whenever you learn a new tool.</div>
                            @elseif ($skills->isEmpty())
                                <div class="skills-empty">No skills added yet. Add names and categories in the Supabase <code>skills</code> table.</div>
                            @else
                                <pre class="json-code"><code>{
  <span class="json-key">"skills"</span>: {
@foreach ($skills as $category => $categorySkills)
    <span class="json-key">{{ json_encode($category) }}</span>: [
@foreach ($categorySkills as $skill)
      { <span class="json-key">"name"</span>: <span class="json-string">{{ json_encode($skill->name) }}</span>, <span class="json-key">"proficiency"</span>: <span class="json-string">{{ json_encode($skill->proficiency) }}</span> }@unless ($loop->last),@endunless
@endforeach
    ]@unless ($loop->last),@endunless
@endforeach
  }
}</code></pre>
                            @endif
                        </div>
                    </div>
                </section>

                <section class="section-block about-section" id="about" aria-labelledby="about-title">
                    <div class="section-head" data-reveal>
                        <div>
                            <p class="section-kicker">04 / about &amp; contact</p>
                            <h2 class="section-title" id="about-title">A little more about me.</h2>
                        </div>
                    </div>
                    <div class="about-layout">
                        <x-glass-card class="about-card" data-reveal>
                            <p class="section-kicker">Hello, I&rsquo;m Altrina</p>
                            <p class="about-lede">Creative, curious, and always finding a new tool to learn.</p>
                            <p>I bring together work experience, creative projects, and the tools I use to make them. I&rsquo;m interested in multimedia storytelling, video editing, photography, and practical automation workflows.</p>
                        </x-glass-card>
                        <x-terminal-block class="contact-window" filename="contact.sh" data-reveal>
                            <div class="contact-content">
                                <p class="contact-line"><span class="prompt">$</span> contact --github carilloaltrina</p>
                                <p class="contact-line">github: <a href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer">github.com/carilloaltrina</a></p>
                                @if ($portfolioEmail)<p class="contact-line">email: {{ $portfolioEmail }}</p>@endif
                                @if ($portfolioPhone)<p class="contact-line">phone: {{ $portfolioPhone }}</p>@endif
                                @unless ($portfolioEmail || $portfolioPhone)
                                    <p class="contact-line">Email and phone details are being added. For now, you can connect with me through GitHub.</p>
                                @endunless
                                <div class="contact-actions">
                                    <a class="button button-secondary" href="https://github.com/carilloaltrina" target="_blank" rel="noreferrer">GitHub <span aria-hidden="true">&nearr;</span></a>
                                    @if ($portfolioEmail)<a class="button button-secondary" href="mailto:{{ $portfolioEmail }}">Email</a>@endif
                                    @if ($portfolioPhone)<a class="button button-secondary" href="tel:{{ preg_replace('/[^0-9+]/', '', $portfolioPhone) }}">Call</a>@endif
                                </div>
                            </div>
                        </x-terminal-block>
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
