<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Portofolio · MarsyahAdeliaPutri</title>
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
        <a href="#home" class="on">Home</a><a href="#skill">Skill</a><a href="#project">Project</a><a
            href="#certificate">Certificate</a><a href="#contact">Contact</a>
    </nav>

    <section id="home">
        <div>
            <div class="hello">✦ halo, aku</div>
            <h1 id="name"></h1>
            <p class="role">Aku seorang <b id="typed"></b></p>
            <a class="cta" href="#project">Lihat karyaku <span>→</span></a>
        </div>
        <svg class="spin" viewBox="0 0 120 120">
            <defs>
                <path id="c" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0" />
            </defs><text>
                <textPath href="#c">scroll ke bawah • scroll ke bawah • </textPath>
            </text><text x="53" y="68" style="font-size:22px;letter-spacing:0">↓</text>
        </svg>
    </section>

    <section id="skill">
        <div class="rv"><span class="tag">01 — Kemampuan</span>
            <h2>Alat-alat <i>ajaibku</i></h2>
        </div>
        <div class="rows rv">
            <div class="track">
                @foreach (range(1, 2) as $i)
                @foreach ($categories as $category)
                @foreach ($category->skills as $skill)
                <span>{{ $skill->name }}</span>
                @endforeach
                @endforeach
                @endforeach
            </div>
            <div class="track rev"><span>UI Design</span><span>Animasi</span><span>REST
                    API</span><span>Responsive</span><span>State Mgmt</span><span>Problem Solving</span><span>UI
                    Design</span><span>Animasi</span><span>REST API</span><span>Responsive</span><span>State
                    Mgmt</span><span>Problem Solving</span></div>
        </div>
        <div class="grid">
            @foreach ($categories as $category)
            <div class="card rv">
                <h3>{{ $category->name }}</h3>
                @foreach ($category->skills as $skill)
                <div class="bar" style="--v:{{ $skill->percentage }}%">
                    <p>{{ $skill->name }} <span>{{ $skill->percentage }}%</span></p>
                    <i></i>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </section>

    <section id="project">
        <div class="rv"><span class="tag">02 — Karya</span>
            <h2>Proyek <i>pilihan</i></h2>
        </div>
        <div class="grid proj">
            @foreach ($projects as $project)
            <a href="{{ $project->url }}" target="_blank" rel="noopener noreferrer" class="card pcard rv">
                <div class="cover" style="background:{{ $project->cover_color }}">
                    @if ($project->cover_image)
                    <img src="{{ asset($project->cover_image) }}" alt="{{ $project->title }}">
                    @endif
                </div>
                <div class="pbody">
                    <h3>{{ $project->title }} <span class="arrow">↗</span></h3>
                    <p>{{ $project->description }}</p>
                    <div class="chips">
                        @foreach ($project->tech ?? [] as $tech)
                        <span>{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <section id="certificate">
        <div class="rv"><span class="tag">03 — Pencapaian</span>
            <h2>Koleksi <i>sertifikat</i></h2>
        </div>
        <div class="certs rv">
            @foreach ($certificates as $cert)
            <div class="pol" style="--r:{{ $cert->rotation }}deg">
                <div class="ph" style="background:{{ $cert->bg_color }}">
                    @if ($cert->image_path)
                    <img src="{{ asset($cert->image_path) }}" alt="{{ $cert->title }}">
                    @endif
                </div>
                <p>{{ $cert->title }}<br><small>{{ $cert->issuer }} · {{ $cert->year }}</small></p>
            </div>
            @endforeach
        </div>
    </section>

    <section id="contact">
        <div class="rv">
            <span class="tag">04 — Kontak</span>
            <p class="big serif" style="margin-top:14px">Yuk, <u>ngobrol</u><br>bareng!</p>
            <a class="mail" id="mag" href="mailto:marsyahadeliaputri@gmail.com">marsyahadeliaputri@gmail.com
                ✉</a>
            <div class="soc"><a href="#">Instagram</a><a href="#">GitHub</a><a href="#">LinkedIn</a><a
                    href="#">WhatsApp</a></div>
        </div>
    </section>
    <footer>© 2026 MarsyahAdeliaPutri · dibuat dengan ♥</footer>
</body>

</html>