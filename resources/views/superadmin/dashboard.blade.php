<x-app-layout>
    <div class="space-y-6">
        <!-- Title & Welcoming -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard Superadmin</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Monitoring performa dan aktivitas platform SaaS Kasir secara global.</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
                <!-- Dropdown Filter Toko -->
                <form action="{{ route('superadmin.dashboard') }}" method="GET" class="flex items-center gap-2">
                    <label for="shop_filter" class="font-medium text-gray-700 dark:text-gray-300 whitespace-nowrap">Filter Toko:</label>
                    <select 
                        name="shop_id" 
                        id="shop_filter"
                        onchange="this.form.submit()"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 shadow-theme-xs outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:focus:border-brand-500"
                    >
                        <option value="">Semua Toko</option>
                        @foreach($shops as $shop)
                            <option value="{{ $shop->id }}" {{ $selectedShopId == $shop->id ? 'selected' : '' }}>
                                {{ $shop->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <div class="flex items-center gap-2">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Hari ini:</span>
                    <span class="px-3 py-1 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-theme-xs font-semibold">
                        {{ now()->isoFormat('D MMMM YYYY') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- 4 Stats Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Card 1: Total Shops -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 hover:shadow-theme-md transition-all duration-300 transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Toko (Tenant)</span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-50 dark:bg-brand-500/10 text-brand-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.015a2.993 2.993 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72M6.75 18h3.5a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75v3.75c0 .414.336.75.75.75z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-gray-900 dark:text-white">{{ $totalShops }}</span>
                    <span class="text-xs text-gray-500">toko aktif</span>
                </div>
            </div>

            <!-- Card 2: Total Users -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 hover:shadow-theme-md transition-all duration-300 transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Pengguna</span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-success-50 dark:bg-success-500/10 text-success-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.089 20M3.75 20.172a8.954 8.954 0 005.105-1.482 8.908 8.908 0 003.77-3.078 9.043 9.043 0 00-6.22-4.91M7.5 10.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM10.5 7.875a3.375 3.375 0 100-6.75 3.375 3.375 0 000 6.75zM22.5 10.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-gray-900 dark:text-white">{{ $totalUsers }}</span>
                    <span class="text-xs text-gray-500">pengguna terdaftar</span>
                </div>
            </div>

            <!-- Card 3: Total Transactions -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 hover:shadow-theme-md transition-all duration-300 transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Transaksi</span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-50 dark:bg-orange-500/10 text-orange-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-gray-900 dark:text-white">{{ number_format($totalTransactions, 0, ',', '.') }}</span>
                    <span class="text-xs text-gray-500">transaksi selesai</span>
                </div>
            </div>

            <!-- Card 4: Total Revenue -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 hover:shadow-theme-md transition-all duration-300 transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Omset Platform</span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-50 dark:bg-purple-500/10 text-purple-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16V17m0-10h.01M12 17h.01"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-purple-600 dark:text-purple-400">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <!-- Left Panel: Weekly Sales Chart -->
            <div class="col-span-12 xl:col-span-8 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
                <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">
                    Omset Platform Mingguan {{ $selectedShopId && ($shopObj = $shops->firstWhere('id', $selectedShopId)) ? '(' . $shopObj->name . ')' : '(Seluruh Toko)' }}
                </h3>
                <div id="weeklySalesChart" class="min-h-[350px]"></div>
            </div>

            <!-- Right Panel: Recent Shops -->
            <div class="col-span-12 xl:col-span-4 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs flex flex-col">
                <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">Pendaftaran Toko Terakhir</h3>
                
                @if($recentShops->isEmpty())
                    <div class="flex-grow flex flex-col items-center justify-center text-center p-6 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.015a2.993 2.993 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72M6.75 18h3.5a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75v3.75c0 .414.336.75.75.75z"/>
                        </svg>
                        <p class="text-sm text-gray-500">Belum ada toko terdaftar</p>
                    </div>
                @else
                    <div class="space-y-4 flex-grow overflow-y-auto max-h-[350px] custom-scrollbar pr-1">
                        @foreach($recentShops as $shop)
                            <div class="flex items-center justify-between p-3 rounded-xl border border-gray-100 dark:border-gray-900 bg-gray-50/50 dark:bg-white/[0.01]">
                                <div>
                                    <span class="block text-sm font-bold text-gray-900 dark:text-white">{{ $shop->name }}</span>
                                    <span class="block text-[11px] text-gray-400 mt-0.5">Daftar: {{ $shop->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">Aktif</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800 text-center">
                        <a href="{{ route('superadmin.shops') }}" class="text-xs font-semibold text-brand-500 hover:text-brand-600">Lihat Semua Toko &rarr;</a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Transactions Across Platform -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">Transaksi Terakhir Platform</h3>

            @if($recentTransactions->isEmpty())
                <div class="flex flex-col items-center justify-center text-center p-12 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl bg-gray-50/50 dark:bg-transparent">
                    <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    <p class="text-sm text-gray-500">Belum ada transaksi di platform.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-400 dark:text-gray-400 font-medium">
                                <th class="py-3 px-4">Invoice</th>
                                <th class="py-3 px-4">Nama Toko</th>
                                <th class="py-3 px-4">Tanggal & Waktu</th>
                                <th class="py-3 px-4 text-right">Subtotal</th>
                                <th class="py-3 px-4 text-right">Diskon</th>
                                <th class="py-3 px-4 text-right">PPN (11%)</th>
                                <th class="py-3 px-4 text-right">Total Akhir</th>
                                <th class="py-3 px-4">Kasir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $tx)
                                <tr class="border-b border-gray-100 dark:border-gray-900 text-gray-700 dark:text-gray-300 hover:bg-gray-50/50 dark:hover:bg-white/[0.01]">
                                    <td class="py-4 px-4 font-mono font-bold text-gray-900 dark:text-white">
                                        {{ $tx->invoice_number }}
                                    </td>
                                    <td class="py-4 px-4 font-semibold text-gray-900 dark:text-white">
                                        {{ $tx->shop->name ?? 'Toko Terhapus' }}
                                    </td>
                                    <td class="py-4 px-4 text-gray-500">
                                        {{ $tx->created_at->isoFormat('D MMM YYYY, HH:mm') }}
                                    </td>
                                    <td class="py-4 px-4 text-right text-gray-500">
                                        Rp {{ number_format($tx->subtotal, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4 text-right text-amber-600 dark:text-amber-500">
                                        {{ $tx->discount > 0 ? 'Rp ' . number_format($tx->discount, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="py-4 px-4 text-right text-purple-600 dark:text-purple-500">
                                        {{ $tx->tax > 0 ? 'Rp ' . number_format($tx->tax, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="py-4 px-4 text-right font-black text-brand-600 dark:text-brand-400">
                                        Rp {{ number_format($tx->total, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4 text-gray-500">
                                        {{ $tx->user->name ?? 'Kasir' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Graph Rendering Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var isDark = document.body.classList.contains('dark') || document.documentElement.classList.contains('dark');
            
            var options = {
                chart: {
                    type: 'area',
                    height: 350,
                    toolbar: { show: false },
                    fontFamily: 'Outfit, sans-serif',
                    background: 'transparent'
                },
                theme: {
                    mode: isDark ? 'dark' : 'light'
                },
                colors: ['#465fff'],
                stroke: { curve: 'smooth', width: 3 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.25,
                        opacityTo: 0.02,
                        stops: [0, 90, 100]
                    }
                },
                series: [{
                    name: 'Total Omset {{ $selectedShopId && ($shopObj = $shops->firstWhere("id", $selectedShopId)) ? $shopObj->name : "Platform" }}',
                    data: @json($weeklySalesData)
                }],
                xaxis: {
                    categories: @json($weeklyDays),
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: {
                            colors: '#98a2b3',
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#98a2b3',
                            fontSize: '12px'
                        },
                        formatter: function (val) {
                            return "Rp " + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                },
                dataLabels: { enabled: false },
                grid: {
                    borderColor: isDark ? '#1d2939' : '#f2f4f7',
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    x: { show: true },
                    y: {
                        formatter: function (val) {
                            return "Rp " + val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                }
            };

            var chart = new ApexCharts(document.querySelector("#weeklySalesChart"), options);
            chart.render();
        });
    </script>
</x-app-layout>
