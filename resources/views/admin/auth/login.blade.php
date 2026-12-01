@extends('admin.layouts.auth')
@section('title', 'Login')

@section('content')
    <h1>Welcome back!</h1>
    <p class="adm-sub">&lt;Login&gt;</p>

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <x-admin.input name="email" label="Email" type="email" autocomplete="username" />
        <x-admin.password-input name="password" label="Password" />

        <div class="adm-row">
            <label style="font-size:13px"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <a href="{{ route('admin.password.request') }}" class="adm-link">Lupa password?</a>
        </div>

        <button type="submit" class="adm-btn">Login</button>
    </form>
@endsection
