@extends('admin.layouts.app')
@section('title', 'Projects')
@section('heading', 'Projects')
@section('subtitle', 'Kartu project yang tampil di website portofoliomu.')
@section('actions')<a href="{{ route('admin.projects.create') }}" class="adm-btn-sm">+ New project</a>@endsection

@section('content')
    <section class="adm-panel">
        <div class="adm-scroll">
            <table class="adm-table">
                <thead><tr><th>Order</th><th>Project</th><th>Category</th><th>Skills</th><th>Demo</th><th>Github</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse ($projects as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><b>{{ $p->title }}</b><small>{{ \Illuminate\Support\Str::limit($p->description, 60) }}</small></td>
                        <td>@if ($p->category)<span class="adm-chip">{{ $p->category }}</span>@else — @endif</td>
                        <td>@foreach ($p->skills as $s)<span class="adm-chip">{{ $s }}</span>@endforeach</td>
                        <td class="adm-muted">{{ $p->demo_url ? 'Set' : 'Not set' }}</td>
                        <td class="adm-muted">{{ $p->github_url ? 'Set' : 'Not set' }}</td>
                        <td>
                            <div class="adm-acts">
                                <a class="adm-ic adm-ic--edit" href="{{ route('admin.projects.edit', $p->id) }}" aria-label="Edit {{ $p->title }}"><x-admin.icon name="edit" :size="14" /></a>
                                <button type="button" class="adm-ic adm-ic--del" aria-label="Hapus {{ $p->title }}" onclick='confirmDelete(@json(route("admin.projects.destroy", $p->id)), @json("Hapus project " . $p->title . "?", 15))'><x-admin.icon name="trash" :size="14" /></button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="adm-muted">Belum ada project.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="adm-panel mt">
        <div class="adm-sec">
            <div><h2 style="margin:0">Project categories</h2><small class="adm-muted">Dipakai sebagai filter di website portofolio.</small></div>
            <button type="button" class="adm-btn-ghost" onclick='nameModal("Kategori project baru", @json(route("admin.project-categories.store")))'>Add category</button>
        </div>
        @forelse ($categories as $c)
            <span class="adm-chip">
                {{ $c->name }} <span class="adm-muted">/{{ $c->slug }}</span>
                <button type="button" aria-label="Hapus kategori {{ $c->name }}" onclick='confirmDelete(@json(route("admin.project-categories.destroy", $c->id)), @json("Hapus kategori " . $c->name . "? Project di dalamnya jadi tanpa kategori.", 15))'>×</button>
            </span>
        @empty
            <p class="adm-muted">Belum ada kategori.</p>
        @endforelse
    </section>
@endsection
