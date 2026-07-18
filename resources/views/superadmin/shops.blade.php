<x-app-layout>
    <div class="space-y-6">
        <!-- Title & Page Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Kelola Toko (Tenant)</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Monitoring dan kelola semua pendaftaran toko di platform SaaS Kasir.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-success-50 dark:bg-success-500/10 border border-success-100 dark:border-success-500/20 text-success-800 dark:text-success-400 text-sm">
                <svg class="w-5 h-5 text-success-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Filter Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            <form action="{{ route('superadmin.shops') }}" method="GET" class="flex gap-3 items-end">
                <div class="flex-grow max-w-md">
                    <label for="search" class="mb-1.5 block text-xs font-semibold uppercase text-gray-400">Cari Nama Toko</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="Masukkan nama toko..."
                        class="dark:bg-dark-900 h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-1.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    />
                </div>
                <button
                    type="submit"
                    class="flex items-center justify-center h-10 px-5 rounded-lg bg-brand-500 text-white font-medium text-sm hover:bg-brand-600 transition shadow-theme-xs"
                >
                    Cari
                </button>
                @if(request('search'))
                    <a
                        href="{{ route('superadmin.shops') }}"
                        class="flex items-center justify-center h-10 px-4 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-900 text-gray-500 dark:text-gray-400 transition text-sm"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Shops List Table Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            @if($shops->isEmpty())
                <div class="flex flex-col items-center justify-center text-center p-12 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                    <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.015a2.993 2.993 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72M6.75 18h3.5a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75v3.75c0 .414.336.75.75.75z"/>
                    </svg>
                    <p class="text-sm text-gray-500">Belum ada toko yang terdaftar atau kecocokan pencarian.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-400 dark:text-gray-400 font-medium">
                                <th class="py-3 px-4">Nama Toko</th>
                                <th class="py-3 px-4">Alamat</th>
                                <th class="py-3 px-4">No. Telepon</th>
                                <th class="py-3 px-4 text-center">Jumlah Kasir</th>
                                <th class="py-3 px-4 text-center">Jumlah Transaksi</th>
                                <th class="py-3 px-4">Tgl Registrasi</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($shops as $shop)
                                <tr class="border-b border-gray-100 dark:border-gray-900 text-gray-700 dark:text-gray-300 hover:bg-gray-50/50 dark:hover:bg-white/[0.01]">
                                    <td class="py-4 px-4 font-bold text-gray-900 dark:text-white">
                                        <div class="flex items-center gap-3">
                                            <div class="h-9 w-9 flex items-center justify-center rounded-lg bg-brand-500/10 text-brand-500 font-bold uppercase text-xs">
                                                {{ substr($shop->name, 0, 2) }}
                                            </div>
                                            <span>{{ $shop->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-gray-500 max-w-xs truncate">
                                        {{ $shop->address ?? '-' }}
                                    </td>
                                    <td class="py-4 px-4 text-gray-500">
                                        {{ $shop->phone ?? '-' }}
                                    </td>
                                    <td class="py-4 px-4 text-center font-bold text-gray-900 dark:text-white">
                                        {{ $shop->users_count }}
                                    </td>
                                    <td class="py-4 px-4 text-center font-bold text-gray-900 dark:text-white">
                                        {{ $shop->transactions_count }}
                                    </td>
                                    <td class="py-4 px-4 text-gray-500">
                                        {{ $shop->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if($shop->status === 'approved')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400 border border-success-200 dark:border-success-500/20">Disetujui</span>
                                        @elseif($shop->status === 'rejected')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-error-50 text-error-700 dark:bg-error-500/10 dark:text-error-400 border border-error-200 dark:border-error-500/20">Ditolak</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20 animate-pulse">Menunggu</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <!-- Approve Button -->
                                            @if($shop->status !== 'approved')
                                                <form action="{{ route('superadmin.shops.approve', $shop->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="p-1.5 text-gray-400 hover:text-success-500 hover:bg-success-50 dark:hover:bg-success-500/10 rounded-lg transition"
                                                        title="Setujui Toko"
                                                    >
                                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Reject Button -->
                                            @if($shop->status !== 'rejected')
                                                <form action="{{ route('superadmin.shops.reject', $shop->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menolak pendaftaran toko \'{{ $shop->name }}\'?');">
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="p-1.5 text-gray-400 hover:text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-500/10 rounded-lg transition"
                                                        title="Tolak Toko"
                                                    >
                                                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                            <!-- Delete Button -->
                                            <form action="{{ route('superadmin.shops.destroy', $shop->id) }}" method="POST" class="inline" onsubmit="return confirm('WARNING: Menghapus toko \'{{ $shop->name }}\' akan menghapus seluruh data user, produk, kategori, dan transaksi di dalamnya. Tindakan ini tidak bisa dibatalkan! Apakah Anda yakin?');">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="p-1.5 text-gray-400 hover:text-error-500 hover:bg-error-50 dark:hover:bg-error-500/10 rounded-lg transition"
                                                    title="Hapus Toko"
                                                >
                                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $shops->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
