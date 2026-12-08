<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\ProductionLine;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index()
    {
        $machines = Machine::with('productionLine')->latest()->paginate(10);
        $lines = ProductionLine::where('is_active', true)->get();
        return view('master.machines', compact('machines', 'lines'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'production_line_id' => 'required|exists:production_lines,id',
            'code' => 'required|string|max:30|unique:machines,code',
            'name' => 'required|string|max:120',
            'status' => 'required|in:running,maintenance,idle',
            'description' => 'nullable|string',
        ]);
        Machine::create($data);
        return back()->with('success', 'Data mesin berhasil ditambahkan.');
    }

    public function update(Request $request, Machine $machine)
    {
        $data = $request->validate([
            'production_line_id' => 'required|exists:production_lines,id',
            'code' => 'required|string|max:30|unique:machines,code,' . $machine->id,
            'name' => 'required|string|max:120',
            'status' => 'required|in:running,maintenance,idle',
            'description' => 'nullable|string',
        ]);
        $machine->update($data);
        return back()->with('success', 'Data mesin berhasil diperbarui.');
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();
        return back()->with('success', 'Data mesin berhasil dihapus.');
    }
}
