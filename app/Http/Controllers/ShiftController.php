<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    private array $messages = [
        'name.required' => 'Nama shift wajib diisi.',
        'name.max' => 'Nama shift maksimal 50 karakter.',
        'start_time.required' => 'Jam mulai shift wajib diisi.',
        'end_time.required' => 'Jam selesai shift wajib diisi.',
    ];

    public function index()
    {
        $shifts = Shift::orderBy('start_time')->get();
        return view('master.shifts', compact('shifts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'start_time' => 'required',
            'end_time' => 'required',
        ], $this->messages);
        Shift::create($data);
        return back()->with('success', 'Shift berhasil ditambahkan.');
    }

    public function update(Request $request, Shift $shift)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'start_time' => 'required',
            'end_time' => 'required',
        ], $this->messages);
        $shift->update($data);
        return back()->with('success', 'Shift berhasil diperbarui.');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return back()->with('success', 'Shift berhasil dihapus.');
    }
}
