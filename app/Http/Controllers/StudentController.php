<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::latest()->get();
        return view('student.index', [
            'title' => 'Student',
            'students' => Student::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create', [
            'title' => 'Create Student'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'nim'  => ['required', 'numeric', 'digits:12'],
        ], [
            'name.required' => 'Nama wajib diinput',
            'nim.required'  => 'NIM wajib diinput',
            'nim.numeric'   => 'NIM wajib berupa angka',
            'nim.digits'    => 'NIM wajib 12 digit',
        ]);

        Student::create($validated);

        return redirect()->route('student.index')->withSuccess('Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(student $student)
    {
        return view('student.edit', [
            'title' => 'Edit Student',
            'students' => $student, 
        ]);
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, student $student)
    {
    $validated = $request->validate([]); 

    Student::update($validated);

        return redirect()->route('student.index')->withSuccess('Data berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}