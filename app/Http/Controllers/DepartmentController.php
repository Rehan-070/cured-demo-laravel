<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function d_table()
    {
        $dep = Department::all();
        return view('d_table', compact('dep'));
    }



    public function d_new()
    {
        return view('d_new');
    }

    public function d_store(Request $request)
    {
        $request->validate([
            'department' => 'required|string|max:255'
        ]);

        $dep = new Department();
        $dep->department = $request->department;
        $dep->save();

        return redirect()->route('d_table')->with('success', 'Department added successfully.');
    }

    // ✅ New Edit Method
    public function edit($id)
    {
        $dep = Department::findOrFail($id);
        return view('d_update', compact('dep'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'department' => 'required|string|max:255'
        ]);

        $dep = Department::findOrFail($id);
        $dep->department = $request->department;
        $dep->save();

        // ✅ Redirect back to department table instead of d_update
        return redirect()->route('d_table')->with('success', 'Department updated successfully.');
    }

    public function destroy($id)
    {
        $dep = Department::findOrFail($id);
        $dep->delete();

        return redirect()->route('d_table')->with('success', 'Department deleted successfully.');
    }
}
