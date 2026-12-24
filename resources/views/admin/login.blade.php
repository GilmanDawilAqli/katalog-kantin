@extends('layouts.app')

@section('title', 'Login Admin — SIMENKA')

@section('content')
<main class="flex-1 flex flex-col items-center justify-center px-gutter py-12 bg-paper min-h-dvh">
    <div class="w-full max-w-sm bg-paper-card border border-paper-line rounded-card p-6 sm:p-7">
        <div class="mb-6 text-center">
            <div class="inline-flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-chili shrink-0" aria-hidden="true"></span>
                <h1 class="font-display text-[24px] font-bold tracking-tight text-ink leading-none">SIMENKA</h1>
            </div>
            <p class="text-[12.5px] font-medium text-ink-subtle mt-2">
                Panel Admin · Kantin Lantai 1
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 px-3.5 py-2.5 rounded-control bg-chili-soft border border-chili/25 text-chili-ink text-[12.5px] font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] shrink-0">error</span>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            <div>
                <label class="block text-[13px] font-medium text-ink mb-1.5" for="email">Email Admin</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', 'admin@kantin.test') }}"
                       required
                       autofocus
                       placeholder="admin@kantin.test"
                       class="w-full px-3.5 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] text-ink placeholder:text-ink-subtle outline-none transition-colors">
            </div>

            <div>
                <label class="block text-[13px] font-medium text-ink mb-1.5" for="password">Kata Sandi</label>
                <div class="relative">
                    <input type="password"
                           id="password"
                           name="password"
                           required
                           placeholder="Masukkan kata sandi"
                           class="w-full pl-3.5 pr-11 py-2.5 rounded-control bg-paper-card border border-paper-line focus:border-ink text-[14px] text-ink placeholder:text-ink-subtle outline-none transition-colors">
                    <button type="button"
                            onclick="togglePassword(this)"
                            aria-label="Tampilkan kata sandi"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-ink-subtle hover:text-ink transition-colors">
                        <span class="material-symbols-outlined text-[19px]">visibility</span>
                    </button>
                </div>
            </div>

            <div class="flex items-center text-[12.5px] text-ink-muted">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-paper-line accent-ink">
                    <span>Ingat sesi login</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-2.5 mt-1 rounded-control bg-chili hover:bg-chili-dark text-paper-card text-[14px] font-semibold transition-colors">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-dashed border-paper-line text-center">
            <a href="{{ route('katalog.index') }}"
               class="inline-flex items-center gap-1 text-[12.5px] font-medium text-ink-muted hover:text-chili transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Katalog Pengunjung</span>
            </a>
        </div>
    </div>
</main>

<script>
    function togglePassword(btn) {
        const input = document.getElementById('password');
        const icon = btn.querySelector('.material-symbols-outlined');
        if (!input || !icon) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.textContent = isHidden ? 'visibility_off' : 'visibility';
        btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    }
</script>
@endsection