<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'job_title' => 'required',
            'resume' => 'required|file|mimes:pdf,doc,docx'
        ]);

        $path = $request->file('resume')->store('resumes', 'public');

        JobApplication::create([
            'job_title' => $request->job_title,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'resume' => $path
        ]);

        return back()->with('success', 'Application submitted successfully!');
    }
}