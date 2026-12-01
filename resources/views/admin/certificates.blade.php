@extends('admin.layouts.app')
@section('title', 'Certificates')
@section('heading', 'Certificates')
@section('subtitle', 'Sertifikat dikelompokkan per kategori di website portofoliomu.')
@section('actions')<button type="button" class="adm-btn-sm" onclick='nameModal("Kategori sertifikat baru", @json(route("admin.certificate-categories.store")))'>+ Add category</button>@endsection

@php
    $groups = $cats->map(fn ($c) => (object) ['id' => $c->id, 'name' => $c->name, 'items' => $c->items]);
    if ($uncat->isNotEmpty()) { $groups->push((object) ['id' => null, 'name' => 'Tanpa kategori', 'items' => $uncat]); }
@endphp

@section('content')
<div class="adm-split">
    <div>
        @forelse ($groups as $g)
            <section class="adm-panel" style="margin-bottom:20px">
                <div class="adm-cardhead">
                    <h2>{{ $g->name }}</h2>
                    @if ($g->id)
                        <div class="adm-acts">
                            <button type="button" class="adm-ic adm-ic--edit" aria-label="Ubah kategori {{ $g->name }}" onclick='nameModal("Ubah kategori", @json(route("admin.certificate-categories.update", $g->id)), "PUT", @json($g->name, 15))'><x-admin.icon name="edit" :size="14" /></button>
                            <button type="button" class="adm-ic adm-ic--del" aria-label="Hapus kategori {{ $g->name }}" onclick='confirmDelete(@json(route("admin.certificate-categories.destroy", $g->id)), @json("Hapus kategori " . $g->name . "? Sertifikatnya tetap ada tanpa kategori.", 15))'><x-admin.icon name="trash" :size="14" /></button>
                        </div>
                    @endif
                </div>
                @forelse ($g->items as $x)
                    <div class="adm-item adm-item--cert">
                        <span>{{ $x->title }}<small>{{ $x->issuer }}, {{ $x->year }}</small></span>
                        <span class="adm-acts">
                            <a class="adm-ic adm-ic--edit" href="{{ route('admin.certificates.edit', $x->id) }}" aria-label="Edit {{ $x->title }}"><x-admin.icon name="edit" :size="14" /></a>
                            <button type="button" class="adm-ic adm-ic--del" aria-label="Hapus {{ $x->title }}" onclick='confirmDelete(@json(route("admin.certificates.destroy", $x->id)), @json("Hapus sertifikat " . $x->title . "?", 15))'><x-admin.icon name="trash" :size="14" /></button>
                        </span>
                    </div>
                @empty
                    <p class="adm-muted">Belum ada sertifikat di kategori ini.</p>
                @endforelse
            </section>
        @empty
            <p class="adm-muted">Belum ada kategori. Klik “+ Add category” dulu.</p>
        @endforelse
    </div>

    <section class="adm-panel">
        <h2>{{ $edit ? 'Edit certificate' : 'Add certificate' }}</h2>
        <form method="POST" enctype="multipart/form-data" action="{{ $edit ? route('admin.certificates.update', $edit->id) : route('admin.certificates.store') }}">
            @csrf
            @if ($edit) @method('PUT') @endif
            <div class="adm-field"><label class="adm-label" for="title">Title</label><input class="adm-input" id="title" name="title" value="{{ old('title', $edit->title ?? '') }}" required></div>
            <div class="adm-field">
                <label class="adm-label" for="cat">Category</label>
                <select class="adm-input" id="cat" name="certificate_category_id">
                    <option value="">— Tanpa kategori —</option>
                    @foreach ($cats as $c)
                        <option value="{{ $c->id }}" @selected(old('certificate_category_id', $edit->certificate_category_id ?? null) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="adm-grid">
                <div class="adm-field"><label class="adm-label" for="issuer">Issuer</label><input class="adm-input" id="issuer" name="issuer" value="{{ old('issuer', $edit->issuer ?? '') }}" required></div>
                <div class="adm-field"><label class="adm-label" for="year">Year</label><input class="adm-input" id="year" type="number" name="year" value="{{ old('year', $edit->year ?? date('Y')) }}" required></div>
            </div>
            <div class="adm-field"><label class="adm-label" for="credential_url">Credential URL (opsional)</label><input class="adm-input" id="credential_url" type="url" name="credential_url" value="{{ old('credential_url', $edit->credential_url ?? '') }}"></div>
            <div class="adm-field">
                <label class="adm-label" for="image">Gambar sertifikat (opsional){{ $edit && $edit->image_path ? ' — kosongkan untuk tetap pakai yang lama' : '' }}</label>
                <input type="file" id="image" name="image" accept="image/*">
            </div>
            <div class="adm-acts">
                <button class="adm-btn-sm">{{ $edit ? 'Save changes' : 'Add certificate' }}</button>
                @if ($edit)<a href="{{ route('admin.certificates') }}" class="adm-btn-ghost">Batal</a>@endif
            </div>
        </form>
    </section>
</div>
@endsection
