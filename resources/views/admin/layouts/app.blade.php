<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title') · Admin Marsyah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css'])
</head>
<body>
@php $me = \Illuminate\Support\Facades\DB::table('profiles')->first(); @endphp
<div class="adm-bg adm-bg--top">
    <div class="adm-shell">
        <aside class="adm-nav">
            <div class="adm-brand">
                <svg width="36" height="30" viewBox="0 0 235 196" fill="none" aria-hidden="true">
                    @foreach ([[10,70],[32,40],[54,12],[76,52],[98,86],[120,30],[142,0],[164,44],[186,64],[208,80]] as [$x, $y])
                        <rect x="{{ $x }}" y="{{ $y }}" width="14" height="{{ 196 - 2 * $y }}" rx="3" fill="#93c5fd"/>
                    @endforeach
                </svg>
                <div><strong>{{ $me->name ?? 'Admin' }}</strong><small>Admin Panel</small></div>
            </div>
            <nav>
                @foreach ([
                    ['admin.dashboard', 'admin.dashboard', 'Dashboard', 'home'],
                    ['admin.profile*', 'admin.profile', 'Profile', 'user'],
                    ['admin.projects*', 'admin.projects', 'Projects', 'folder'],
                    ['admin.skill*', 'admin.skills', 'Skills', 'code'],
                    ['admin.certificate*', 'admin.certificates', 'Certificates', 'award'],
                    ['admin.settings*', 'admin.settings', 'Settings', 'gear'],
                ] as [$pattern, $to, $label, $icon])
                    <a href="{{ route($to) }}" @class(['is-active' => request()->routeIs($pattern)])><x-admin.icon :name="$icon" />{{ $label }}</a>
                @endforeach
            </nav>
            <button type="button" class="adm-out" onclick="document.getElementById('logoutModal').showModal()"><x-admin.icon name="logout" />Log Out</button>
        </aside>

        <main class="adm-content">
            <header class="adm-head">
                <div>
                    <h1>@yield('heading')</h1>
                    <p>@yield('subtitle')</p>
                </div>
                <div>@yield('actions')</div>
            </header>
            @yield('content')
        </main>
    </div>
</div>

@if (session('ok')) <div class="adm-toast" role="status">{{ session('ok') }}</div> @endif
@if ($errors->any()) <div class="adm-toast adm-toast--err" role="alert">{{ $errors->first() }}</div> @endif

<dialog id="nameModal" class="adm-modal">
    <form method="POST" id="nameForm">
        @csrf
        <input type="hidden" name="_method" id="nameMethod" value="POST">
        <span id="nameExtra"></span>
        <h2 id="nameTitle"></h2>
        <input class="adm-input" name="name" id="nameInput" required maxlength="255" aria-label="Nama">
        <div class="adm-modal-actions">
            <button type="button" class="adm-btn-ghost" data-close>Batal</button>
            <button class="adm-btn-sm">Simpan</button>
        </div>
    </form>
</dialog>

<dialog id="confirmModal" class="adm-modal">
    <form method="POST" id="confirmForm">
        @csrf @method('DELETE')
        <h2>Hapus data?</h2>
        <p id="confirmText"></p><p>Tindakan ini tidak bisa dibatalkan.</p>
        <div class="adm-modal-actions">
            <button type="button" class="adm-btn-ghost" data-close>Batal</button>
            <button class="adm-btn-sm adm-btn-del">Hapus</button>
        </div>
    </form>
</dialog>

<dialog id="logoutModal" class="adm-modal">
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <h2>Keluar dari admin?</h2>
        <p>Kamu perlu login lagi untuk mengelola portofolio.</p>
        <div class="adm-modal-actions">
            <button type="button" class="adm-btn-ghost" data-close>Batal</button>
            <button class="adm-btn-sm">Log out</button>
        </div>
    </form>
</dialog>

<script>
    const $ = (s) => document.querySelector(s);
    function nameModal(title, action, method = 'POST', value = '', extra = {}) {
        $('#nameTitle').textContent = title;
        $('#nameForm').action = action;
        $('#nameMethod').value = method;
        $('#nameInput').value = value;
        $('#nameExtra').innerHTML = Object.entries(extra).map(([k, v]) => `<input type="hidden" name="${k}" value="${v}">`).join('');
        $('#nameModal').showModal();
        $('#nameInput').focus();
    }
    function confirmDelete(action, text) {
        $('#confirmForm').action = action;
        $('#confirmText').textContent = text;
        $('#confirmModal').showModal();
    }
    document.addEventListener('click', (e) => { if (e.target.matches('[data-close]')) e.target.closest('dialog').close(); });
    setTimeout(() => document.querySelectorAll('.adm-toast').forEach((t) => t.remove()), 4500);
</script>
@stack('scripts')
</body>
</html>
