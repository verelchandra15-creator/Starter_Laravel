<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Product;
use App\Models\ProductionLine;
use App\Models\ProductionPlan;
use App\Models\Shift;
use Illuminate\Http\Request;

class ProductionPlanController extends Controller
{
    private array $messages = [
        'plan_date.required' => 'Tanggal target wajib diisi.',
        'plan_date.date' => 'Format tanggal tidak valid.',
        'production_line_id.required' => 'Lini produksi wajib dipilih.',
        'product_id.required' => 'Produk wajib dipilih.',
        'shift_id.required' => 'Shift kerja wajib dipilih.',
        'target_qty.required' => 'Jumlah target produksi wajib diisi.',
        'target_qty.integer' => 'Target produksi harus berupa angka bulat.',
        'target_qty.min' => 'Target produksi minimal 1 unit.',
    ];

    public function index(Request $request)
    {
        $query = ProductionPlan::with(['productionLine', 'machine', 'product', 'shift', 'outputs']);
        if ($request->filled('date')) {
            $query->whereDate('plan_date', $request->date);
        }
        $plans = $query->latest('plan_date')->paginate(12);

        $lines = ProductionLine::where('is_active', true)->get();
        $machines = Machine::all();
        $products = Product::all();
        $shifts = Shift::all();

        return view('production.plans', compact('plans', 'lines', 'machines', 'products', 'shifts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plan_date' => 'required|date',
            'production_line_id' => 'required|exists:production_lines,id',
            'machine_id' => 'nullable|exists:machines,id',
            'product_id' => 'required|exists:products,id',
            'shift_id' => 'required|exists:shifts,id',
            'target_qty' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ], $this->messages);
        ProductionPlan::create($data);
        return back()->with('success', 'Target produksi berhasil disimpan.');
    }

    public function update(Request $request, ProductionPlan $productionPlan)
    {
        $data = $request->validate([
            'plan_date' => 'required|date',
            'production_line_id' => 'required|exists:production_lines,id',
            'machine_id' => 'nullable|exists:machines,id',
            'product_id' => 'required|exists:products,id',
            'shift_id' => 'required|exists:shifts,id',
            'target_qty' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ], $this->messages);
        $productionPlan->update($data);
        return back()->with('success', 'Target produksi berhasil diperbarui.');
    }

    public function destroy(ProductionPlan $productionPlan)
    {
        $productionPlan->delete();
        return back()->with('success', 'Target produksi berhasil dihapus.');
    }
}
