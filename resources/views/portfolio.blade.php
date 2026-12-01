<!DOCTYPE html>
<html lang="id">

@php
    $parts = preg_split('/\s+/', trim($profile->name));
    $first = $parts[0] ?? $profile->name;
    $last = $parts[1] ?? '';
    $years = $profile->started_year ? max(now()->year - (int) $profile->started_year, 1) : 0;
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Portofolio · {{ str_replace(' ', '', $profile->name) }}</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;1,9..144,500&family=Space+Grotesk:wght@400;500;700&display=swap">
    @vite(['resources/css/portfolio.css', 'resources/js/portfolio.js'])
</head>

<body>
    <div class="blob b1"></div>
    <div class="blob b2"></div>
    <div id="glow"></div>
    <button id="theme" aria-label="Ganti tema">◐</button>
    <nav id="nav">
        <div id="pill"></div>
        <a href="#home" class="on">Home</a><a href="#project">Project</a><a href="#experiences">Experiences</a><a
            href="#contact">Contact</a>
    </nav>

    {{-- ============ HOME ============ --}}
    <section id="home">
        <div class="hero-left">
            <div class="hello">✦ hai, my name is</div>
            <h1 id="name" data-first="{{ $first }}" data-last="{{ $last }}">{{ $profile->name }}
            </h1>
            <p class="role">Aku seorang <b id="typed" data-roles="{{ json_encode($profile->roles ?? []) }}"></b>
            </p>
        </div>
        <div class="hero-left">
            <div>
                @foreach (preg_split('/\R+/', trim($profile->description ?? '')) as $line)
                    @if ($line !== '')
                        <p>{!! preg_replace('/\b(Flutter|Laravel)\b/', '<b>$1</b>', e($line)) !!}</p>
                    @endif
                @endforeach
                <div class="chips">
                    @if ($profile->location)
                        <span>📍 {{ $profile->location }}</span>
                    @endif
                    <span>{{ $profile->available ? '💼 Terbuka untuk proyek' : '⏸ Belum menerima proyek' }}</span>
                    <span>☕ Suka ngoding malam hari</span>
                </div>
            </div>

            <div class="stats-row">
                <div class="stat rv"><b data-to="{{ $projects->count() }}">0</b><sup>+</sup><span>Proyek</span></div>
                <div class="stat rv"><b
                        data-to="{{ $certGroups->sum(fn($g) => count($g['items'])) }}">0</b><sup>+</sup><span>Sertifikat</span>
                </div>
                <div class="stat rv"><b data-to="{{ $years }}">0</b><sup>+</sup><span>Tahun belajar</span></div>
            </div>

            <div class="acts">
                <a class="cta" href="#project">See my works<span>→</span></a>
                @if ($profile->cv)
                    <a class="cta alt" href="{{ asset($profile->cv) }}" download>Download CV</a>
                @endif
            </div>
        </div>

        <svg class="spin" viewBox="0 0 120 120" aria-hidden="true">
            <defs>
                <path id="c" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0" />
            </defs>
            <text>
                <textPath href="#c">scroll ke bawah • scroll ke bawah • </textPath>
            </text>
            <text x="53" y="68" style="font-size:22px;letter-spacing:0">↓</text>
        </svg>
    </section>

    {{-- ============ PROJECT ============ --}}
    <section id="project">
        <h2 class="sec-title">What i create ?</h2>

        <div class="seg" id="projSeg" role="tablist" aria-label="Filter project">
            <i class="ind"></i>
            <button role="tab" aria-selected="true"
                data-f="all">Semua<small>{{ $projects->count() }}</small></button>
            @foreach ($projectCategories as $cat)
                <button role="tab" aria-selected="false"
                    data-f="{{ $cat->slug }}">{{ $cat->name }}<small>{{ $cat->projects_count }}</small></button>
            @endforeach
        </div>

        <div class="slider" id="projects">
            @foreach ($projects as $project)
                <article class="pc" data-cat="{{ $project->category?->slug ?? 'lainnya' }}">
                    <div class="pc-top">
                        <span class="ico-folder" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z" />
                            </svg>
                        </span>
                        <span class="badge">{{ $project->category?->name ?? 'Lainnya' }}</span>
                    </div>
                    <h3>{{ $project->title }}</h3>
                    <p>{{ $project->description }}</p>
                    <ul class="pills">
                        @foreach ($project->skills as $skill)
                            <li>{{ $skill->name }}</li>
                        @endforeach
                    </ul>
                    <div class="pc-foot">
                        {{-- GitHub --}}
                        @if ($project->github_url)
                            <a class="ico-btn" href="{{ $project->github_url }}" target="_blank" rel="noopener"
                                aria-label="Lihat kode di GitHub" title="Kode di GitHub">
                                <svg viewBox="0 0 16 16" fill="currentColor">
                                    <path
                                        d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z" />
                                </svg>
                            </a>
                        @else
                            <span class="ico-btn off" title="Kode segera hadir">
                                <svg viewBox="0 0 16 16" fill="currentColor">
                                    <path
                                        d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z" />
                                </svg>
                            </span>
                        @endif

                        {{-- Demo --}}
                        @if ($project->demo_url)
                            <a class="ico-btn" href="{{ $project->demo_url }}" target="_blank" rel="noopener"
                                aria-label="Buka demo" title="Demo">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M14 3h7v7M10 14 21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5" />
                                </svg>
                            </a>
                        @else
                            <span class="ico-btn off" title="Demo segera hadir">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M14 3h7v7M10 14 21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5" />
                                </svg>
                            </span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ============ EXPERIENCES (tabel certificates) ============ --}}
    <section id="experiences">
        <h2 class="sec-title">What i've done?</h2>
        <div class="seg" id="certSeg" role="tablist" aria-label="Kategori pengalaman"><i class="ind"></i>
        </div>
        <div class="cpanel" id="certPanel" role="tabpanel"></div>
        <script type="application/json" id="certData">@json($certGroups)</script>
    </section>

    {{-- ============ CONTACT ============ --}}
    <section id="contact">
        <div class="rv">
            <span class="tag">Contact</span>
            <p class="big serif" style="margin-top:14px">Lets, know<u>Me</u><br>more!</p>
            @if ($profile->email)
                <a class="mail" id="mag" href="mailto:{{ $profile->email }}">{{ $profile->email }} ✉</a>
            @endif
            <div class="soc">
                @foreach ($socialLinks as $link)
                    <a href="{{ $link->url }}"
                        @if ($link->url !== '#') target="_blank" rel="noopener" @endif>{{ $link->name }}</a>
                @endforeach
            </div>
        </div>
    </section>
    <footer>© {{ now()->year }} marsyahfreelancer</footer>
</body>

</html>
