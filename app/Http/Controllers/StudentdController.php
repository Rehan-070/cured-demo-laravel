<?php

namespace App\Http\Controllers;

use App\Models\studentd;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Studentd as ModelsStudentd;

class StudentdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index()
    {
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $dep=Department::all();
       return view('studentd',compact('dep'));
    }
    public function sd_table(){
        $sd=Studentd::all();
        return view('sd_table',compact('sd'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student = new Studentd();
        
        $student->first_name = $request->first_name;
        $student->last_name = $request->last_name;
        $student->mobile = $request->mobile;
        $student->dep = $request->dep;
        $student->save();
        return redirect()->route('create')->with("success","Data Display");
    }

    /**
     * Display the specified resource.
     */
    public function show(studentd $studentd)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(studentd $studentd)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, studentd $studentd)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $var=Studentd::find($id);
        $var->delete();
        return redirect()->route('sd_table')->with('Done');
    }
}
