<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeCreateOrUpdateRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use Exception;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::all();
        $data = EmployeeResource::collection($employees);
        return view('employees.index', ['employees' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return view('employees.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeCreateOrUpdateRequest $request)
    {
        try {
            $validated = $request->validated();
            $employee = Employee::create($validated);
            return redirect()->back()->withMessage(['message' => 'Employee created successfully']);
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to create employee: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee = EmployeeResource::make($employee);
        return redirect()->back()->withMessage(['message' => 'Employee retrieved successfully', 'employee' => $employee]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return view('employees.edit', ['employee' => $employee]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeCreateOrUpdateRequest $request, Employee $employee)
    {
        try {
            $validated = $request->validated();
            $employee->update($validated);
            return redirect()->back()->withMessage(['message' => 'Employee updated successfully']);
        } catch (Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Failed to update employee: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->noContent();
    }
}
