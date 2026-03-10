<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;

class AdmissionController extends Controller
{
    // Show all submissions to admin
    public function index()
    {
        return view('admin.admissions.index', [
            'admissions' => Admission::latest()->get()
        ]);
    }

    // Delete a submission
    public function destroy($id)
    {
        Admission::findOrFail($id)->delete();
        return back()->with('success', 'Admission deleted!');
    }
}
