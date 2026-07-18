<x-app-layout>
    <div class="space-y-6">
        <!-- Title & Page Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Kelola Pengguna (Users)</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Monitoring seluruh akun kasir, admin toko, dan superadmin yang terdaftar.</p>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            <form action="{{ route('superadmin.users') }}" method="GET" class="flex gap-3 items-end">
                <div class="flex-grow max-w-md">
                    <label for="search" class="mb-1.5 block text-xs font-semibold uppercase text-gray-400">Cari Pengguna</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="Nama / Email pengguna..."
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
                        href="{{ route('superadmin.users') }}"
                        class="flex items-center justify-center h-10 px-4 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-900 text-gray-500 dark:text-gray-400 transition text-sm"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Users List Table Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            @if($users->isEmpty())
                <div class="flex flex-col items-center justify-center text-center p-12 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                    <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.089 20M3.75 20.172a8.954 8.954 0 005.105-1.482 8.908 8.908 0 003.77-3.078 9.043 9.043 0 00-6.22-4.91M7.5 10.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM10.5 7.875a3.375 3.375 0 100-6.75 3.375 3.375 0 000 6.75zM22.5 10.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/>
                    </svg>
                    <p class="text-sm text-gray-500">Belum ada pengguna terdaftar atau kecocokan pencarian.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-400 dark:text-gray-400 font-medium">
                                <th class="py-3 px-4">Nama Pengguna</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4">Afiliasi Toko</th>
                                <th class="py-3 px-4">Peran (Role)</th>
                                <th class="py-3 px-4">Tgl Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="border-b border-gray-100 dark:border-gray-900 text-gray-700 dark:text-gray-300 hover:bg-gray-50/50 dark:hover:bg-white/[0.01]">
                                    <td class="py-4 px-4 font-bold text-gray-900 dark:text-white">
                                        <div class="flex items-center gap-3">
                                            <div class="h-9 w-9 flex items-center justify-center rounded-full bg-brand-500 text-white font-bold uppercase text-xs">
                                                {{ substr($user->name, 0, 2) }}
                                            </div>
                                            <span>{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-gray-500">
                                        {{ $user->email }}
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($user->shop_id === null)
                                            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">SYSTEM PLATFORM</span>
                                        @else
                                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $user->shop->name ?? 'Toko Terhapus' }}</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($user->role === 'superadmin')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-100 text-purple-800 dark:bg-purple-500/10 dark:text-purple-400 border border-purple-200 dark:border-purple-500/20">Superadmin</span>
                                        @elseif($user->role === 'admin')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-500/10 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20">Admin Toko</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-100 text-orange-800 dark:bg-orange-500/10 dark:text-orange-400 border border-orange-200 dark:border-orange-500/20">Kasir</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-gray-500">
                                        {{ $user->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
