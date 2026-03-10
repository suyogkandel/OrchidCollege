<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    public function index()
    {
        return view('admin.admissions.index', [
            'admissions' => Admission::latest()->get()
        ]);
    }

    public function destroy($id)
    {
        Admission::findOrFail($id)->delete();
        return back()->with('success', 'Admission deleted!');
    }
}
