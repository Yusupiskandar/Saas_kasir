<x-app-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <!-- Title & Page Header -->
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pengaturan Toko</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Konfigurasi informasi identitas toko Anda dan persentase pajak (PPN).</p>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-success-50 dark:bg-success-500/10 border border-success-100 dark:border-success-500/20 text-success-800 dark:text-success-400 text-sm">
                <svg class="w-5 h-5 text-success-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Settings Card Form -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            <h3 class="mb-5 text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-850 pb-3">Profil & Pajak Toko</h3>

            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <!-- Shop Name -->
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nama Toko<span class="text-error-500">*</span></label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            required
                            value="{{ old('name', $shop->name) }}"
                            placeholder="Nama toko Anda"
                            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-850 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <!-- Shop Phone -->
                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nomor Telepon</label>
                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            value="{{ old('phone', $shop->phone) }}"
                            placeholder="Nomor telepon aktif"
                            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-850 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        />
                        <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                    </div>

                    <!-- Shop Address -->
                    <div>
                        <label for="address" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Alamat Lengkap</label>
                        <textarea
                            name="address"
                            id="address"
                            rows="3"
                            placeholder="Alamat toko"
                            class="dark:bg-dark-900 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-850 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        >{{ old('address', $shop->address) }}</textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-1" />
                    </div>

                    <!-- PPN Settings -->
                    <div>
                        <label for="ppn" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Tarif Pajak (PPN)<span class="text-error-500">*</span></label>
                        <div class="relative w-48">
                            <input
                                type="number"
                                name="ppn"
                                id="ppn"
                                required
                                min="0"
                                max="100"
                                value="{{ old('ppn', $shop->ppn) }}"
                                placeholder="11"
                                class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent pl-4 pr-12 py-2.5 text-sm text-gray-850 shadow-theme-xs focus:border-brand-500 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            />
                            <span class="absolute top-1/2 right-4 -translate-y-1/2 text-gray-500 dark:text-gray-450 font-bold text-sm">%</span>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-400 dark:text-gray-550">Nilai persentase PPN yang akan diterapkan secara otomatis ke semua produk pada POS.</p>
                        <x-input-error :messages="$errors->get('ppn')" class="mt-1" />
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3 flex justify-end">
                        <button
                            type="submit"
                            class="flex items-center justify-center px-6 h-11 rounded-lg bg-brand-500 text-white hover:bg-brand-600 transition font-bold text-sm shadow-theme-xs"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
