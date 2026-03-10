<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\Pdf;
use App\Models\Gallery;
use App\Models\Admission;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'notices'   => Notice::latest()->get(),
            'pdfs'      => Pdf::latest()->get(),
            'gallery'   => Gallery::latest()->get(),
            'admissions'=> Admission::latest()->get(),
        ]);
    }
}
