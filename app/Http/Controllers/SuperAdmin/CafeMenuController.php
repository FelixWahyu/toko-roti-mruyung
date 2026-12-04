<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\CafeMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CafeMenuController extends Controller
{
    public function index(Request $request)
    {
        $query = CafeMenu::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $menus = $query->orderBy('order')->latest()->paginate(10)->withQueryString();

        return view('superadmin.cafe-menus.menu-page', compact('menus'));
    }

    public function create()
    {
        return view('superadmin.cafe-menus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:coffee,non-coffee,food,snack',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_best_seller' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cafe-menus', 'public');
        }

        CafeMenu::create([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_active' => $request->boolean('is_active'),
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.cafe-menus.index')->with('success', 'Menu cafe berhasil ditambahkan.');
    }

    public function edit(CafeMenu $cafeMenu)
    {
        return view('superadmin.cafe-menus.edit', compact('cafeMenu'));
    }

    public function update(Request $request, CafeMenu $cafeMenu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:coffee,non-coffee,food,snack',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_best_seller' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $request->except('image');
        $data['is_best_seller'] = $request->boolean('is_best_seller');
        $data['is_active'] = $request->boolean('is_active');
        $data['order'] = $request->order ?? 0;

        if ($request->hasFile('image')) {
            if ($cafeMenu->image && !str_starts_with($cafeMenu->image, 'images/')) {
                Storage::disk('public')->delete($cafeMenu->image);
            }
            $data['image'] = $request->file('image')->store('cafe-menus', 'public');
        }

        $cafeMenu->update($data);

        return redirect()->route('admin.cafe-menus.index')->with('success', 'Menu cafe berhasil diperbarui.');
    }

    public function destroy(CafeMenu $cafeMenu)
    {
        if ($cafeMenu->image && !str_starts_with($cafeMenu->image, 'images/')) {
            Storage::disk('public')->delete($cafeMenu->image);
        }
        $cafeMenu->delete();

        return back()->with('success', 'Menu cafe berhasil dihapus.');
    }
}
