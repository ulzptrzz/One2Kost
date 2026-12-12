<x-layouts::auth :title="__('Forgot password')">
    <div class="flex flex-col gap-6">
        <div class="space-y-1.5">
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-[#2D231C]">Lupa Password</h1>
            <p class="text-xs sm:text-sm text-[#7A6A5C]">Masukkan email Anda untuk menerima tautan reset password</p>
        </div>

        <x-auth-session-status class="text-xs font-medium text-[#5C402C]" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-[#2D231C] mb-1.5">Email</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       placeholder="nama@email.com"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-[#2D231C]/10 bg-[#FAF6EE] text-sm text-[#2D231C] placeholder-[#7A6A5C] focus:ring-2 focus:ring-[#A67B5B]/30 focus:border-[#A67B5B] outline-none transition-colors">
                @error('email')
                    <p class="mt-1 text-xs text-[#9E4735]">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-1">
                <button type="submit" data-test="email-password-reset-link-button"
                        class="w-full py-2.5 px-5 rounded-lg bg-[#A67B5B] hover:bg-[#8F6547] text-[#FAF6EE] text-sm font-semibold transition-colors cursor-pointer">
                    Kirim Tautan Reset Password
                </button>
            </div>
        </form>

        <div class="text-xs sm:text-sm text-center text-[#7A6A5C]">
            <span>Kembali ke halaman</span>
            <a href="{{ route('login') }}" wire:navigate class="text-[#2D231C] hover:text-[#8F6547] font-semibold ml-1 underline-offset-2 hover:underline">
                Masuk
            </a>
        </div>
    </div>
</x-layouts::auth>