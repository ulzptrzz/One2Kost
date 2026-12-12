<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-6">
        <div class="space-y-1.5">
            <h1 class="text-2xl font-semibold tracking-tight text-[#2D231C]">Masuk ke Akun</h1>
            <p class="text-xs sm:text-sm text-[#7A6A5C]">Masukkan email dan password Anda untuk melanjutkan</p>
        </div>

        <x-auth-session-status class="text-xs font-medium text-[#5C402C]" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-medium text-[#2D231C] mb-1.5">Email</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="email"
                       placeholder="nama@gmail.com"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-sm text-[#2D231C] placeholder-[#7A6A5C] focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B] outline-none transition-colors">
                @error('email')
                    <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div x-data="{ show: false }">
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-medium text-[#2D231C]">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" wire:navigate class="text-xs font-medium text-[#8F6547] hover:text-[#2D231C] transition-colors">
                            Lupa password?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <input id="password"
                           name="password"
                           :type="show ? 'text' : 'password'"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan password"
                           class="w-full pl-3.5 pr-10 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-sm text-[#2D231C] placeholder-[#7A6A5C] focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B] outline-none transition-colors">
                    <button type="button"
                            @click="show = !show"
                            aria-label="Lihat password"
                            class="absolute inset-y-0 right-3 flex items-center text-[#7A6A5C] hover:text-[#2D231C] cursor-pointer">
                        <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <label class="inline-flex items-center gap-2 cursor-pointer select-none pt-0.5">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-[#2D231C]/20 text-[#A67B5B] accent-[#A67B5B] focus:ring-[#A67B5B]/30">
                <span class="text-xs font-medium text-[#5C402C]">Ingat saya</span>
            </label>

            <div class="pt-1">
                <button type="submit" data-test="login-button"
                        class="w-full py-2.5 px-5 rounded-lg bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-sm font-semibold transition-colors cursor-pointer">
                    Masuk
                </button>
            </div>
        </form>

        <div class="text-xs sm:text-sm text-center text-[#7A6A5C]">
            <span>Belum punya akun?</span>
            <a href="{{ route('register') }}" wire:navigate class="text-[#2D231C] hover:text-[#8F6547] font-semibold ml-1 underline-offset-2 hover:underline">
                Daftar sekarang
            </a>
        </div>
    </div>
</x-layouts::auth>