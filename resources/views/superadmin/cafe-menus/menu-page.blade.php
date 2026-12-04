@extends('layouts.superadmin-app')
@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Manajemen Menu Cafe</h1>
        <a href="{{ route('admin.cafe-menus.create') }}"
            class="inline-flex items-center space-x-2 bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2 px-4 rounded-sm text-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                </path>
            </svg>
            <span>Tambah Menu</span>
        </a>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 mb-5">
        <form method="GET" action="{{ route('admin.cafe-menus.index') }}" class="flex flex-col sm:flex-row gap-3 flex-1">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari menu..."
                    class="block w-full pl-9 pr-3 py-2 bg-white border border-gray-300 rounded-sm text-sm text-gray-900 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 focus:outline-none">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <select name="category"
                class="block px-3 py-2 bg-white border border-gray-300 rounded-sm text-sm text-gray-900 focus:border-gray-900 focus:ring-1 focus:ring-gray-900 focus:outline-none">
                <option value="">Semua Kategori</option>
                <option value="coffee" {{ request('category') == 'coffee' ? 'selected' : '' }}>Coffee</option>
                <option value="non-coffee" {{ request('category') == 'non-coffee' ? 'selected' : '' }}>Non-Coffee</option>
                <option value="food" {{ request('category') == 'food' ? 'selected' : '' }}>Makanan</option>
                <option value="snack" {{ request('category') == 'snack' ? 'selected' : '' }}>Snack</option>
            </select>
            <button type="submit"
                class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded-sm text-sm border border-gray-300 transition">
                Filter
            </button>
        </form>
    </div>

    <div class="bg-white rounded-sm overflow-x-auto border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider w-16">No</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider w-24">Gambar</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama Menu</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kategori</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Harga</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Best Seller</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($menus as $index => $menu)
                    <tr class="hover:bg-gray-50/70 transition-colors">
                        <td class="px-5 py-3 whitespace-nowrap font-mono text-xs font-semibold text-gray-700">{{ $menus->firstItem() + $index }}</td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <div class="h-14 w-14 overflow-hidden bg-gray-50 border border-gray-200 rounded-sm flex items-center justify-center">
                                @if ($menu->image)
                                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                                    </svg>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap font-medium text-gray-900">{{ $menu->name }}</td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-sm
                                @if($menu->category == 'coffee') bg-amber-100 text-amber-800
                                @elseif($menu->category == 'non-coffee') bg-blue-100 text-blue-800
                                @elseif($menu->category == 'food') bg-green-100 text-green-800
                                @else bg-purple-100 text-purple-800
                                @endif">
                                {{ $menu->category_label }}
                            </span>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap text-gray-700 font-mono text-xs">{{ $menu->formatted_price }}</td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            @if ($menu->is_best_seller)
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-sm bg-amber-100 text-amber-800">⭐ Ya</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-sm bg-gray-100 text-gray-500">Tidak</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap">
                            @if ($menu->is_active)
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-sm bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-sm bg-gray-100 text-gray-600">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-1.5">
                                <a href="{{ route('admin.cafe-menus.edit', $menu) }}"
                                    class="px-2.5 py-1.5 flex items-center space-x-1 bg-gray-100 text-gray-800 rounded-sm hover:bg-gray-200 text-xs font-medium transition"
                                    title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.8" stroke="currentColor" class="size-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('admin.cafe-menus.destroy', $menu) }}" method="POST"
                                    class="inline-block"
                                    onsubmit="showConfirmation(event,'Hapus data?','Anda yakin ingin menghapus menu {{ $menu->name }}?', 'Hapus')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-2.5 py-1.5 bg-white border border-gray-200 text-red-600 rounded-sm flex items-center space-x-1 hover:bg-red-50 text-xs font-medium transition"
                                        title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-6 text-center text-xs text-gray-500">Belum ada data menu cafe.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $menus->links() }}
    </div>
@endsection
