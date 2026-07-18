<x-guest-layout>
    <div class="mb-5 sm:mb-8">
        <h1 class="mb-2 font-semibold text-gray-800 text-title-sm dark:text-white/90 sm:text-title-md">
            Masuk ke Toko Anda
        </h1>
        <p class="text-sm text-gray-500 dark:text-gray-400">
            Masukkan email dan password untuk mengelola kasir Anda.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="space-y-4">
            <!-- Email Address -->
            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Email<span class="text-error-500">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autofocus
                    class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Password<span class="text-error-500">*</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-brand-500 hover:text-brand-600 dark:text-brand-400 font-medium">
                            Lupa Password?
                        </a>
                    @endif
                </div>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <div x-data="{ checkboxToggle: false }">
                    <label
                        for="remember_me"
                        class="flex items-center text-sm font-normal text-gray-600 cursor-pointer select-none dark:text-gray-400"
                    >
                        <div class="relative">
                            <input
                                type="checkbox"
                                id="remember_me"
                                name="remember"
                                class="sr-only"
                                @change="checkboxToggle = !checkboxToggle"
                            />
                            <div
                                :class="checkboxToggle ? 'border-brand-500 bg-brand-500' : 'bg-transparent border-gray-300 dark:border-gray-700'"
                                class="mr-2.5 flex h-4.5 w-4.5 items-center justify-center rounded-md border-[1.25px] transition"
                            >
                                <span :class="checkboxToggle ? '' : 'opacity-0'">
                                    <svg width="10" height="10" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M11.6666 3.5L5.24992 9.91667L2.33325 7" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <p class="font-normal text-gray-500 dark:text-gray-400">Ingat Saya</p>
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button
                    type="submit"
                    class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600"
                >
                    Masuk
                </button>
            </div>
        </div>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm font-normal text-gray-500 dark:text-gray-400">
            Belum memiliki akun toko?
            <a href="{{ route('register') }}" class="text-brand-500 hover:text-brand-600 dark:text-brand-400 font-medium">
                Daftar Toko Baru
            </a>
        </p>
        <div class="mt-4 p-3 rounded-lg bg-gray-50 border border-gray-200 dark:bg-gray-800/50 dark:border-gray-700">
            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                Hubungi Superadmin Yusup di no WA 
                <a href="https://wa.me/6282219074569" target="_blank" class="text-brand-500 hover:text-brand-600 dark:text-brand-400 font-semibold underline">
                    082219074569
                </a> 
                untuk proses Persetujuan Kasir.
            </p>
        </div>
    </div>
</x-guest-layout>
