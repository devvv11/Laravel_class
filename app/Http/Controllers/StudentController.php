<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ElectiveChoice; // Import the model

class StudentController extends Controller
{
    //
    public function chooseElective()
    {
        return view('choose_elective');
    }
    public function store(Request $request)
    {
        //dd($request->all());

        // Validate form input
        $validatedData = $request->validate([
            'name' => 'required|string|max:30',
            'email' => 'required|email',
            'enrollment_no' => 'required|string|size:16',
            'elective_subject' => 'required|string|in:Data Science,Cloud Computing,IoT,NLP',
        ]);
        // Store data in database
        $electiveChoice = ElectiveChoice::create($validatedData);

        // Show success message (simulating a save)
        // return back()->with('success', 'Student elective choice received successfully!');
        // Store data in session
        //session(['student' => $validatedData]);
        
        // Redirect with parametersto the show route after DB connect
        return redirect()->route('show', ['id' => $electiveChoice->id]);
        
        // Redirect to the show route
        //return redirect()->route('show');
    }
    public function show($id)
    {
        $student = ElectiveChoice::find($id);

        if (!$student) {
            return redirect()->route('choose_elective')->with('error', 'Student data not found.');
        }

        return view('show', compact('student'));
    }

    // public function show(Request $request)
    // {
    //     $student = session('student');
    //     if(!$student){
    //         return redirect()->route('choose_elective')->with('error', 'Student data not found.');
    //     }
    //     return view('show',compact('student'));
    // }
}
