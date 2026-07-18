<x-app-layout>
    <div x-data="reportsSystem()" class="space-y-6">
        <!-- Title & Page Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Laporan Transaksi</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Analisis riwayat penjualan dan cetak ulang struk belanja.</p>
            </div>
            <div class="flex items-center">
                <a
                    href="{{ route('reports.export', request()->query()) }}"
                    class="flex items-center justify-center h-11 px-5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition shadow-theme-xs cursor-pointer"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Ekspor Laporan (CSV)
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Stats Card: Total Transactions -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Transaksi</span>
                    <span class="text-xl font-black text-gray-900 dark:text-white">{{ number_format($totalTransactions, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Stats Card: Total Sales -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16V17m0-10h.01M12 17h.01"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Pendapatan</span>
                    <span class="text-xl font-black text-brand-600 dark:text-brand-400">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Stats Card: Total Discounts -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-500/10 text-amber-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 20.25a3 3 0 11-6 0 3 3 0 016 0zM19.5 20.25a3 3 0 11-6 0 3 3 0 016 0zM8.25 6.75h12M8.25 12h12m-12 5.25h12"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Diskon</span>
                    <span class="text-xl font-black text-amber-600 dark:text-amber-500">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Stats Card: Total Tax -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 dark:bg-purple-500/10 text-purple-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 14l6-6m-5.5.5h.008v.008H9.5V8.5zm5.6 5.6h.008v.008h-.008v-.008zM21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Pajak (PPN)</span>
                    <span class="text-xl font-black text-purple-600 dark:text-purple-500">Rp {{ number_format($totalTax, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Stats Card: Total Profit -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16V17m0-10h.01M12 17h.01"/>
                    </svg>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Keuntungan</span>
                    <span class="text-xl font-black text-emerald-600 dark:text-emerald-500">Rp {{ number_format($totalProfit, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Search Input -->
                <div>
                    <label for="search" class="mb-1.5 block text-xs font-semibold uppercase text-gray-400">Cari Transaksi</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ request('search') }}"
                        placeholder="No. Invoice / Pelanggan..."
                        class="dark:bg-dark-900 h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-1.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    />
                </div>

                <!-- Start Date -->
                <div>
                    <label for="start_date" class="mb-1.5 block text-xs font-semibold uppercase text-gray-400">Tanggal Mulai</label>
                    <input
                        type="date"
                        name="start_date"
                        id="start_date"
                        value="{{ request('start_date') }}"
                        class="dark:bg-dark-900 h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-1.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 cursor-pointer"
                        onclick="this.showPicker()"
                    />
                </div>

                <!-- End Date -->
                <div>
                    <label for="end_date" class="mb-1.5 block text-xs font-semibold uppercase text-gray-400">Tanggal Akhir</label>
                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        value="{{ request('end_date') }}"
                        class="dark:bg-dark-900 h-10 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-1.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-500 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 cursor-pointer"
                        onclick="this.showPicker()"
                    />
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="flex items-center justify-center flex-grow h-10 px-4 rounded-lg bg-brand-500 text-white font-medium text-sm hover:bg-brand-600 transition shadow-theme-xs"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'start_date', 'end_date']))
                        <a
                            href="{{ route('reports.index') }}"
                            class="flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-900 text-gray-500 dark:text-gray-400 transition"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            <h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">Riwayat Transaksi</h3>

            @if($transactions->isEmpty())
                <div class="flex flex-col items-center justify-center text-center p-12 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl bg-gray-50/50 dark:bg-transparent">
                    <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    <p class="text-sm text-gray-500">Tidak ada transaksi ditemukan pada kriteria filter ini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 dark:border-gray-800 text-gray-400 dark:text-gray-400 font-medium">
                                <th class="py-3 px-4">Invoice</th>
                                <th class="py-3 px-4">Pelanggan</th>
                                <th class="py-3 px-4">Tanggal & Waktu</th>
                                <th class="py-3 px-4 text-right">Subtotal</th>
                                <th class="py-3 px-4 text-right">Diskon</th>
                                <th class="py-3 px-4 text-right">PPN</th>
                                <th class="py-3 px-4 text-right">Total Akhir</th>
                                <th class="py-3 px-4 text-right">Keuntungan</th>
                                <th class="py-3 px-4">Kasir</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $tx)
                                <tr class="border-b border-gray-100 dark:border-gray-900 text-gray-700 dark:text-gray-300 hover:bg-gray-50/50 dark:hover:bg-white/[0.01]">
                                    <td class="py-4 px-4 font-mono font-bold text-gray-900 dark:text-white">
                                        {{ $tx->invoice_number }}
                                    </td>
                                    <td class="py-4 px-4">
                                        {{ $tx->customer_name ?? '-' }}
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
                                    <td class="py-4 px-4 text-right font-semibold text-emerald-600 dark:text-emerald-500">
                                        Rp {{ number_format($tx->profit, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4 text-gray-500">
                                        {{ $tx->user->name ?? 'Kasir' }}
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <!-- Detail Button -->
                                            <button
                                                @click="fetchDetails({{ $tx->id }})"
                                                class="p-1.5 text-gray-500 hover:text-brand-500 dark:hover:text-brand-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition"
                                                title="Detail Transaksi"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </button>
                                            <!-- Print Button -->
                                            <button
                                                @click="printReceipt({{ $tx->id }})"
                                                class="p-1.5 text-gray-500 hover:text-emerald-500 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 rounded-lg transition"
                                                title="Cetak Struk"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.821V21m0 0h10.56M6.72 21h-2.16A2.24 2.24 0 012.36 18.76v-7.14c0-1.236.994-2.24 2.228-2.24h14.824c1.234 0 2.228 1.004 2.228 2.24v7.14a2.24 2.24 0 01-2.228 2.24h-2.16M17.28 13.821V21m-10.56-7.179H17.28m-10.56 0a2.25 2.25 0 01-2.25-2.25V7.5a2.25 2.25 0 012.25-2.25h10.56a2.25 2.25 0 012.25 2.25v4.071a2.25 2.25 0 01-2.25 2.25z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>

        <!-- Detail Transaction Modal -->
        <div
            x-show="showModal"
            class="fixed inset-0 z-99999 flex items-center justify-center p-4 bg-black/60 backdrop-blur-[2px]"
            style="display: none;"
            @keydown.escape.window="closeModal()"
        >
            <div
                class="w-full max-w-lg bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-2xl relative flex flex-col max-h-[90vh]"
                @click.outside="closeModal()"
            >
                <!-- Close Button -->
                <button @click="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

                <div class="pb-3 border-b border-gray-100 dark:border-gray-800 mb-4">
                    <h4 class="text-lg font-black text-gray-900 dark:text-white">Detail Transaksi</h4>
                    <p class="text-xs text-gray-400 font-mono mt-1" x-text="selectedTransaction ? selectedTransaction.invoice_number : 'Loading...'"></p>
                </div>

                <!-- Modal Content Scroll Area -->
                <div class="flex-grow overflow-y-auto pr-1 custom-scrollbar space-y-4">
                    <!-- Loading State -->
                    <div x-show="loadingDetails" class="flex flex-col items-center justify-center py-12">
                        <svg class="animate-spin h-8 w-8 text-brand-500 mb-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-xs text-gray-400">Mengambil rincian transaksi...</span>
                    </div>

                    <!-- Details content -->
                    <template x-if="!loadingDetails && selectedTransaction">
                        <div class="space-y-4">
                            <!-- Metas -->
                            <div class="grid grid-cols-2 gap-3 text-xs p-3 rounded-xl bg-gray-50 dark:bg-white/[0.01] border border-gray-100 dark:border-gray-900">
                                <div>
                                    <span class="block text-gray-400">Tanggal Transaksi</span>
                                    <span class="font-bold text-gray-800 dark:text-gray-200" x-text="formatDate(selectedTransaction.created_at)"></span>
                                </div>
                                <div>
                                    <span class="block text-gray-400">Kasir Pelaksana</span>
                                    <span class="font-bold text-gray-800 dark:text-gray-200" x-text="selectedTransaction.user ? selectedTransaction.user.name : '-'"></span>
                                </div>
                                <div>
                                    <span class="block text-gray-400">Nama Pelanggan</span>
                                    <span class="font-bold text-gray-800 dark:text-gray-200" x-text="selectedTransaction.customer_name || '-'"></span>
                                </div>
                            </div>

                            <!-- Items List Table -->
                            <div>
                                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Item Belanja</span>
                                <div class="rounded-xl border border-gray-100 dark:border-gray-900 overflow-hidden">
                                    <table class="w-full text-left text-xs border-collapse">
                                        <thead>
                                            <tr class="bg-gray-50 dark:bg-white/[0.02] border-b border-gray-100 dark:border-gray-900 text-gray-500 font-bold">
                                                <th class="py-2.5 px-3">Produk</th>
                                                <th class="py-2.5 px-3 text-right">Harga</th>
                                                <th class="py-2.5 px-3 text-center">Qty</th>
                                                <th class="py-2.5 px-3 text-right">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template x-for="item in selectedTransaction.items" :key="item.id">
                                                <tr class="border-b border-gray-100 dark:border-gray-900/50 text-gray-700 dark:text-gray-300">
                                                    <td class="py-2.5 px-3">
                                                        <span class="block font-bold" x-text="item.product_name"></span>
                                                    </td>
                                                    <td class="py-2.5 px-3 text-right text-gray-500" x-text="formatRupiah(item.price)"></td>
                                                    <td class="py-2.5 px-3 text-center font-semibold text-gray-900 dark:text-white" x-text="item.quantity"></td>
                                                    <td class="py-2.5 px-3 text-right font-bold text-gray-800 dark:text-gray-200" x-text="formatRupiah(item.subtotal)"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Finance Details Summary -->
                            <div class="space-y-2 border-t border-gray-100 dark:border-gray-800 pt-3 text-xs">
                                <div class="flex justify-between text-gray-500">
                                    <span>Subtotal Tagihan</span>
                                    <span class="font-bold text-gray-900 dark:text-white" x-text="formatRupiah(selectedTransaction.subtotal)"></span>
                                </div>
                                <div class="flex justify-between text-gray-500" x-show="selectedTransaction.discount > 0">
                                    <span>Diskon Potongan</span>
                                    <span class="font-bold text-amber-600 dark:text-amber-500" x-text="'- ' + formatRupiah(selectedTransaction.discount)"></span>
                                </div>
                                <div class="flex justify-between text-gray-500" x-show="selectedTransaction.tax > 0">
                                    <span>Pajak (PPN <span x-text="selectedTransaction.ppn_rate || 11"></span>%)</span>
                                    <span class="font-bold text-purple-600 dark:text-purple-500" x-text="formatRupiah(selectedTransaction.tax)"></span>
                                </div>
                                <div class="flex justify-between text-sm font-black border-t border-gray-100 dark:border-gray-800 pt-2 text-gray-900 dark:text-white">
                                    <span>Total Bayar</span>
                                    <span class="text-brand-600 dark:text-brand-400" x-text="formatRupiah(selectedTransaction.total)"></span>
                                </div>
                                <div class="flex justify-between text-gray-500 pt-2 border-t border-dashed border-gray-100 dark:border-gray-800">
                                    <span>Tunai Dibayar</span>
                                    <span class="font-bold text-gray-900 dark:text-white" x-text="formatRupiah(selectedTransaction.payment_amount)"></span>
                                </div>
                                <div class="flex justify-between text-gray-500">
                                    <span>Uang Kembalian</span>
                                    <span class="font-extrabold text-success-600 dark:text-success-400" x-text="formatRupiah(selectedTransaction.change_amount)"></span>
                                </div>
                                <div class="flex justify-between text-xs text-emerald-600 dark:text-emerald-400 font-bold border-t border-dashed border-gray-100 dark:border-gray-800 pt-2 mt-2">
                                    <span>Keuntungan Transaksi</span>
                                    <span x-text="formatRupiah(selectedTransaction.profit)"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Footer Actions -->
                <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex gap-2" x-show="selectedTransaction">
                    <button
                        @click="printReceipt(selectedTransaction.id)"
                        class="flex items-center justify-center gap-2 flex-grow px-4 py-2.5 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-medium text-sm transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.821V21m0 0h10.56M6.72 21h-2.16A2.24 2.24 0 012.36 18.76v-7.14c0-1.236.994-2.24 2.228-2.24h14.824c1.234 0 2.228 1.004 2.228 2.24v7.14a2.24 2.24 0 01-2.228 2.24h-2.16M17.28 13.821V21m-10.56-7.179H17.28m-10.56 0a2.25 2.25 0 01-2.25-2.25V7.5a2.25 2.25 0 012.25-2.25h10.56a2.25 2.25 0 012.25 2.25v4.071a2.25 2.25 0 01-2.25 2.25z"/>
                        </svg>
                        Cetak Struk
                    </button>
                    <button
                        @click="closeModal()"
                        class="px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-900 text-gray-700 dark:text-gray-300 font-medium text-sm transition"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js Reports System Logic -->
    <script>
        function reportsSystem() {
            return {
                showModal: false,
                loadingDetails: false,
                selectedTransaction: null,

                fetchDetails(id) {
                    this.loadingDetails = true;
                    this.showModal = true;
                    this.selectedTransaction = null;
                    
                    fetch(`/reports/${id}`)
                        .then(res => res.json())
                        .then(res => {
                            this.loadingDetails = false;
                            if (res.success) {
                                this.selectedTransaction = res.transaction;
                            } else {
                                alert(res.message || 'Gagal mengambil detail transaksi.');
                                this.closeModal();
                            }
                        })
                        .catch(err => {
                            this.loadingDetails = false;
                            alert('Terjadi kesalahan jaringan atau server.');
                            this.closeModal();
                        });
                },

                closeModal() {
                    this.showModal = false;
                    this.selectedTransaction = null;
                },

                printReceipt(id) {
                    const width = 400;
                    const height = 650;
                    const left = (screen.width - width) / 2;
                    const top = (screen.height - height) / 2;
                    
                    window.open(
                        `/reports/print/${id}`, 
                        'Cetak Struk', 
                        `width=${width},height=${height},top=${top},left=${left},toolbars=no,scrollbars=yes,status=no,resizable=yes`
                    );
                },

                formatRupiah(number) {
                    if (number === undefined || number === null) return 'Rp 0';
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(number);
                },

                formatDate(dateStr) {
                    if (!dateStr) return '';
                    const date = new Date(dateStr);
                    return date.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    }) + ' WIB';
                }
            };
        }
    </script>
</x-app-layout>
