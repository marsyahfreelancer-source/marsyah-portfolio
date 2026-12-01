@extends('admin.layouts.app')
@php $editing = (bool) $project; @endphp
@section('title', $editing ? 'Edit project' : 'Project baru')
@section('heading', $editing ? 'Edit project' : 'Project baru')
@section('subtitle', 'Isi detail project yang akan tampil di portofoliomu.')

@section('content')
<form method="POST" action="{{ $editing ? route('admin.projects.update', $project->id) : route('admin.projects.store') }}">
    @csrf
    @if ($editing) @method('PUT') @endif
    <section class="adm-panel">
        <div class="adm-field"><label class="adm-label" for="title">Judul</label><input class="adm-input" id="title" name="title" value="{{ old('title', $project->title ?? '') }}" required></div>
        <div class="adm-field"><label class="adm-label" for="description">Deskripsi</label><textarea class="adm-input" id="description" name="description" rows="3" required>{{ old('description', $project->description ?? '') }}</textarea></div>
        <div class="adm-grid">
            <div class="adm-field">
                <label class="adm-label" for="cat">Kategori</label>
                <select class="adm-input" id="cat" name="project_category_id">
                    <option value="">— Tanpa kategori —</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('project_category_id', $project->project_category_id ?? null) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-field"><label class="adm-label" for="github_url">Link GitHub</label><input class="adm-input" id="github_url" type="url" name="github_url" placeholder="https://github.com/..." value="{{ old('github_url', $project->github_url ?? '') }}"></div>
            <div class="adm-field"><label class="adm-label" for="demo_url">Link demo</label><input class="adm-input" id="demo_url" type="url" name="demo_url" placeholder="https://..." value="{{ old('demo_url', $project->demo_url ?? '') }}"></div>
        </div>

        <h2 style="margin-top:8px">Skills</h2>
        @forelse ($skillCats as $c)
            <p class="adm-label" style="margin-top:10px">{{ $c->name }}</p>
            <div class="adm-checks">
                @foreach ($c->skills as $s)
                    <label><input type="checkbox" name="skills[]" value="{{ $s->id }}" @checked(in_array($s->id, old('skills', $selected)))> {{ $s->name }}</label>
                @endforeach
            </div>
        @empty
            <p class="adm-muted">Belum ada skill. Tambahkan dulu di menu Skills.</p>
        @endforelse

        <div class="adm-modal-actions" style="justify-content:flex-start">
            <button class="adm-btn-sm">{{ $editing ? 'Save changes' : 'Add project' }}</button>
            <a href="{{ route('admin.projects') }}" class="adm-btn-ghost">Batal</a>
        </div>
    </section>
</form>
@endsection
