<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $category = $request->string('category')->toString();

        $menus = Menu::query()
            ->active()
            ->category($category !== '' ? $category : null)
            ->latest()
            ->get();

        return response()->json([
            'data' => $menus->map(fn (Menu $menu) => [
                'id' => $menu->id,
                'name' => $menu->name,
                'category' => $menu->category,
                'slug' => $menu->slug,
                'description' => $menu->description,
                'price' => (float) $menu->price,
                'image_url' => $menu->image_url,
                'temp_option' => $menu->temp_option,
                'size_option' => $menu->size_option,
                'spice_level' => $menu->spice_level,
                'is_active' => (bool) $menu->is_active,
            ]),
        ]);
    }

    public function show(Menu $menu): JsonResponse
    {
        abort_unless($menu->is_active, 404);

        return response()->json([
            'data' => [
                'id' => $menu->id,
                'name' => $menu->name,
                'category' => $menu->category,
                'slug' => $menu->slug,
                'description' => $menu->description,
                'price' => (float) $menu->price,
                'image_url' => $menu->image_url,
                'temp_option' => $menu->temp_option,
                'size_option' => $menu->size_option,
                'spice_level' => $menu->spice_level,
                'is_active' => (bool) $menu->is_active,
            ],
        ]);
    }
}