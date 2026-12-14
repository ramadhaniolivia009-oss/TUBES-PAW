<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    private array $categories = Menu::CATEGORIES;

    public function index(Request $request)
    {
        $mode = in_array($request->string('mode')->toString(), ['dine-in', 'delivery'], true)
            ? $request->string('mode')->toString()
            : 'dine-in';

        $selectedCategory = $request->string('category')->toString() ?: 'Semua';
        $search = $request->string('search')->toString();
        $location = $request->string('location')->toString() ?: 'Purwokerto Selatan';

        $query = Menu::query()->where('is_active', true);

        if ($selectedCategory !== 'Semua' && in_array($selectedCategory, $this->categories, true)) {
            $query->where('category', $selectedCategory);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $menus = $query->orderBy('id')->paginate(12)->withQueryString();

        return view('menus.index', [
            'menus' => $menus,
            'categories' => $this->categories,
            'mode' => $mode,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'location' => $location,
        ]);
    }

    public function show(Menu $menu)
    {
        return view('menus.show', compact('menu'));
    }

    public function adminIndex(Request $request)
    {
        $mode = in_array($request->string('mode')->toString(), ['dine-in', 'delivery'], true)
            ? $request->string('mode')->toString()
            : 'dine-in';

        $selectedCategory = $request->string('category')->toString() ?: 'Semua';
        $search = $request->string('search')->toString();

        $allMenus = Menu::query()->orderBy('id')->get();
        $categoryCounts = collect($this->categories)->mapWithKeys(function ($category) use ($allMenus) {
            return [$category => $allMenus->where('category', $category)->count()];
        });
        $totalAllCount = $allMenus->count();

        $query = Menu::query();

        if ($selectedCategory !== 'Semua' && in_array($selectedCategory, $this->categories, true)) {
            $query->where('category', $selectedCategory);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $menus = $query->orderBy('id')->paginate(12)->withQueryString();

        $editingMenu = null;
        if ($request->filled('edit')) {
            $editingMenu = Menu::find($request->integer('edit'));
        }

        return view('menus.admin.index', [
            'menus' => $menus,
            'categories' => $this->categories,
            'categoryCounts' => $categoryCounts,
            'totalAllCount' => $totalAllCount,
            'mode' => $mode,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'editingMenu' => $editingMenu,
        ]);
    }

    public function create()
    {
        return view('menus.admin.create', [
            'categories' => $this->categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => ['nullable', 'string', 'max:50', 'unique:menu,sku'],
            'name' => ['required', 'string', 'max:150', 'unique:menu,name'],
            'category' => ['required', 'string', Rule::in($this->categories)],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'temp_option' => ['nullable', 'string', 'max:50'],
            'size_option' => ['nullable', 'string', 'max:50'],
            'spice_level' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $imagePath = 'images/' . $filename;
        }

        Menu::create([
            'sku' => $validated['sku'] ?? strtoupper(Str::random(4)) . '-' . rand(100, 999),
            'name' => $validated['name'],
            'category' => $validated['category'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'] ?? 0,
            'image' => $imagePath,
            'temp_option' => $validated['temp_option'] ?? null,
            'size_option' => $validated['size_option'] ?? null,
            'spice_level' => $validated['spice_level'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('menus.admin.edit', [
            'menu' => $menu,
            'categories' => $this->categories,
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'sku' => ['nullable', 'string', 'max:50', Rule::unique('menu', 'sku')->ignore($menu->id)],
            'name' => ['required', 'string', 'max:150', Rule::unique('menu', 'name')->ignore($menu->id)],
            'category' => ['required', 'string', Rule::in($this->categories)],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'temp_option' => ['nullable', 'string', 'max:50'],
            'size_option' => ['nullable', 'string', 'max:50'],
            'spice_level' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $menu->image;
        if ($request->hasFile('image')) {
            if ($menu->image && File::exists(public_path($menu->image))) {
                File::delete(public_path($menu->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $imagePath = 'images/' . $filename;
        }

        $menu->update([
            'sku' => $validated['sku'] ?? $menu->sku,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'] ?? ($menu->stock ?? 0),
            'image' => $imagePath,
            'temp_option' => $validated['temp_option'] ?? null,
            'size_option' => $validated['size_option'] ?? null,
            'spice_level' => $validated['spice_level'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image && File::exists(public_path($menu->image))) {
            File::delete(public_path($menu->image));
        }

        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }
}