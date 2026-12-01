@extends('admin.layouts.auth')
@section('title', 'Lupa password')
@section('side_text', 'Lupa password? Tenang, link reset dikirim ke emailmu.')

@section('content')
    <h1>Lupa password?</h1>
    <p class="adm-sub">&lt;Reset&gt;</p>

    <form method="POST" action="{{ route('admin.password.email') }}">
        @csrf
        <x-admin.input name="email" label="Email admin" type="email" autocomplete="username" />
        <button type="submit" class="adm-btn">Kirim link reset</button>
    </form>

    <p style="text-align:center;margin-top:24px"><a href="{{ route('admin.login') }}" class="adm-link">Kembali ke login</a></p>
@endsection
