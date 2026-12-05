@extends('layouts.app')

@section('title', 'Login Admin - Katalog Kantin')

@section('content')
<main class="flex-1 flex flex-col items-center justify-center px-gutter py-12 bg-surface min-h-screen">
    <div class="w-full max-w-[400px] bg-surface-container-lowest rounded-2xl p-space-xl shadow-sm">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-3 shadow-sm">
                <span class="material-symbols-outlined text-[26px]">admin_panel_settings</span>
            </div>
            <h1 class="font-headline-md text-headline-md text-on-surface">Admin Panel Kantin</h1>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                Masuk untuk mengelola daftar stan dan katalog menu
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-error-container text-on-error-container text-xs font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">error</span>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block font-label-lg text-label-lg text-on-surface mb-1.5" for="email">Email Admin</label>
                <input type="email" id="email" name="email" value="{{ old('email', 'admin@kantin.test') }}" required autofocus
                       class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all"
                       placeholder="admin@kantin.test">
            </div>

            <div>
                <label class="block font-label-lg text-label-lg text-on-surface mb-1.5" for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/30 transition-all"
                       placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-xs text-on-surface-variant">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-primary focus:ring-primary">
                    <span>Ingat sesi login</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 mt-1 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-primary-container transition-colors">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-surface-container text-center">
            <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:underline">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Halaman Katalog Pengunjung</span>
            </a>
        </div>
    </div>
</main>
@endsection