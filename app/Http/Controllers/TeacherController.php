<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
        return view('admin.teacher.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.teacher.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'jenis_kelamin' => 'required|in:L,P',
            'mapel' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'password' => 'required|min:6',
        ]);

        $createData = Teacher::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'mapel' => $validated['mapel'],
            'jabatan' => $validated['jabatan'],
            'password' => Hash::make($validated['password']),
            'role' => 'teacher',
        ]);
         if ($createData) {
            return redirect()->route('admin.teachers.index')->with('success', 'Berhasil tambah data guru');
        } else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $teacher = Teacher::find($id);
        return view('admin.teacher.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|min:3',
            'email' => 'required|email:dns',
            'jenis_kelamin' => 'required|in:L,P',
            'mapel' => 'required',
            'jabatan' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'nama.min' => 'Nama minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email harus valid',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid',
            'mapel.required' => 'Mapel wajib diisi',
            'jabatan.required' => 'Jabatan wajib diisi',
        ]);

        $update = Teacher::where('id', $id)->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'jenis_kelamin' => $request->jenis_kelamin,
            'mapel' => $request->mapel,
            'jabatan' => $request->jabatan,
        ]);

        if ($update) {
            return redirect()->route('admin.teachers.index')->with('success', 'Berhasil update data guru');
        } else {
        return redirect()->back()->with('error', 'Gagal update, silakan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Teacher::where('id', $id)->delete();
        return redirect()->route('admin.teachers.index')->with('success', 'Berhasil menghapus data guru!');
    }
}
