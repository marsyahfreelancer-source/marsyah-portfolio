<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title') · Admin Marsyah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/admin.css'])
</head>
<body>
<main class="adm-bg">
    <div class="adm-card">
        <aside class="adm-side">
            {{-- Logo gelombang. Ganti dengan aset Figma "Audio Wave" bila ingin persis. --}}
            <svg width="235" height="196" viewBox="0 0 235 196" fill="none" aria-hidden="true">
                @foreach ([[10,70],[32,40],[54,12],[76,52],[98,86],[120,30],[142,0],[164,44],[186,64],[208,80]] as [$x, $y])
                    <rect x="{{ $x }}" y="{{ $y }}" width="14" height="{{ 196 - 2 * $y }}" rx="3" fill="#93c5fd"/>
                @endforeach
            </svg>
            <p>@yield('side_text', 'Hello! make some projects and change the world')</p>
        </aside>
        <section class="adm-main">
            <div class="adm-form">
                @if (session('status'))
                    <div class="adm-alert" role="status">{{ session('status') }}</div>
                @endif
                @yield('content')
            </div>
        </section>
    </div>
</main>
</body>
</html>
