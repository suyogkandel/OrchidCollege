<?php

namespace App\Http\Controllers;

use App\Models\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    public function index()
    {
        return view('admin.pdfs.index', [
            'pdfs' => Pdf::latest()->get()
        ]);
    }

    public function create()
    {
        return view('admin.pdfs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file' => 'required|mimes:pdf|max:5000'
        ]);

        $path = $request->file('file')->store('pdfs', 'public');

        Pdf::create([
            'title' => $request->title,
            'file_path' => $path
        ]);

        return redirect()->route('pdfs.index')->with('success', 'PDF uploaded successfully!');
    }

    public function edit($id)
    {
        return view('admin.pdfs.edit', [
            'pdf' => Pdf::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $pdf = Pdf::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'file' => 'nullable|mimes:pdf|max:5000'
        ]);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($pdf->file_path);
            $pdf->file_path = $request->file('file')->store('pdfs', 'public');
        }

        $pdf->title = $request->title;
        $pdf->save();

        return redirect()->route('pdfs.index')->with('success', 'PDF updated successfully!');
    }

    public function destroy($id)
    {
        $pdf = Pdf::findOrFail($id);
        Storage::disk('public')->delete($pdf->file_path);
        $pdf->delete();

        return back()->with('success', 'PDF deleted!');
    }
}
