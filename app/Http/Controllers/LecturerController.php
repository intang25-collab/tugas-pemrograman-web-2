<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\Departemen;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    public function index()
    {
        return view('lecturer.index', [
            'title' => 'Lecturer',
            'lecturers' => Lecturer::with('department')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('lecturer.create', [
            'title' => 'Create Lecturer',
            'departments' => Departemen::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'department_id' => 'required|exists:departemens,id',
        ]);

        Lecturer::create($validated);

        return redirect()
            ->route('lecturer.index')
            ->with('success', 'Lecturer berhasil ditambahkan.');
    }
}
