@extends('layouts.guest')

@section('title', 'Daftar | FutsalHub')

@section('content')
    <h1>Buat akun baru</h1>
    <p class="guest-intro">Daftar gratis dan langsung booking.</p>

    <form method="POST" action="{{ route('register.store') }}" class="auth-form">
        @csrf
        <x-input name="name" label="Nama lengkap" autocomplete="name"/>
        <x-input name="email" label="Email" type="email" autocomplete="email"/>
        <x-input name="phone" label="No. HP" type="tel" placeholder="08xxxxxxxxxx" autocomplete="tel"/>
        <x-input name="password" label="Password" type="password" autocomplete="new-password"/>
        <x-input name="password_confirmation" label="Konfirmasi password" type="password" autocomplete="new-password"/>
        <button class="btn w100" type="submit">Daftar</button>
    </form>

    <div class="sep-t">Sudah punya akun?</div>
    <a href="{{ route('login') }}" class="btn o w100">Masuk</a>
@endsection
