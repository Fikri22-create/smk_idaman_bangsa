<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('admin.student.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $request->validate([
            'nama' => 'required|min:3',
            'email' => 'required|email:dns',
            'nis' => 'required|digits:8',
            'jenis_kelamin' => 'required|in:L,P',
            'rombel' => 'required',
            'password' => 'required|min:6',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'nama.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email harus valid',
            'nis.required' => 'NIS wajib diisi',
            'nis.digits' => 'NIS harus 8 angka',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi',
            'rombel.required' => 'Rombel wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        Student::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'nis' => $request->nis,
            'jenis_kelamin' => $request->jenis_kelamin,
            'rombel' => $request->rombel,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Berhasil menambahkan siswa!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.student.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|min:3',
            'email' => 'required|email:dns',
            'nis' => 'required|digits:8',
            'jenis_kelamin' => 'required|in:L,P',
            'rombel' => 'required',
            'password' => 'required|min:6',
        ]);

        Student::where('id', $id)->update([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'nis' => $validated['nis'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'rombel' => $validated['rombel'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Berhasil mengupdate data siswa!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         Student::where('id', $id)->delete();
        return redirect()->route('admin.students.index')->with('success', 'Berhasil menghapus data siswa!');
    }
}
