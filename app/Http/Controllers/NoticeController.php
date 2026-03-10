<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        return view('admin.notices.index', [
            'notices' => Notice::latest()->get()
        ]);
    }

    public function create()
    {
        return view('admin.notices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        Notice::create($request->only('title', 'description'));

        return redirect()->route('notices.index')->with('success', 'Notice created successfully!');
    }

    public function edit($id)
    {
        return view('admin.notices.edit', [
            'notice' => Notice::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        Notice::findOrFail($id)->update($request->only('title', 'description'));

        return redirect()->route('notices.index')->with('success', 'Notice updated successfully!');
    }

    public function destroy($id)
    {
        Notice::findOrFail($id)->delete();

        return back()->with('success', 'Notice deleted successfully!');
    }
}
