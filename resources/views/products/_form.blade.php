<div>
    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
    <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" 
           class="w-full px-4 py-2 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
    @error('name')
        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (Opsional)</label>
    <textarea name="description" id="description" rows="4" 
              class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga Produk <span class="text-red-500">*</span></label>
        <div class="relative rounded-md shadow-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <span class="text-gray-500 text-sm">Rp</span>
            </div>
            <input type="number" name="price" id="price" value="{{ old('price', $product->price ?? '') }}" step="0.01"
                   class="w-full pl-9 pr-4 py-2 border @error('price') border-red-500 @else border-gray-300 @enderror rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
        </div>
        @error('price')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Stok <span class="text-red-500">*</span></label>
        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock ?? '') }}" 
               class="w-full px-4 py-2 border @error('stock') border-red-500 @else border-gray-300 @enderror rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-150">
        @error('stock')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>