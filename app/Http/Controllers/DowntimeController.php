<?php

namespace App\Http\Controllers;

use App\Models\Downtime;
use App\Models\Machine;
use App\Models\ProductionLine;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DowntimeController extends Controller
{
    private array $messages = [
        'downtime_date.required' => 'Tanggal downtime wajib diisi.',
        'production_line_id.required' => 'Lini produksi wajib dipilih.',
        'machine_id.required' => 'Mesin wajib dipilih.',
        'shift_id.required' => 'Shift kerja wajib dipilih.',
        'start_time.required' => 'Jam mulai downtime wajib diisi.',
        'end_time.required' => 'Jam selesai downtime wajib diisi.',
        'category.required' => 'Kategori downtime wajib dipilih.',
        'reason.required' => 'Penyebab atau alasan downtime wajib diisi.',
    ];

    public function index(Request $request)
    {
        $query = Downtime::with(['productionLine', 'machine', 'shift']);
        if ($request->filled('date')) {
            $query->whereDate('downtime_date', $request->date);
        }
        $downtimes = $query->latest('downtime_date')->latest('id')->paginate(12);

        $lines = ProductionLine::where('is_active', true)->get();
        $machines = Machine::all();
        $shifts = Shift::all();

        return view('production.downtimes', compact('downtimes', 'lines', 'machines', 'shifts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'downtime_date' => 'required|date',
            'production_line_id' => 'required|exists:production_lines,id',
            'machine_id' => 'required|exists:machines,id',
            'shift_id' => 'required|exists:shifts,id',
            'start_time' => 'required',
            'end_time' => 'required',
            'category' => 'required|in:Mekanik,Elektrik,Material,Setup/Changeover,Lainnya',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ], $this->messages);

        $start = Carbon::parse($data['start_time']);
        $end = Carbon::parse($data['end_time']);
        if ($end->lessThan($start)) {
            $end->addDay();
        }
        $data['duration_minutes'] = $start->diffInMinutes($end);

        Downtime::create($data);
        return back()->with('success', 'Catatan downtime mesin berhasil disimpan.');
    }

    public function update(Request $request, Downtime $downtime)
    {
        $data = $request->validate([
            'downtime_date' => 'required|date',
            'production_line_id' => 'required|exists:production_lines,id',
            'machine_id' => 'required|exists:machines,id',
            'shift_id' => 'required|exists:shifts,id',
            'start_time' => 'required',
            'end_time' => 'required',
            'category' => 'required|in:Mekanik,Elektrik,Material,Setup/Changeover,Lainnya',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ], $this->messages);

        $start = Carbon::parse($data['start_time']);
        $end = Carbon::parse($data['end_time']);
        if ($end->lessThan($start)) {
            $end->addDay();
        }
        $data['duration_minutes'] = $start->diffInMinutes($end);

        $downtime->update($data);
        return back()->with('success', 'Catatan downtime berhasil diperbarui.');
    }

    public function destroy(Downtime $downtime)
    {
        $downtime->delete();
        return back()->with('success', 'Catatan downtime berhasil dihapus.');
    }
}
