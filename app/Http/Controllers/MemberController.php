<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with(['user'])->withCount('borrowings')->paginate(10);
        return view('members.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'siswa')
            ->whereDoesntHave('student')
            ->orderBy('name')
            ->get();

        return view('members.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|unique:students,nis',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'user_id' => 'required|exists:users,id|unique:students,user_id',
        ]);

        Student::create($request->all());

        return redirect()->route('admin.members.index')
            ->with('success', 'Siswa created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load(['user', 'borrowings.book']);
        return view('members.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $users = User::where('role', 'siswa')
            ->where(function ($query) use ($student) {
                $query->whereDoesntHave('student')
                    ->orWhere('id', $student->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('members.edit', compact('student', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nis' => 'required|string|unique:students,nis,' . $student->id,
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'user_id' => 'required|exists:users,id|unique:students,user_id,' . $student->id,
        ]);

        $student->update($request->all());

        return redirect()->route('admin.members.index')
            ->with('success', 'Siswa updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        if ($student->borrowings()->where('status', 'borrowed')->exists()) {
            return redirect()->route('admin.members.index')
                ->with('error', 'Cannot delete student with active borrowings.');
        }

        $student->delete();
        return redirect()->route('admin.members.index')
            ->with('success', 'Siswa deleted successfully.');
    }
}
