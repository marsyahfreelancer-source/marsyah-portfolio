@extends('admin.layouts.auth')
@section('title', 'Reset password')
@section('side_text', 'Buat password baru yang kuat, lalu login lagi.')

@section('content')
    <h1>Password baru</h1>
    <p class="adm-sub">&lt;Reset&gt;</p>

    <form method="POST" action="{{ route('admin.password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-admin.input name="email" label="Email" type="email" :value="$email" autocomplete="username" />
        <x-admin.password-input name="password" label="Password baru (min. 8 karakter)" autocomplete="new-password" />
        <x-admin.password-input name="password_confirmation" label="Ulangi password baru" autocomplete="new-password" />
        <button type="submit" class="adm-btn">Simpan password</button>
    </form>
@endsection
