<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;
use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCategoryTableController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();

        $catQuery = MenuCategory::query()->orderBy('id');
        $tableQuery = CafeTable::query()->orderBy('id');

        if ($search !== '') {
            $catQuery->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
            $tableQuery->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        $categories = $catQuery->get();
        $tables = $tableQuery->get();

        // Hitung jumlah menu per kategori dari tabel menu
        $menuCounts = Menu::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $editType = $request->string('edit_type')->toString(); // 'category' atau 'table'
        $editId = $request->integer('edit_id');
        $editingItem = null;

        if ($editType === 'category' && $editId) {
            $editingItem = MenuCategory::find($editId);
        } elseif ($editType === 'table' && $editId) {
            $editingItem = CafeTable::find($editId);
        }

        return view('admin.categories_tables.index', [
            'categories' => $categories,
            'tables' => $tables,
            'menuCounts' => $menuCounts,
            'search' => $search,
            'editType' => $editType ?: 'category',
            'editingItem' => $editingItem,
        ]);
    }

    public function store(Request $request)
    {
        $dataType = $request->input('data_type', 'category');

        if ($dataType === 'table') {
            $validated = $request->validate([
                'code' => ['required', 'string', 'max:50', 'unique:cafe_tables,code'],
                'name' => ['required', 'string', 'max:150'],
                'type' => ['nullable', 'string', 'max:100'],
                'status' => ['required', 'string', 'max:30'],
            ]);

            CafeTable::create([
                'code' => strtoupper($validated['code']),
                'name' => $validated['name'],
                'type' => $validated['type'] ?: 'Dine-In',
                'status' => $validated['status'],
            ]);

            return redirect()->route('admin.categories_tables.index')->with('success', 'Meja / layanan berhasil ditambahkan.');
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:menu_categories,code'],
            'name' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string', 'max:30'],
        ]);

        MenuCategory::create([
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.categories_tables.index')->with('success', 'Kategori menu berhasil ditambahkan.');
    }

    public function update(Request $request, string $type, int $id)
    {
        if ($type === 'table') {
            $item = CafeTable::findOrFail($id);
            $validated = $request->validate([
                'code' => ['required', 'string', 'max:50', Rule::unique('cafe_tables', 'code')->ignore($item->id)],
                'name' => ['required', 'string', 'max:150'],
                'type' => ['nullable', 'string', 'max:100'],
                'status' => ['required', 'string', 'max:30'],
            ]);

            $item->update([
                'code' => strtoupper($validated['code']),
                'name' => $validated['name'],
                'type' => $validated['type'] ?: 'Dine-In',
                'status' => $validated['status'],
            ]);

            return redirect()->route('admin.categories_tables.index')->with('success', 'Data meja / layanan berhasil diperbarui.');
        }

        $item = MenuCategory::findOrFail($id);
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('menu_categories', 'code')->ignore($item->id)],
            'name' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string', 'max:30'],
        ]);

        $item->update([
            'code' => strtoupper($validated['code']),
            'name' => $validated['name'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.categories_tables.index')->with('success', 'Kategori menu berhasil diperbarui.');
    }

    public function destroy(string $type, int $id)
    {
        if ($type === 'table') {
            CafeTable::findOrFail($id)->delete();
            return redirect()->route('admin.categories_tables.index')->with('success', 'Meja / layanan berhasil dihapus.');
        }

        MenuCategory::findOrFail($id)->delete();
        return redirect()->route('admin.categories_tables.index')->with('success', 'Kategori menu berhasil dihapus.');
    }
}