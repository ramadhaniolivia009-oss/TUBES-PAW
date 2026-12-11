<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->string('category')->toString() ?: 'Semua';
        $search = $request->string('search')->toString();
        $mode = $request->string('mode')->toString();

        $menus = Menu::query()
            ->active()
            ->category($category)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('menus.index', [
            'menus' => $menus,
            'categories' => Menu::CATEGORIES,
            'selectedCategory' => $category,
            'search' => $search,
            'mode' => in_array($mode, ['dine-in', 'delivery'], true) ? $mode : 'dine-in',
        ]);
    }

    public function adminIndex(Request $request)
    {
        $category = $request->string('category')->toString() ?: 'Semua';
        $search = $request->string('search')->toString();

        $menus = Menu::query()
            ->category($category)
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('menus.admin.index', [
            'menus' => $menus,
            'categories' => Menu::CATEGORIES,
            'selectedCategory' => $category,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('menus.admin.create', [
            'categories' => Menu::CATEGORIES,
            'tempOptions' => Menu::TEMP_OPTIONS,
            'sizeOptions' => Menu::SIZE_OPTIONS,
            'spiceLevels' => Menu::SPICE_LEVELS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:menu,name'],
            'category' => ['required', 'string', Rule::in(Menu::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'gt:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'temp_option' => ['nullable', 'string', Rule::in(Menu::TEMP_OPTIONS)],
            'size_option' => ['nullable', 'string', Rule::in(Menu::SIZE_OPTIONS)],
            'spice_level' => ['nullable', 'string', Rule::in(Menu::SPICE_LEVELS)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        Menu::create($validated);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan ke Mood Station Cafe.');
    }

    public function show(Menu $menu)
    {
        abort_unless($menu->is_active, 404);

        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        return view('menus.admin.edit', [
            'menu' => $menu,
            'categories' => Menu::CATEGORIES,
            'tempOptions' => Menu::TEMP_OPTIONS,
            'sizeOptions' => Menu::SIZE_OPTIONS,
            'spiceLevels' => Menu::SPICE_LEVELS,
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('menu', 'name')->ignore($menu->id)],
            'category' => ['required', 'string', Rule::in(Menu::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'gt:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'temp_option' => ['nullable', 'string', Rule::in(Menu::TEMP_OPTIONS)],
            'size_option' => ['nullable', 'string', Rule::in(Menu::SIZE_OPTIONS)],
            'spice_level' => ['nullable', 'string', Rule::in(Menu::SPICE_LEVELS)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($menu->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . $menu->id;
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->image && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}