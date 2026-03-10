<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admission;

class FrontendAdmissionController extends Controller
{
    // Show the admission form
    public function create()
    {
        return view('frontend.admission');
    }

    // Store the submission
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'class' => 'required|string|max:50',
            'message' => 'nullable|string|max:1000',
        ]);

        Admission::create($validated);

        return redirect()->back()->with('success', 'Your admission request has been submitted successfully!');
    }
}
