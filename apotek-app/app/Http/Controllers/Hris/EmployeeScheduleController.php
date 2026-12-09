<?php

namespace App\Http\Controllers\Hris;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Shift;
use App\Models\EmployeeSchedule;
use Illuminate\Http\Request;

class EmployeeScheduleController extends Controller
{
    public function index()
    {
        $schedules = EmployeeSchedule::with(['employee', 'shift'])->latest('schedule_date')->get();
        return view('hris.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $employees = Employee::all();
        $shifts = Shift::all();
        return view('hris.schedules.create', compact('employees', 'shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'shift_id' => 'required|exists:shifts,id',
            'schedule_date' => 'required|date',
        ]);

        EmployeeSchedule::create($request->all());

        return redirect()->route('hris.schedules.index')->with('success', 'Jadwal shift karyawan berhasil ditambahkan.');
    }

    public function destroy(EmployeeSchedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('hris.schedules.index')->with('success', 'Jadwal shift berhasil dihapus.');
    }
}
