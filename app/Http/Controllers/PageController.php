<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the home page.
     */
    public function home()
    {
        return view('pages.home');
    }

    /**
     * Show the about page.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Show the departments page.
     */
    public function departments()
    {
        return view('pages.departments');
    }

    /**
     * Show the faculty page.
     */
    public function faculty()
    {
        return view('pages.faculty');
    }

    /**
     * Show the admission page.
     */
    public function admission()
    {
        return view('pages.admission');
    }

    /**
     * Show the gallery page.
     */
    public function gallery()
    {
        return view('pages.gallery');
    }

    /**
     * Show the contact page.
     */
    public function contact()
    {
        return view('pages.contact');
    }
}
