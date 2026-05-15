<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::orderBy('category')->orderBy('name')->get();

        return view('admin.menu.index', compact('menuItems'));
    }

    public function create()
    {
        return view('admin.menu.form', [
            'menuItem' => new MenuItem(),
            'title' => 'Tambah Menu',
        ]);
    }

    protected function uploadImage(Request $request, ?MenuItem $menu = null): ?string
    {
        if (! $request->hasFile('image')) {
            return $menu?->image_path;
        }

        $file = $request->file('image');
        $directory = public_path('uploads/menu_items');

        if (! file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = time() . '-' . preg_replace('/[^A-Za-z0-9\-\.]/', '', $file->getClientOriginalName());
        $path = 'uploads/menu_items/' . $filename;
        $file->move($directory, $filename);

        if ($menu && $menu->image_path && file_exists(public_path($menu->image_path))) {
            @unlink(public_path($menu->image_path));
        }

        return $path;
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:65000',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|in:food,drink',
            'active' => 'nullable|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $attributes['active'] = $request->boolean('active');
        $attributes['image_path'] = $this->uploadImage($request);

        MenuItem::create($attributes);

        return redirect()->route('admin.menu.index')->with('success', 'Menu baru berhasil disimpan.');
    }

    public function edit(MenuItem $menu)
    {
        return view('admin.menu.form', [
            'menuItem' => $menu,
            'title' => 'Edit Menu',
        ]);
    }

    public function update(Request $request, MenuItem $menu)
    {
        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:65000',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|in:food,drink',
            'active' => 'nullable|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        $attributes['active'] = $request->boolean('active');
        $attributes['image_path'] = $this->uploadImage($request, $menu);

        $menu->update($attributes);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(MenuItem $menu)
    {
        if ($menu->image_path && file_exists(public_path($menu->image_path))) {
            @unlink(public_path($menu->image_path));
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }
}
