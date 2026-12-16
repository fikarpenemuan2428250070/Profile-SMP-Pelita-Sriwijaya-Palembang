<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-xl font-extrabold text-[#0B1E3B]">Masuk ke Portal Staf</h2>
        <p class="text-xs text-slate-500 mt-1">Gunakan akun email resmi admin atau guru kontributor untuk mengelola konten website sekolah.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
        @csrf

        <!-- Alamat Email -->
        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                Email Staf / Admin
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="nama@smppelitasriwijaya.sch.id"
                   class="w-full rounded-xl border-slate-300 text-sm py-2.5 px-3.5 focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
            @error('email')
                <p class="text-xs text-red-600 font-medium mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Kata Sandi -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#0B1E3B] hover:underline">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <input id="password"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       class="w-full rounded-xl border-slate-300 text-sm py-2.5 pl-3.5 pr-16 focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
                <button type="button"
                        @click="showPassword = !showPassword"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500 hover:text-[#0B1E3B]">
                    <span x-text="showPassword ? 'Sembunyi' : 'Lihat'"></span>
                </button>
            </div>
            @error('password')
                <p class="text-xs text-red-600 font-medium mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <!-- Ingat Saya -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="rounded border-slate-300 text-[#0B1E3B] shadow-sm focus:ring-[#0B1E3B]">
                <span class="text-xs font-medium text-slate-600">Ingat sesi masuk saya</span>
            </label>
        </div>

        <!-- Tombol Masuk -->
        <div class="pt-1">
            <button type="submit"
                    style="background-color: #0B1E3B; color: #ffffff;"
                    class="w-full py-3 px-4 rounded-xl font-bold text-sm hover:opacity-95 transition shadow-md cursor-pointer">
                Masuk ke Portal Staf →
            </button>
        </div>
    </form>
</x-guest-layout>