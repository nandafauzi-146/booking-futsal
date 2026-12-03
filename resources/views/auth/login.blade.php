@extends('layouts.guest')

@section('title', 'Masuk | FutsalHub')

@section('content')
    <h1>Masuk ke FutsalHub</h1>
    <p class="guest-intro">Masuk untuk mulai memesan lapangan.</p>

    <form method="POST" action="{{ route('login.store') }}" class="auth-form">
        @csrf
        <x-input name="email" label="Email" type="email" placeholder="nama@email.com" autocomplete="email"/>
        <x-input name="password" label="Password" type="password" placeholder="Masukkan password" autocomplete="current-password"/>
        <label class="remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya</label>
        <button class="btn w100" type="submit">Masuk</button>
    </form>

    <div class="sep-t">atau</div>
    <a href="{{ route('register') }}" class="btn o w100">Daftar Akun Baru</a>
    <div class="demo">
        <b>Akun demo</b><br>
        Admin: admin@futsal.test / admin123<br>
        User: budi@mail.com / budi123
    </div>
@endsection
