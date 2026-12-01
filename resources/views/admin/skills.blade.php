@extends('admin.layouts.app')
@section('title', 'Skills')
@section('heading', 'Skills')
@section('subtitle', 'Skill dikelompokkan per kategori di website portofoliomu.')
@section('actions')<button type="button" class="adm-btn-sm" onclick='nameModal("Kategori skill baru", @json(route("admin.skill-categories.store")))'>+ Add category</button>@endsection

@section('content')
<div class="adm-cards">
    @forelse ($cats as $c)
        <section class="adm-panel">
            <div class="adm-cardhead">
                <div><h2>{{ $c->name }}</h2><small>{{ $c->skills->count() }} skill</small></div>
                <div class="adm-acts">
                    <button type="button" class="adm-ic adm-ic--edit" aria-label="Ubah kategori {{ $c->name }}" onclick='nameModal("Ubah kategori", @json(route("admin.skill-categories.update", $c->id)), "PUT", @json($c->name, 15))'><x-admin.icon name="edit" :size="14" /></button>
                    <button type="button" class="adm-ic adm-ic--del" aria-label="Hapus kategori {{ $c->name }}" onclick='confirmDelete(@json(route("admin.skill-categories.destroy", $c->id)), @json("Hapus kategori " . $c->name . " beserta semua skill-nya?", 15))'><x-admin.icon name="trash" :size="14" /></button>
                </div>
            </div>
            @foreach ($c->skills as $s)
                <div class="adm-item">
                    <span>{{ $s->name }}</span>
                    <span class="adm-acts">
                        <button type="button" class="adm-ic adm-ic--edit" aria-label="Ubah {{ $s->name }}" onclick='nameModal("Ubah skill", @json(route("admin.skills.update", $s->id)), "PUT", @json($s->name, 15))'><x-admin.icon name="edit" :size="12" /></button>
                        <button type="button" class="adm-ic adm-ic--del" aria-label="Hapus {{ $s->name }}" onclick='confirmDelete(@json(route("admin.skills.destroy", $s->id)), @json("Hapus skill " . $s->name . "?", 15))'><x-admin.icon name="trash" :size="12" /></button>
                    </span>
                </div>
            @endforeach
            <button type="button" class="adm-btn-ghost" style="width:100%" onclick='nameModal("Skill baru di {{ addslashes($c->name) }}", @json(route("admin.skills.store")), "POST", "", {skill_category_id: {{ $c->id }}})'>Add skills</button>
        </section>
    @empty
        <p class="adm-muted">Belum ada kategori skill. Klik “+ Add category”.</p>
    @endforelse
</div>
@endsection
