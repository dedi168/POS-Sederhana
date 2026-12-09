<?php

namespace App\Http\Controllers\Hris;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::latest()->get();
        return view('hris.shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('hris.shifts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        Shift::create($request->all());

        return redirect()->route('hris.shifts.index')->with('success', 'Data shift kerja berhasil ditambahkan.');
    }

    public function edit(Shift $shift)
    {
        return view('hris.shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        $shift->update($request->all());

        return redirect()->route('hris.shifts.index')->with('success', 'Data shift kerja berhasil diperbarui.');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return redirect()->route('hris.shifts.index')->with('success', 'Data shift kerja berhasil dihapus.');
    }
}
