<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $academics = Academic::all();
        return view('academics.index',compact('academics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('academics.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate(
            [
                'name' => 'required'
            ]
        );
        
        Academic::create($validate);

        return redirect()->route('academics.index')->with('success','Academic year added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Academic $academic)
    {
        return view('academics.show',compact('academic'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Academic $academic)
    {
        return view('academics.edit',compact('academic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Academic $academic)
    {
        $validate = $request->validate([
            'name' => 'required'
        ]);
        
        $academic->update($validate);
        
        return redirect()->route('academics.index')->with('success','Academic year updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Academic $academic)
    {
        $academic->delete();
        return back()->with('success','Academic year deleted successfully!');
    }
}
