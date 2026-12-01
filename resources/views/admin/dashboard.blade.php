@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Welcome back, ' . $first . '!')
@section('subtitle', 'Kelola semua yang tampil di website portofoliomu.')

@section('content')
    <div class="adm-stats">
        <div class="adm-panel"><small>Projects</small><strong>{{ $stats['projects'] }}</strong><span>In {{ $stats['project_cats'] }} categories</span></div>
        <div class="adm-panel"><small>Skills</small><strong>{{ $stats['skills'] }}</strong><span>In {{ $stats['skill_cats'] }} categories</span></div>
        <div class="adm-panel"><small>Certificates</small><strong>{{ $stats['certs'] }}</strong><span>In {{ $stats['cert_cats'] }} categories</span></div>
        <a href="{{ route('admin.projects.create') }}" class="adm-panel adm-quick"><small>Quick actions</small><b>Add a project</b><span>+ New project</span></a>
    </div>

    <section class="adm-panel mt">
        <h2>Certificates in category</h2>
        @forelse ($certCats as $c)
            <div class="adm-barrow"><span>{{ $c->name }}</span><b>{{ $c->total }}</b></div>
            <div class="adm-bar"><i style="width: {{ $maxCert ? max(6, round($c->total / $maxCert * 100)) : 0 }}%"></i></div>
        @empty
            <p class="adm-muted">Belum ada kategori sertifikat.</p>
        @endforelse
    </section>

    <section class="adm-panel mt">
        <h2>Skills by category</h2>
        @forelse ($skillCats as $c)
            <div style="display:grid;grid-template-columns:120px 1fr;gap:8px;margin-bottom:8px;font-size:14px">
                <span>{{ $c->name }}</span>
                <span>@foreach ($c->skills as $s)<span class="adm-chip">{{ $s }}</span>@endforeach</span>
            </div>
        @empty
            <p class="adm-muted">Belum ada skill.</p>
        @endforelse
    </section>

    <section class="adm-panel mt">
        <h2>Projects</h2>
        <div class="adm-scroll">
            <table class="adm-table">
                <thead><tr><th>Title</th><th>Category</th><th>Skills</th><th>Demo</th><th>Github</th></tr></thead>
                <tbody>
                @forelse ($projects as $p)
                    <tr>
                        <td><b>{{ $p->title }}</b></td>
                        <td>{{ $p->category ?? '—' }}</td>
                        <td>{{ $p->skills->join(', ') ?: '—' }}</td>
                        <td class="adm-muted">{{ $p->demo_url ? 'Set' : 'Not set' }}</td>
                        <td class="adm-muted">{{ $p->github_url ? 'Set' : 'Not set' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="adm-muted">Belum ada project. Klik “Add a project” untuk mulai.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
