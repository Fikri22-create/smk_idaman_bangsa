<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Student;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notes = Note::with(['student','teacher'])->latest()->get();
        return view('teacher.note.index', compact('notes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teacher.note.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $teacherId = auth()->guard('teacher')->id();

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'isi' => 'required',
            'tanggal' => 'required|date'
        ]);

        Note::create([
            'student_id' => $request->student_id,
            'teacher_id' => $teacherId,
            'isi'        => $request->isi,
            'tanggal'    => $request->tanggal,
        ]);

        return redirect()->route('teacher.notes.index')->with('success', 'Catatan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $note = Note::with(['student','teacher'])->findOrFail($id);
        return view('teacher.note.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $note = Note::findOrFail($id);
        $students = Student::all();

        return view('teacher.note.edit', compact('note', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
         $request->validate([
        'student_id' => 'required|exists:students,id',
        'isi' => 'required',
        'tanggal' => 'required|date'
    ]);

    $note = Note::findOrFail($id);

    $note->update([
        'student_id' => $request->student_id,
        'isi'        => $request->isi,
        'tanggal'    => $request->tanggal,
    ]);

    return redirect()->route('teacher.notes.index')->with('success', 'Catatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Note::where('id', $id)->delete();
        return redirect()->route('teacher.notes.index')->with('success', 'Berhasil menghapus data catatan!');
    }
}
