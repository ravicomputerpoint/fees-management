<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grades = Grade::all();
        return view('grades.index',compact('grades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $academics = Academic::all();
         $latestAcademic = Academic::latest()->first();
        return view('grades.create',compact('academics','latestAcademic'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'academic_id' => 'required',
            'name' => 'required',
            'fees' => 'required',
            'exam_fees' => 'required'
        ]);
        Grade::create($validate);
        return redirect()->route('grades.index')->with('success','Grade Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Grade $grade)
    {
        return view('grades.show',compact('grade'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Grade $grade)
    {
        $academics = Academic::all();
        $latestAcademic = Academic::latest()->first();
        return view('grades.edit',compact('grade','academics','latestAcademic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Grade $grade)
    {
        $validate = $request->validate([
            'academic_id' => 'required',
            'name' => 'required',
            'fees' => 'required',
            'exam_fees' => 'required'
        ]);
        $grade->update($validate);

        return redirect()->route('grades.index')->with('success','Grade Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Grade $grade)
    {
        $grade->delete();
        return back()->with('success','Grade Deleted Successfully');
    }
}
