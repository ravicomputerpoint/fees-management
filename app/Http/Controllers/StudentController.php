<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelType;


class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index',compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $academics = Academic::all();
        $grades = Grade::all();
        $latestAcademic = Academic::latest()->first();
        return view('students.create',compact('academics','grades','latestAcademic'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv'
        ]);

        $file = $request->file('excel_file');

        $data = Excel::toArray([], $file, null, \Maatwebsite\Excel\Excel::XLSX);

        $rows = $data[0];

        foreach ($rows as $index => $row) {

            if ($index == 0) continue;

            Student::create([
                'academic_id' => $request->academic_id,
                'grade_id'    => $request->grade_id,
                'roll_no'     => $row[0] ?? null,
                'name'        => $row[1] ?? null,
                'father'      => $row[2] ?? null,
                'mother'      => $row[3] ?? null,
                'mobile'      => $row[4] ?? null,
                'address'     => $row[5] ?? null,
                'is_bus'      => $row[6] ?? 0,
            ]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Students Imported Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
