<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentWork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentWorkController extends Controller
{
    public function index()
    {
        $works = StudentWork::latest()->get();
        return view('admin.student-works.index', compact('works'));
    }

    public function create()
    {
        return view('admin.student-works.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'student_name' => 'required',
            'technologies' => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('student-works', 'public');
        }

        StudentWork::create($data);

        return redirect()->route('admin.student-works.index')->with('success', 'Karya mahasiswa berhasil ditambahkan');
    }

    public function edit(StudentWork $studentWork)
    {
        return view('admin.student-works.edit', compact('studentWork'));
    }

    public function update(Request $request, StudentWork $studentWork)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'student_name' => 'required',
            'technologies' => 'nullable',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($studentWork->image) {
                Storage::disk('public')->delete($studentWork->image);
            }
            $data['image'] = $request->file('image')->store('student-works', 'public');
        }

        $studentWork->update($data);

        return redirect()->route('admin.student-works.index')->with('success', 'Karya mahasiswa berhasil diperbarui');
    }

    public function destroy(StudentWork $studentWork)
    {
        if ($studentWork->image) {
            Storage::disk('public')->delete($studentWork->image);
        }
        $studentWork->delete();

        return redirect()->route('admin.student-works.index')->with('success', 'Karya mahasiswa berhasil dihapus');
    }
}
