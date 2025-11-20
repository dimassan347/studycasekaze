@extends('layouts.app')

@section('content')
<style>
    .auth-wrapper {
        min-height: 70vh;
        display: grid;
        place-items: center;
        padding: 2rem 0 3rem;
    }
    .auth-card {
        background: #fff;
        border-radius: 32px;
        padding: 2.5rem;
        width: min(520px, 100%);
        box-shadow: 0 25px 55px rgba(15, 23, 42, 0.12);
    }
    .auth-card h1 {
        margin: 0;
        font-size: 2rem;
    }
    .auth-card p {
        margin-top: 0.25rem;
        color: #64748b;
    }
    .auth-card label {
        font-weight: 600;
        color: #0f172a;
    }
    .auth-card input {
        width: 100%;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 0.85rem 1rem;
        margin-top: 0.35rem;
        font-size: 1rem;
        background: #f8fafc;
    }
    .auth-card button {
        width: 100%;
        border-radius: 14px;
        border: none;
        padding: 0.95rem 1rem;
        font-weight: 600;
        background: linear-gradient(120deg, #2563eb, #4338ca);
        color: #fff;
        cursor: pointer;
        margin-top: 0.5rem;
    }
    .auth-foot {
        margin-top: 1.25rem;
        text-align: center;
        color: #475569;
    }
    .auth-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
    }
</style>
<div class="auth-wrapper">
    <div class="auth-card">
        <h1>Daftar</h1>
        <p>Buat akun baru dan nikmati kemudahan mengatur ruang rapat perusahaan Anda.</p>
        <form action="{{ route('register') }}" method="POST" style="margin-top:1.5rem;display:flex;flex-direction:column;gap:1rem;">
            @csrf
            <div>
                <label for="name">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Dimas Pratama">
            </div>
            <div>
                <label for="email">Email Kantor</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="nama@perusahaan.com">
            </div>
            <div class="auth-grid">
                <div>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Minimal 8 karakter">
                </div>
                <div>
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ulangi password">
                </div>
            </div>
            <button type="submit">Buat Akun</button>
        </form>
        <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
</div>
@endsection
