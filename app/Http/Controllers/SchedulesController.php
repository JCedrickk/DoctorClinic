<?php

namespace App\Http\Controllers;
use App\Models\Schedules;
use App\Models\Doctors;

use Illuminate\Contracts\Support\ValidatedData;
use Illuminate\Http\Request;    

class SchedulesController extends Controller
{
    public function index()
    {
        
        
    }

    public function create()
    {

        $doctors = Doctors::all();
        return view('createSchedule', compact('doctors'));

    }

    public function store(Request $request){

        $validatedDatas = $request ->validate([
           'name' => 'required|string|max:225',
            'doctor_id' => 'required|integer',
            'description' => 'required|string|max:225',
            'start_time' => 'required',
            'end_time' => 'required',

        ]);

        Schedules::create($validatedDatas);
        return redirect()->route('dashboard')->with('success', 'Success');

    }
}