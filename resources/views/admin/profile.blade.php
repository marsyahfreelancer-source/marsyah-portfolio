@extends('admin.layouts.app')
@section('title', 'Profile')
@section('heading', 'Profile')
@section('subtitle', 'Intro dan kontak yang tampil di website portofoliomu.')
@section('actions')<button class="adm-btn-sm" form="profileForm">Save Changes</button>@endsection

@section('content')
<form id="profileForm" method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <section class="adm-panel">
        <h2>About me</h2>
        <div class="adm-line">
            @if ($profile->avatar)
                <img class="adm-avatar" src="{{ asset($profile->avatar) }}" alt="Avatar">
            @else
                <div class="adm-avatar">{{ \Illuminate\Support\Str::substr($profile->name, 0, 1) }}</div>
            @endif
            <div>
                <label class="adm-label" for="avatar">Upload avatar (gambar, maks 2 MB)</label>
                <input type="file" id="avatar" name="avatar" accept="image/*">
            </div>
        </div>

        <div class="adm-grid">
            <div class="adm-field"><label class="adm-label" for="name">Nama</label><input class="adm-input" id="name" name="name" value="{{ old('name', $profile->name) }}" required></div>
            <div class="adm-field"><label class="adm-label" for="email">Email</label><input class="adm-input" id="email" type="email" name="email" value="{{ old('email', $profile->email) }}"></div>
            <div class="adm-field"><label class="adm-label" for="location">Lokasi</label><input class="adm-input" id="location" name="location" value="{{ old('location', $profile->location) }}"></div>
            <div class="adm-field"><label class="adm-label" for="started_year">Mulai tahun</label><input class="adm-input" id="started_year" type="number" name="started_year" value="{{ old('started_year', $profile->started_year) }}"></div>
        </div>

        <div class="adm-field">
            <span class="adm-label">Roles</span>
            <div id="roles"></div>
            <div style="display:flex;gap:8px;margin-top:6px;max-width:420px">
                <input class="adm-input" id="roleInput" placeholder="Tambah role, mis. UI Designer" aria-label="Role baru">
                <button type="button" class="adm-btn-ghost" id="roleAdd">Add</button>
            </div>
        </div>

        <div class="adm-field"><label class="adm-label" for="description">Deskripsi</label><textarea class="adm-input" id="description" name="description" rows="4">{{ old('description', $profile->description) }}</textarea></div>

        <div class="adm-grid">
            <div class="adm-field">
                <label class="adm-label" for="cv">CV (PDF) <span class="adm-muted">— sekarang: {{ $profile->cv ?? 'belum ada' }}</span></label>
                <input type="file" id="cv" name="cv" accept="application/pdf">
            </div>
            <div class="adm-field" style="align-self:end">
                <label style="font-size:14px"><input type="checkbox" name="available" value="1" @checked(old('available', $profile->available))> Tersedia untuk pekerjaan</label>
            </div>
        </div>
    </section>

    <section class="adm-panel mt">
        <div class="adm-sec"><h2>Social links</h2><button type="button" class="adm-btn-sm" id="linkAdd">Add link</button></div>
        <div id="links"></div>
    </section>
</form>
@endsection

@push('scripts')
<script>
    (function () {
        const roles = document.getElementById('roles'), roleInput = document.getElementById('roleInput');
        function chip(v) {
            const s = document.createElement('span'); s.className = 'adm-chip'; s.append(v + ' ');
            const h = document.createElement('input'); h.type = 'hidden'; h.name = 'roles[]'; h.value = v;
            const x = document.createElement('button'); x.type = 'button'; x.textContent = '×'; x.setAttribute('aria-label', 'Hapus ' + v); x.onclick = () => s.remove();
            s.append(h, x); roles.append(s);
        }
        @json($roles).forEach(chip);
        document.getElementById('roleAdd').onclick = () => { const v = roleInput.value.trim(); if (v) { chip(v); roleInput.value = ''; } };
        roleInput.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); document.getElementById('roleAdd').click(); } });

        const links = document.getElementById('links');
        function row(n = '', u = '') {
            const k = Math.random().toString(36).slice(2), d = document.createElement('div'); d.className = 'adm-linkrow';
            d.innerHTML = `<input class="adm-input" name="links[${k}][name]" placeholder="Instagram" aria-label="Nama link"><input class="adm-input" name="links[${k}][url]" placeholder="https://..." aria-label="URL"><button type="button" class="adm-ic adm-ic--del" aria-label="Hapus link">×</button>`;
            const i = d.querySelectorAll('input'); i[0].value = n; i[1].value = u;
            d.querySelector('button').onclick = () => d.remove(); links.append(d);
        }
        @json($links->map(fn ($l) => ['n' => $l->name, 'u' => $l->url])->values()).forEach((l) => row(l.n, l.u));
        document.getElementById('linkAdd').onclick = () => row();
    })();
</script>
@endpush
