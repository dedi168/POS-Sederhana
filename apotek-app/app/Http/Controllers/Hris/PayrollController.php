<?php

namespace App\Http\Controllers\Hris;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->get();
        return view('hris.payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('hris.payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|string',
            'year' => 'required|numeric',
            'basic_salary' => 'required|numeric',
            'allowance' => 'nullable|numeric',
            'deduction' => 'nullable|numeric',
            'status' => 'required|in:Pending,Paid',
        ]);

        $basic = $request->basic_salary;
        $allowance = $request->allowance ?? 0;
        $deduction = $request->deduction ?? 0;

        // Hitung Gaji Bersih
        $net_salary = ($basic + $allowance) - $deduction;

        $data = $request->all();
        $data['net_salary'] = $net_salary;

        Payroll::create($data);

        return redirect()->route('hris.payrolls.index')->with('success', 'Data penggajian berhasil dibuat.');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();
        return redirect()->route('hris.payrolls.index')->with('success', 'Data penggajian berhasil dihapus.');
    }
}