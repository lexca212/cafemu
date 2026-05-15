<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CafeTableController extends Controller
{
    public function index()
    {
        $tables = CafeTable::orderBy('name')->get();

        return view('admin.table.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.table.form', [
            'table' => new CafeTable(),
            'title' => 'Tambah Meja',
        ]);
    }

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:100|unique:cafe_tables,code',
        ]);

        if (empty($attributes['code'])) {
            $attributes['code'] = Str::slug($attributes['name']) ?: Str::random(8);
        }

        CafeTable::create($attributes);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(CafeTable $table)
    {
        return view('admin.table.form', [
            'table' => $table,
            'title' => 'Edit Meja',
        ]);
    }

    public function update(Request $request, CafeTable $table)
    {
        $attributes = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:100|unique:cafe_tables,code,' . $table->id,
        ]);

        $table->update($attributes);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(CafeTable $table)
    {
        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil dihapus.');
    }
}
