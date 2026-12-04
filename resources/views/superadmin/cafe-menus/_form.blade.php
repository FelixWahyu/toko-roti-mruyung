@csrf
<div class="space-y-5">
    <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Nama Menu</label>
        <input type="text" name="name" id="name" value="{{ old('name', $cafeMenu->name ?? '') }}"
            class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-sm text-sm text-gray-900 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 focus:outline-none"
            placeholder="Contoh: Cappuccino" required>
        @error('name')
            <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Kategori</label>
            <select name="category" id="category"
                class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-sm text-sm text-gray-900 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 focus:outline-none"
                required>
                <option value="">-- Pilih Kategori --</option>
                <option value="coffee" {{ old('category', $cafeMenu->category ?? '') == 'coffee' ? 'selected' : '' }}>Coffee</option>
                <option value="non-coffee" {{ old('category', $cafeMenu->category ?? '') == 'non-coffee' ? 'selected' : '' }}>Non-Coffee</option>
                <option value="food" {{ old('category', $cafeMenu->category ?? '') == 'food' ? 'selected' : '' }}>Makanan</option>
                <option value="snack" {{ old('category', $cafeMenu->category ?? '') == 'snack' ? 'selected' : '' }}>Snack</option>
            </select>
            @error('category')
                <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="price" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Harga (Rp)</label>
            <input type="number" name="price" id="price" value="{{ old('price', $cafeMenu->price ?? '') }}" min="0"
                class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-sm text-sm text-gray-900 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 focus:outline-none"
                placeholder="15000" required>
            @error('price')
                <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Deskripsi</label>
        <textarea name="description" id="description" rows="3"
            class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-sm text-sm text-gray-900 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 focus:outline-none"
            placeholder="Deskripsi singkat tentang menu...">{{ old('description', $cafeMenu->description ?? '') }}</textarea>
        @error('description')
            <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Gambar Menu</label>
        <input type="file" name="image" id="image"
            class="block w-full p-2 border border-gray-300 text-xs text-gray-500 rounded-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-sm file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-800 hover:file:bg-gray-200"
            {{ isset($cafeMenu) ? '' : 'required' }}>
        <p class="mt-1 text-xs text-gray-400">Format: JPG, JPEG, PNG, WEBP. Maks: 2MB.</p>
        @error('image')
            <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
        @enderror

        @if (isset($cafeMenu) && $cafeMenu->image)
            <div class="mt-3">
                <p class="text-xs font-medium text-gray-500">Gambar saat ini:</p>
                <div class="mt-1.5 h-28 w-28 bg-gray-50 border border-gray-200 rounded-sm overflow-hidden flex items-center justify-center">
                    <img src="{{ $cafeMenu->image_url }}" alt="{{ $cafeMenu->name }}" class="h-full w-full object-cover">
                </div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="order" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-1">Urutan Tampilan</label>
            <input type="number" name="order" id="order" value="{{ old('order', $cafeMenu->order ?? 0) }}" min="0"
                class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-sm text-sm text-gray-900 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 focus:outline-none"
                placeholder="0">
            <p class="mt-1 text-xs text-gray-400">Semakin kecil nilainya, semakin awal tampil.</p>
            @error('order')
                <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="flex flex-col sm:flex-row gap-4 pt-2">
        <label class="inline-flex items-center space-x-2 cursor-pointer select-none">
            <input type="checkbox" name="is_best_seller" value="1"
                {{ old('is_best_seller', $cafeMenu->is_best_seller ?? false) ? 'checked' : '' }}
                class="rounded-sm border-gray-300 text-gray-900 focus:ring-gray-900">
            <span class="text-sm font-medium text-gray-800">Tandai sebagai Best Seller</span>
        </label>

        <label class="inline-flex items-center space-x-2 cursor-pointer select-none">
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', $cafeMenu->is_active ?? true) ? 'checked' : '' }}
                class="rounded-sm border-gray-300 text-gray-900 focus:ring-gray-900">
            <span class="text-sm font-medium text-gray-800">Aktifkan Menu (Tampilkan di halaman cafe)</span>
        </label>
    </div>
</div>

<div class="flex justify-end mt-6 pt-5 border-t border-gray-200">
    <a href="{{ route('admin.cafe-menus.index') }}"
        class="bg-white hover:bg-gray-100 text-gray-800 border border-gray-300 font-semibold py-2 px-4 rounded-sm text-sm mr-2 transition">Batal</a>
    <button type="submit"
        class="bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2 px-4 rounded-sm text-sm transition">
        {{ $submitButtonText ?? 'Simpan' }}
    </button>
</div>
