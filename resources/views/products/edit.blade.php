<x-app-layout>
    <div class="space-y-6 max-w-2xl mx-auto">
        <!-- Title & Back -->
        <div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-brand-500 dark:text-gray-400 dark:hover:text-brand-300 mb-2 gap-1 font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Produk
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Produk</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Perbarui rincian produk terpilih di katalog Anda.</p>
        </div>

        <!-- Form Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-950 shadow-theme-xs">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <!-- Product Name -->
                        <div class="sm:col-span-2">
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nama Produk<span class="text-error-500">*</span></label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $product->name) }}"
                                required
                                placeholder="Misal: Kopi Susu Aren"
                                class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                            />
                            <x-input-error :messages="$errors->get('name')" class="mt-1" />
                        </div>

                        <!-- SKU -->
                        <div>
                            <label for="sku" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Kode SKU / Barcode<span class="text-error-500">*</span></label>
                            <input
                                type="text"
                                name="sku"
                                id="sku"
                                value="{{ old('sku', $product->sku) }}"
                                required
                                placeholder="Misal: KPS001"
                                class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                            />
                            <x-input-error :messages="$errors->get('sku')" class="mt-1" />
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Kategori</label>
                            <select
                                name="category_id"
                                id="category_id"
                                class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-800"
                            >
                                <option value="" class="dark:bg-gray-900 text-gray-800 dark:text-white">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }} class="dark:bg-gray-900 text-gray-800 dark:text-white">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
                        </div>

                        <!-- Cost Price -->
                        <div>
                            <label for="cost_price" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Harga Modal (Beli)<span class="text-error-500">*</span></label>
                            <div class="relative">
                                <span class="absolute top-1/2 left-4 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                                <input
                                    type="number"
                                    name="cost_price"
                                    id="cost_price"
                                    value="{{ old('cost_price', $product->cost_price) }}"
                                    required
                                    min="0"
                                    placeholder="10000"
                                    class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-10 pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('cost_price')" class="mt-1" />
                        </div>

                        <!-- Selling Price -->
                        <div>
                            <label for="price" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Harga Jual (Kasir)<span class="text-error-500">*</span></label>
                            <div class="relative">
                                <span class="absolute top-1/2 left-4 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                                <input
                                    type="number"
                                    name="price"
                                    id="price"
                                    value="{{ old('price', $product->price) }}"
                                    required
                                    min="0"
                                    placeholder="15000"
                                    class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-10 pr-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('price')" class="mt-1" />
                        </div>

                        <!-- Stock -->
                        <div>
                            <label for="stock" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Stok Barang<span class="text-error-500">*</span></label>
                            <input
                                type="number"
                                name="stock"
                                id="stock"
                                value="{{ old('stock', $product->stock) }}"
                                required
                                min="0"
                                placeholder="100"
                                class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                            />
                            <x-input-error :messages="$errors->get('stock')" class="mt-1" />
                        </div>

                        <!-- Current Image & Image File Input -->
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Foto Produk</label>
                            <div class="flex items-center gap-4">
                                @if($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-16 h-16 object-cover rounded-lg border border-gray-200 dark:border-gray-800 shadow-theme-xs"
                                    />
                                @endif
                                <input
                                    type="file"
                                    name="image"
                                    id="image"
                                    accept="image/*"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 dark:file:bg-brand-500/10 dark:file:text-brand-400 hover:file:bg-brand-100 transition cursor-pointer"
                                />
                            </div>
                            <x-input-error :messages="$errors->get('image')" class="mt-1" />
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-3">
                        <a
                            href="{{ route('products.index') }}"
                            class="flex items-center justify-center px-6 py-2.5 rounded-lg border border-gray-200 dark:border-gray-800 text-gray-700 dark:text-gray-300 font-medium text-sm hover:bg-gray-50 dark:hover:bg-gray-900 transition"
                        >
                            Batal
                        </a>
                        <button
                            type="submit"
                            class="flex items-center justify-center px-6 py-2.5 rounded-lg bg-brand-500 text-white font-medium text-sm hover:bg-brand-600 shadow-theme-xs transition"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
