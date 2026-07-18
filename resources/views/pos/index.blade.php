<x-app-layout>
    <div
        x-data="posSystem()"
        class="grid grid-cols-12 gap-6 lg:h-[calc(100vh-90px)] -m-4 md:-m-6 overflow-y-auto lg:overflow-hidden"
    >
        <!-- Left Column: Products Grid -->
        <div class="col-span-12 lg:col-span-8 flex flex-col h-[50vh] lg:h-full bg-gray-50 dark:bg-gray-900/40 border-b lg:border-b-0 lg:border-r border-gray-200 dark:border-gray-800 p-4 md:p-6 overflow-hidden">
            <!-- Search & SKU Scan -->
            <div class="mb-4">
                <div class="relative">
                    <span class="absolute top-1/2 left-4 -translate-y-1/2 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        x-model="searchQuery"
                        placeholder="Scan Barcode / Cari nama produk atau SKU..."
                        class="dark:bg-dark-900 h-12 w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 pl-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-950 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                        @keydown.enter.prevent="handleSkuScan()"
                    />
                </div>
            </div>

            <!-- Category Filter horizontal list -->
            <div class="mb-6 overflow-x-auto no-scrollbar flex items-center gap-2 pb-2">
                <button
                    @click="activeCategory = 'all'"
                    :class="activeCategory === 'all' ? 'bg-brand-500 text-white font-semibold' : 'bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-900'"
                    class="px-4 py-2 rounded-xl text-xs whitespace-nowrap shadow-theme-xs transition duration-200"
                >
                    Semua Produk
                </button>
                @foreach($categories as $category)
                    <button
                        @click="activeCategory = '{{ $category->id }}'"
                        :class="activeCategory === '{{ $category->id }}' ? 'bg-brand-500 text-white font-semibold' : 'bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-900'"
                        class="px-4 py-2 rounded-xl text-xs whitespace-nowrap shadow-theme-xs transition duration-200"
                    >
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <!-- Products Grid Scroll Area -->
            <div class="flex-grow overflow-y-auto pr-1 custom-scrollbar">
                <template x-if="filteredProducts.length === 0">
                    <div class="flex flex-col items-center justify-center text-center p-12 h-64 border border-dashed border-gray-200 dark:border-gray-800 rounded-2xl bg-white dark:bg-gray-950">
                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                        </svg>
                        <p class="text-sm text-gray-500">Tidak ada produk tersedia</p>
                    </div>
                </template>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4" x-show="filteredProducts.length > 0">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <div
                            @click="product.stock > 0 && addToCart(product)"
                            :class="product.stock === 0 ? 'opacity-60 cursor-not-allowed border-gray-100 dark:border-gray-900 bg-gray-100/50 dark:bg-gray-900/50' : 'cursor-pointer border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-950 hover:shadow-theme-md hover:-translate-y-0.5'"
                            class="relative flex flex-col p-3 rounded-2xl border transition-all duration-200 select-none group"
                        >
                            <!-- Image/Placeholder -->
                            <div class="w-full aspect-square rounded-xl overflow-hidden mb-3 border border-gray-100 dark:border-gray-900 bg-gray-50 dark:bg-gray-900 flex items-center justify-center relative">
                                <template x-if="product.image">
                                    <img :src="'/storage/' + product.image" :alt="product.name" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
                                </template>
                                <template x-if="!product.image">
                                    <div class="w-full h-full flex items-center justify-center bg-brand-50 dark:bg-brand-500/10 text-brand-500 font-bold uppercase text-lg" x-text="product.name.substring(0, 2)"></div>
                                </template>

                                <!-- Sold out overlay -->
                                <template x-if="product.stock === 0">
                                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center backdrop-blur-[1px]">
                                        <span class="px-3 py-1 bg-error-500 text-white text-[10px] font-bold uppercase rounded-full tracking-wider shadow-md">Habis</span>
                                    </div>
                                </template>
                            </div>

                            <!-- Product Info -->
                            <div class="flex-grow flex flex-col justify-between">
                                <div>
                                    <span class="block text-sm font-bold text-gray-900 dark:text-white leading-tight mb-1" x-text="product.name"></span>
                                    <span class="block text-[10px] font-mono text-gray-400 dark:text-gray-500 mb-2" x-text="product.sku"></span>
                                </div>
                                <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-100 dark:border-gray-900">
                                    <span class="text-sm font-black text-brand-600 dark:text-brand-400" x-text="formatRupiah(product.price)"></span>
                                    
                                    <!-- Stock badge -->
                                    <span
                                        :class="product.stock > 10 ? 'bg-success-50 text-success-700 dark:bg-success-500/10 dark:text-success-400' : 'bg-orange-50 text-orange-700 dark:bg-orange-500/10 dark:text-orange-400'"
                                        class="text-[9px] font-bold px-1.5 py-0.5 rounded"
                                        x-show="product.stock > 0"
                                        x-text="'Stok: ' + product.stock"
                                    ></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Right Column: Cart & Checkout Panel -->
        <div class="col-span-12 lg:col-span-4 flex flex-col h-auto lg:h-full bg-white dark:bg-gray-950 p-4 md:p-6 overflow-hidden">
            <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-gray-800 mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Keranjang Belanja</h3>
                <button @click="clearCart()" class="text-xs text-error-500 hover:text-error-600 font-semibold" x-show="cart.length > 0">
                    Kosongkan
                </button>
            </div>

            <!-- Cart Items list -->
            <div class="flex-grow overflow-y-auto pr-1 custom-scrollbar mb-4 min-h-[150px]">
                <template x-if="cart.length === 0">
                    <div class="flex flex-col items-center justify-center text-center p-6 h-full border-2 border-dashed border-gray-100 dark:border-gray-900 rounded-2xl">
                        <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 10.5h11.25M4.5 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <p class="text-sm text-gray-400">Pilih produk di sebelah kiri untuk ditambahkan ke kasir.</p>
                    </div>
                </template>

                <div class="space-y-3" x-show="cart.length > 0">
                    <template x-for="(item, index) in cart" :key="item.id">
                        <div class="flex items-center justify-between p-3 rounded-xl border border-gray-100 dark:border-gray-900 bg-gray-50/50 dark:bg-white/[0.01]">
                            <div class="flex-grow pr-2">
                                <span class="block text-sm font-bold text-gray-900 dark:text-white leading-tight" x-text="item.name"></span>
                                <span class="block text-xs text-gray-500 mt-0.5" x-text="formatRupiah(item.price)"></span>
                            </div>
                            
                            <!-- Quantity Controls -->
                            <div class="flex items-center gap-2">
                                <button @click="updateQty(index, -1)" class="w-6 h-6 flex items-center justify-center rounded bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-bold hover:bg-gray-300 dark:hover:bg-gray-700 transition">-</button>
                                <span class="w-6 text-center font-bold text-sm text-gray-800 dark:text-white" x-text="item.quantity"></span>
                                <button @click="updateQty(index, 1)" class="w-6 h-6 flex items-center justify-center rounded bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-bold hover:bg-gray-300 dark:hover:bg-gray-700 transition">+</button>
                                
                                <button @click="removeItem(index)" class="text-error-500 hover:text-error-600 pl-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Invoice Calculation Panel -->
            <div class="border-t border-gray-100 dark:border-gray-800 pt-4 space-y-3" x-show="cart.length > 0">
                <!-- Subtotal -->
                <div class="flex justify-between text-sm text-gray-500 dark:text-gray-400">
                    <span>Subtotal</span>
                    <span class="font-semibold" x-text="formatRupiah(subtotal)"></span>
                </div>

                <!-- Discount input -->
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Diskon (Nominal)</span>
                    <div class="relative w-36">
                        <span class="absolute top-1/2 left-3 -translate-y-1/2 text-gray-400 text-xs font-semibold">Rp</span>
                        <input
                            type="number"
                            x-model.number="discount"
                            class="w-full text-right h-8 rounded border border-gray-300 dark:border-gray-700 bg-transparent py-1 pl-8 pr-2 text-xs focus:border-brand-500 focus:outline-hidden dark:bg-gray-950 dark:text-white"
                            placeholder="0"
                        />
                    </div>
                </div>

                <!-- Tax Calculation (Dynamic PPN) -->
                <div class="flex justify-between text-sm text-gray-500 dark:text-gray-400">
                    <span>Pajak (PPN {{ Auth::user()->shop->ppn ?? 11 }}%)</span>
                    <span class="font-semibold" x-text="formatRupiah(tax)"></span>
                </div>

                <!-- Grand Total -->
                <div class="flex justify-between border-t border-gray-100 dark:border-gray-800 pt-2 text-base font-black text-gray-900 dark:text-white">
                    <span>Total Bayar</span>
                    <span class="text-brand-600 dark:text-brand-400" x-text="formatRupiah(grandTotal)"></span>
                </div>

                <!-- Payment Input -->
                <div class="space-y-2 pt-2">
                    <label class="block text-xs font-semibold text-gray-500 uppercase">Tunai Dibayar</label>
                    <div class="relative">
                        <span class="absolute top-1/2 left-4 -translate-y-1/2 text-gray-400 text-sm font-semibold">Rp</span>
                        <input
                            type="number"
                            x-model.number="paymentAmount"
                            class="w-full h-11 rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent py-2 pl-10 pr-4 text-base font-bold focus:border-brand-500 focus:outline-hidden dark:bg-gray-950 dark:text-white text-right"
                            placeholder="0"
                        />
                    </div>
                    <!-- Quick cash buttons -->
                    <div class="grid grid-cols-5 gap-1.5">
                        <button @click="paymentAmount = grandTotal" class="py-1 px-1 text-[10px] font-semibold rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700">Pas</button>
                        <button @click="addPayment(10000)" class="py-1 px-1 text-[10px] font-semibold rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700">+10k</button>
                        <button @click="addPayment(20000)" class="py-1 px-1 text-[10px] font-semibold rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700">+20k</button>
                        <button @click="addPayment(50000)" class="py-1 px-1 text-[10px] font-semibold rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700">+50k</button>
                        <button @click="addPayment(100000)" class="py-1 px-1 text-[10px] font-semibold rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700">+100k</button>
                    </div>
                </div>

                <!-- Change Display -->
                <div class="flex justify-between items-center text-sm pt-1">
                    <span class="text-gray-500">Kembalian</span>
                    <span :class="changeAmount < 0 ? 'text-error-500' : 'text-success-600 dark:text-success-400 font-bold text-base'" x-text="changeAmount < 0 ? 'Pembayaran kurang' : formatRupiah(changeAmount)"></span>
                </div>

                <!-- Customer Info -->
                <div>
                    <input
                        type="text"
                        x-model="customerName"
                        placeholder="Nama Pelanggan (Opsional)"
                        class="w-full h-9 rounded border border-gray-300 dark:border-gray-700 bg-transparent px-3 py-1 text-xs focus:border-brand-500 focus:outline-hidden dark:bg-gray-950 dark:text-white"
                    />
                </div>

                <!-- System Error Display -->
                <div x-show="errorMessage" class="p-3 text-xs bg-error-50 dark:bg-error-500/10 border border-error-100 dark:border-error-500/20 text-error-600 dark:text-error-400 rounded-lg" x-text="errorMessage" style="display: none;"></div>

                <!-- Checkout Button -->
                <div class="pt-2">
                    <button
                        @click="processCheckout()"
                        :disabled="loading || cart.length === 0 || changeAmount < 0 || paymentAmount <= 0"
                        :class="(loading || cart.length === 0 || changeAmount < 0 || paymentAmount <= 0) ? 'bg-gray-300 dark:bg-gray-800 text-gray-400 dark:text-gray-600 cursor-not-allowed' : 'bg-brand-500 text-white hover:bg-brand-600 shadow-theme-xs'"
                        class="flex items-center justify-center w-full px-4 py-3.5 text-sm font-bold transition rounded-lg"
                    >
                        <svg x-show="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" style="display: none;">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="loading ? 'Memproses...' : 'Proses Transaksi'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Checkout Success Modal -->
        <div
            x-show="showSuccessModal"
            class="fixed inset-0 z-99999 flex items-center justify-center p-4 bg-black/60 backdrop-blur-[2px]"
            style="display: none;"
        >
            <div class="w-full max-w-sm bg-white dark:bg-gray-950 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-2xl relative" @click.outside="closeSuccessModal()">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-success-50 dark:bg-success-500/10 text-success-500 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                    </div>
                    <h4 class="text-lg font-black text-gray-900 dark:text-white mb-1">Transaksi Berhasil!</h4>
                    <p class="text-xs text-gray-500 mb-4" x-text="successData.invoice_number"></p>

                    <!-- Invoice Details -->
                    <div class="space-y-2 border-t border-b border-gray-100 dark:border-gray-800 py-3 mb-5 text-sm text-left">
                        <div class="flex justify-between text-gray-500">
                            <span>Total Tagihan</span>
                            <span class="font-bold text-gray-900 dark:text-white" x-text="formatRupiah(successData.total || 0)"></span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Tunai Dibayar</span>
                            <span class="font-bold text-gray-900 dark:text-white" x-text="formatRupiah(successData.payment_amount || 0)"></span>
                        </div>
                        <div class="flex justify-between text-gray-500 pt-1 border-t border-dashed border-gray-100 dark:border-gray-800">
                            <span>Kembalian</span>
                            <span class="font-extrabold text-success-600 dark:text-success-400" x-text="formatRupiah(successData.change_amount || 0)"></span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="space-y-2">
                        <button
                            @click="printReceipt(successData.transaction_id)"
                            class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-medium text-sm transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.821V21m0 0h10.56M6.72 21h-2.16A2.24 2.24 0 012.36 18.76v-7.14c0-1.236.994-2.24 2.228-2.24h14.824c1.234 0 2.228 1.004 2.228 2.24v7.14a2.24 2.24 0 01-2.228 2.24h-2.16M17.28 13.821V21m-10.56-7.179H17.28m-10.56 0a2.25 2.25 0 01-2.25-2.25V7.5a2.25 2.25 0 012.25-2.25h10.56a2.25 2.25 0 012.25 2.25v4.071a2.25 2.25 0 01-2.25 2.25z"/>
                            </svg>
                            Cetak Struk Belanja
                        </button>
                        <button
                            @click="closeSuccessModal()"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 dark:border-gray-800 hover:bg-gray-50 dark:hover:bg-gray-900 text-gray-700 dark:text-gray-300 font-medium text-sm transition"
                        >
                            Transaksi Baru
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js POS System Logic -->
    <script>
        function posSystem() {
            return {
                products: @json($products),
                cart: [],
                searchQuery: '',
                activeCategory: 'all',
                discount: 0,
                paymentAmount: 0,
                customerName: '',
                loading: false,
                errorMessage: '',
                showSuccessModal: false,
                successData: {},

                get filteredProducts() {
                    return this.products.filter(product => {
                        const matchesCategory = this.activeCategory === 'all' || product.category_id == this.activeCategory;
                        const matchesSearch = product.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                              product.sku.toLowerCase().includes(this.searchQuery.toLowerCase());
                        return matchesCategory && matchesSearch;
                    });
                },

                get subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                },

                get tax() {
                    const taxableAmount = Math.max(0, this.subtotal - this.discount);
                    return Math.round(taxableAmount * ({{ Auth::user()->shop->ppn ?? 11 }} / 100)); // Dynamic PPN
                },

                get grandTotal() {
                    return Math.max(0, this.subtotal - this.discount + this.tax);
                },

                get changeAmount() {
                    return this.paymentAmount - this.grandTotal;
                },

                addToCart(product) {
                    this.errorMessage = '';
                    const cartItemIndex = this.cart.findIndex(item => item.id === product.id);

                    if (cartItemIndex > -1) {
                        // Product already in cart
                        if (this.cart[cartItemIndex].quantity < product.stock) {
                            this.cart[cartItemIndex].quantity++;
                        } else {
                            this.errorMessage = `Stok maksimal '${product.name}' tercapai.`;
                        }
                    } else {
                        // Product not in cart yet
                        this.cart.push({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            quantity: 1,
                            stock: product.stock
                        });
                    }
                },

                updateQty(index, offset) {
                    this.errorMessage = '';
                    const item = this.cart[index];
                    const newQty = item.quantity + offset;

                    if (newQty > item.stock) {
                        this.errorMessage = `Stok maksimal '${item.name}' tercapai.`;
                        return;
                    }

                    if (newQty <= 0) {
                        this.removeItem(index);
                    } else {
                        item.quantity = newQty;
                    }
                },

                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                clearCart() {
                    this.cart = [];
                    this.discount = 0;
                    this.paymentAmount = 0;
                    this.customerName = '';
                    this.errorMessage = '';
                },

                addPayment(amount) {
                    this.paymentAmount += amount;
                },

                handleSkuScan() {
                    if (!this.searchQuery) return;
                    
                    // Try to find exact product SKU matches
                    const product = this.products.find(p => p.sku.toLowerCase() === this.searchQuery.toLowerCase());
                    if (product) {
                        if (product.stock > 0) {
                            this.addToCart(product);
                            this.searchQuery = ''; // Clear scan query
                        } else {
                            this.errorMessage = `Stok produk '${product.name}' habis.`;
                        }
                    }
                },

                processCheckout() {
                    if (this.cart.length === 0 || this.changeAmount < 0 || this.paymentAmount <= 0) return;

                    this.loading = true;
                    this.errorMessage = '';

                    const payload = {
                        cart: this.cart.map(item => ({ id: item.id, quantity: item.quantity })),
                        discount: this.discount,
                        tax: this.tax,
                        payment_amount: this.paymentAmount,
                        customer_name: this.customerName
                    };

                    fetch('/pos/checkout', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(response => response.json().then(data => ({ status: response.status, body: data })))
                    .then(res => {
                        this.loading = false;
                        if (res.status === 200 && res.body.success) {
                            // Update local product stocks
                            this.cart.forEach(cartItem => {
                                const localProduct = this.products.find(p => p.id === cartItem.id);
                                if (localProduct) {
                                    localProduct.stock -= cartItem.quantity;
                                }
                            });

                            // Display success modal
                            this.successData = res.body;
                            this.showSuccessModal = true;
                        } else {
                            this.errorMessage = res.body.message || 'Gagal memproses transaksi.';
                        }
                    })
                    .catch(err => {
                        this.loading = false;
                        this.errorMessage = 'Terjadi gangguan jaringan atau kesalahan server.';
                    });
                },

                closeSuccessModal() {
                    this.showSuccessModal = false;
                    this.successData = {};
                    this.clearCart();
                },

                printReceipt(txId) {
                    const width = 400;
                    const height = 600;
                    const left = (screen.width - width) / 2;
                    const top = (screen.height - height) / 2;
                    
                    window.open(
                        `/reports/print/${txId}`, 
                        'Cetak Struk', 
                        `width=${width},height=${height},top=${top},left=${left},toolbars=no,scrollbars=yes,status=no,resizable=yes`
                    );
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(number);
                }
            };
        }
    </script>
</x-app-layout>
