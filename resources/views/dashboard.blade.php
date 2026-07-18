<x-app-layout>
    <div class="space-y-6">
        <!-- Title & Welcoming -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Ringkasan Toko</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Statistik performa penjualan toko Anda hari ini.</p>
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span class="font-medium text-gray-700 dark:text-gray-300">Hari ini:</span>
                <span class="px-3 py-1 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-theme-xs font-semibold">
                    {{ now()->isoFormat('D MMMM YYYY') }}
                </span>
            </div>
        </div>

        <!-- 4 Stats Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Card 1: Today Sales -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 hover:shadow-theme-md transition-all duration-300 transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Penjualan Hari Ini</span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-50 dark:bg-brand-500/10 text-brand-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($todaySales, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Card 2: Today Transactions -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 hover:shadow-theme-md transition-all duration-300 transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Transaksi Hari Ini</span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-success-50 dark:bg-success-500/10 text-success-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-gray-900 dark:text-white">{{ $todayTransactionsCount }}</span>
                    <span class="text-xs text-gray-500">transaksi</span>
                </div>
            </div>

            <!-- Card 3: Total Products -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 hover:shadow-theme-md transition-all duration-300 transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Produk</span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-50 dark:bg-orange-500/10 text-orange-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-gray-900 dark:text-white">{{ $totalProducts }}</span>
                    <span class="text-xs text-gray-500">produk terdaftar</span>
                </div>
            </div>

            <!-- Card 4: Low Stock warning -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 hover:shadow-theme-md transition-all duration-300 transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Stok Menipis</span>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-error-50 dark:bg-error-500/10 text-error-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-xl font-bold text-gray-900 dark:text-white {{ $lowStockCount > 0 ? 'text-error-600 dark:text-error-500' : '' }}">{{ $lowStockCount }}</span>
                    <span class="text-xs text-gray-500">perlu diisi</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <!-- Left Panel: Weekly Sales Chart -->
            <div class="col-span-12 xl:col-span-8 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
                <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">Grafik Penjualan Mingguan</h3>
                <div id="weeklySalesChart" class="min-h-[350px]"></div>
            </div>

            <!-- Right Panel: Recent Transactions -->
            <div class="col-span-12 xl:col-span-4 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs flex flex-col">
                <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">Transaksi Terakhir</h3>
                
                @if($recentTransactions->isEmpty())
                    <div class="flex-grow flex flex-col items-center justify-center text-center p-6 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl">
                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5h.007m-.007 3h.007m-.007 3h.007m3-6h.008M9 4.5h.008M12 4.5h.008M15 4.5h.008M18 4.5h.008m-1.8 11.25a2.25 2.25 0 012.25 2.25V21m-2.25-4.5H15M18 21h-2.25m-2.25-4.5V21m0-4.5H12M9 16.5V21m0-4.5H6.75m2.25 0V21m-6.75-4.5v1.5a2.25 2.25 0 002.25 2.25h12.75a2.25 2.25 0 002.25-2.25v-1.5M3 16.5H21"/>
                        </svg>
                        <p class="text-sm text-gray-500">Belum ada transaksi</p>
                        <a href="{{ route('pos.index') }}" class="mt-3 text-xs font-semibold text-brand-500 hover:text-brand-600">Buka Kasir &rarr;</a>
                    </div>
                @else
                    <div class="space-y-4 overflow-y-auto max-h-[350px] custom-scrollbar pr-1">
                        @foreach($recentTransactions as $tx)
                            <div class="flex items-center justify-between p-3 rounded-xl border border-gray-100 dark:border-gray-900 bg-gray-50/50 dark:bg-white/[0.01]">
                                <div>
                                    <span class="block text-sm font-bold text-gray-900 dark:text-white">{{ $tx->invoice_number }}</span>
                                    <span class="block text-xs text-gray-500">{{ $tx->created_at->diffForHumans() }} • Oleh {{ $tx->user->name }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-sm font-bold text-gray-900 dark:text-white">Rp {{ number_format($tx->total, 0, ',', '.') }}</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400 mt-1">Selesai</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800 text-center">
                        <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-brand-500 hover:text-brand-600">Lihat Semua Laporan &rarr;</a>
                    </div>
                @endif
            </div>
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
                    name: 'Total Penjualan',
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

            // Support switching chart theme on dark mode change
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    if (mutation.attributeName === 'class') {
                        const nextDark = document.body.classList.contains('dark') || document.documentElement.classList.contains('dark');
                        chart.updateOptions({
                            theme: {
                                mode: nextDark ? 'dark' : 'light'
                            },
                            grid: {
                                borderColor: nextDark ? '#1d2939' : '#f2f4f7'
                            }
                        });
                    }
                });
            });
            observer.observe(document.body, { attributes: true });
        });
    </script>
</x-app-layout>
