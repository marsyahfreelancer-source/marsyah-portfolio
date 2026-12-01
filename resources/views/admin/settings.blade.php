@extends('admin.layouts.app')
@section('title', 'Settings')
@section('heading', 'Account Settings')
@section('subtitle', 'Detail login admin.')
@section('actions')<button class="adm-btn-sm" form="accountForm">Save changes</button>@endsection

@section('content')
    <section class="adm-panel">
        <h2>Login account</h2>
        <form id="accountForm" method="POST" action="{{ route('admin.settings.account') }}">
            @csrf @method('PUT')
            <div class="adm-grid">
                <div class="adm-field"><label class="adm-label" for="name">Nama</label><input class="adm-input" id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
                <div class="adm-field"><label class="adm-label" for="email">Email (untuk login dan reset password)</label><input class="adm-input" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
            </div>
        </form>
    </section>

    <section class="adm-panel mt">
        <h2>Change password</h2>
        <form method="POST" action="{{ route('admin.settings.password') }}" style="max-width:420px">
            @csrf @method('PUT')
            <x-admin.password-input name="current_password" label="Current password" autocomplete="current-password" />
            <x-admin.password-input name="password" label="New password (min. 8 karakter)" autocomplete="new-password" />
            <x-admin.password-input name="password_confirmation" label="Confirm password" autocomplete="new-password" />
            <button class="adm-btn-sm">Change password</button>
        </form>
    </section>
@endsection
