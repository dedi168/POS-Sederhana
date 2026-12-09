<?php

namespace App\Http\Controllers\Hris;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('employee')->latest('attendance_date')->get();
        return view('hris.attendances.index', compact('attendances'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('hris.attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin,Alpa',
            'clock_in' => 'nullable',
            'clock_out' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);

        $data = $request->all();

        // Handle Upload Foto Selfie
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('storage/attendances'), $filename);
            $data['photo'] = 'storage/attendances/' . $filename;
        }

        Attendance::create($data);

        return redirect()->route('hris.attendances.index')->with('success', 'Absensi dengan foto dan lokasi berhasil dicatat.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('hris.attendances.index')->with('success', 'Data absensi berhasil dihapus.');
    }
}
