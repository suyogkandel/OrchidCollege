<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.gallery.index', [
            'images' => Gallery::latest()->get()
        ]);
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|max:5000'
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'title' => $request->title,
            'image_path' => $path
        ]);

        return redirect()->route('gallery.index')
                         ->with('success', 'Image uploaded successfully!');
    }

    public function edit($id)
    {
        return view('admin.gallery.edit', [
            'image' => Gallery::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $image = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|max:5000'
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($image->image_path);
            $image->image_path = $request->file('image')->store('gallery', 'public');
        }

        $image->title = $request->title;
        $image->save();

        return redirect()->route('gallery.index')
                         ->with('success', 'Image updated successfully!');
    }

    public function destroy($id)
    {
        $image = Gallery::findOrFail($id);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image deleted!');
    }
}
