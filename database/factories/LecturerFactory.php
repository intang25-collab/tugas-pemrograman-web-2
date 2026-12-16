<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;

class LecturerController extends Controller
{
    public function index()
    {
        return view('lecturer.index', [
            'title' => 'Lecturer',
            'lecturers' => Lecturer::with('department')->latest()->get(),
        ]);
    }
}
