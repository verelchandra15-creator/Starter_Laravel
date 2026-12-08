<?php

namespace App\Http\Controllers;

use App\Models\ProductionLine;
use Illuminate\Http\Request;

class ProductionLineController extends Controller
{
    private array $messages = [
        'code.required' => 'Kode lini produksi wajib diisi.',
        'code.max' => 'Kode lini maksimal 20 karakter.',
        'code.unique' => 'Kode lini sudah digunakan, silakan pakai kode lain.',
        'name.required' => 'Nama lini produksi wajib diisi.',
        'name.max' => 'Nama lini maksimal 100 karakter.',
    ];

    public function index()
    {
        $lines = ProductionLine::latest()->paginate(10);
        return view('master.production-lines', compact('lines'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:production_lines,code',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ], $this->messages);
        $data['is_active'] = $request->has('is_active');
        ProductionLine::create($data);
        return back()->with('success', 'Lini produksi berhasil ditambahkan.');
    }

    public function update(Request $request, ProductionLine $productionLine)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:production_lines,code,' . $productionLine->id,
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ], $this->messages);
        $data['is_active'] = $request->has('is_active');
        $productionLine->update($data);
        return back()->with('success', 'Lini produksi berhasil diperbarui.');
    }

    public function destroy(ProductionLine $productionLine)
    {
        $productionLine->delete();
        return back()->with('success', 'Lini produksi berhasil dihapus.');
    }
}
