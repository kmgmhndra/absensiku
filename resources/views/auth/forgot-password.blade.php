<x-guest-layout>
    <div class="mb-8">
        <a href="{{ route('login') }}" class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-gray-900 transition-colors mb-6">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Login
        </a>
        <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Lupa Password? 🔒</h2>
        <p class="text-gray-500">Tidak masalah. Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="auth-label">Email Terdaftar</label>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="contoh@rsud.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
        </div>

        <div class="pt-2">
            <button type="submit" class="auth-btn">
                Kirim Tautan Reset
            </button>
        </div>
    </form>
</x-guest-layout>
