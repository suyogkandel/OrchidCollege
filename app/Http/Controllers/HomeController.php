<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\Gallery;
use App\Models\Pdf;

class HomeController extends Controller
{
    public function index()
    {
        return view('frontend.home', [
            'latestNotices' => Notice::latest()->take(5)->get(),
            'galleryImages' => Gallery::latest()->take(8)->get(),
            'pdfs' => Pdf::latest()->take(5)->get(),
        ]);
    }

    public function notices()
{
    return view('frontend.notices', [
        'notices' => Notice::latest()->get()
    ]);
}

public function gallery()
{
    $images = Gallery::latest()->get(); // Get all gallery images, newest first
    return view('frontend.gallery', compact('images'));
}

public function pdfs()
{
    $pdfs = Pdf::latest()->get(); // Get all PDFs, newest first
    return view('frontend.pdfs', compact('pdfs'));
}

}
