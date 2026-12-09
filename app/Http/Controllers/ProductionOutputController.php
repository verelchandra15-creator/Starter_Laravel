<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Product;
use App\Models\ProductionLine;
use App\Models\ProductionOutput;
use App\Models\ProductionPlan;
use App\Models\Shift;
use Illuminate\Http\Request;

class ProductionOutputController extends Controller
{
    private array $messages = [
        'output_date.required' => 'Tanggal hasil produksi wajib diisi.',
        'production_line_id.required' => 'Lini produksi wajib dipilih.',
        'product_id.required' => 'Produk wajib dipilih.',
        'shift_id.required' => 'Shift kerja wajib dipilih.',
        'actual_qty.required' => 'Jumlah hasil aktual wajib diisi.',
        'actual_qty.integer' => 'Hasil aktual harus berupa angka.',
        'actual_qty.min' => 'Hasil aktual tidak boleh kurang dari 0.',
        'reject_qty.required' => 'Jumlah reject wajib diisi.',
        'reject_qty.integer' => 'Jumlah reject harus berupa angka.',
        'reject_qty.min' => 'Jumlah reject tidak boleh kurang dari 0.',
    ];

    public function index(Request $request)
    {
        $query = ProductionOutput::with(['productionLine', 'machine', 'product', 'shift', 'productionPlan']);
        if ($request->filled('date')) {
            $query->whereDate('output_date', $request->date);
        }
        $outputs = $query->latest('output_date')->latest('id')->paginate(12);

        $plans = ProductionPlan::with(['productionLine', 'product', 'shift'])
            ->latest('plan_date')
            ->take(30)
            ->get();
        $lines = ProductionLine::where('is_active', true)->get();
        $machines = Machine::all();
        $products = Product::all();
        $shifts = Shift::all();

        return view('production.outputs', compact('outputs', 'plans', 'lines', 'machines', 'products', 'shifts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'production_plan_id' => 'nullable|exists:production_plans,id',
            'output_date' => 'required|date',
            'production_line_id' => 'required|exists:production_lines,id',
            'machine_id' => 'nullable|exists:machines,id',
            'product_id' => 'required|exists:products,id',
            'shift_id' => 'required|exists:shifts,id',
            'actual_qty' => 'required|integer|min:0',
            'reject_qty' => 'required|integer|min:0',
            'operator_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ], $this->messages);

        ProductionOutput::create($data);
        return back()->with('success', 'Hasil produksi per shift berhasil dicatat.');
    }

    public function update(Request $request, ProductionOutput $productionOutput)
    {
        $data = $request->validate([
            'production_plan_id' => 'nullable|exists:production_plans,id',
            'output_date' => 'required|date',
            'production_line_id' => 'required|exists:production_lines,id',
            'machine_id' => 'nullable|exists:machines,id',
            'product_id' => 'required|exists:products,id',
            'shift_id' => 'required|exists:shifts,id',
            'actual_qty' => 'required|integer|min:0',
            'reject_qty' => 'required|integer|min:0',
            'operator_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ], $this->messages);

        $productionOutput->update($data);
        return back()->with('success', 'Hasil produksi berhasil diperbarui.');
    }

    public function destroy(ProductionOutput $productionOutput)
    {
        $productionOutput->delete();
        return back()->with('success', 'Data hasil produksi berhasil dihapus.');
    }
}
