<?php

namespace App\Http\Controllers;
use App\Models\Doctors;

use Illuminate\Http\Request;

class DoctorsController extends Controller
{
    public function index()
    {
        $doctors = Doctors::all();
        return view('dashboard', compact('doctors'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $validateddata = $request ->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
        ]);

        Doctors::create($validateddata);
        return redirect()->route('dashboard')->with('success', 'Doctor created successfully.');
    }

    public function destroy($id)
    {
        $doctor = Doctors::findorFail($id);
        $doctor->delete();
        return redirect()->route('dashboard')->with('success', 'Doctor deleted successfully.');
    }

    public function edit($id)
    {
        $doctors = Doctors::findorFail($id);
        return view('edit', compact('doctors'));
    }

    public function update(Request $request, $id){
       $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'specialization' => 'required|string|max:255',
       ]); 

       $doctors = Doctors::findOrFail($id);
         $doctors->update($validatedData);
            return redirect()->route('dashboard')->with('success', 'Doctor updated successfully.');



    }
}
