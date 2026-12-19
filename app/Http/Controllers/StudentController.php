<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
{
    $students = Student::latest()->paginate(10);

    return view('student.list', compact('students'));
}

    // Fetch student data, search and pagination.
    public function data(Request $request)
    {
        $search = trim($request->query('search', ''));

        $page = max(1, (int) $request->query('page', 1));

        $perPage = 10;

        // Create the student query.
        $query = Student::query();

        // Apply search if a search term exists.
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Calculate total students.
        $totalStudents = (clone $query)->count();

        // Calculate the last page.
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Prevent requests for pages outside the available range.
        $page = min($page, $lastPage);

        // Retrieve only the students for the requested page.
        $students = $query
            ->latest()
            ->take($perPage)
            ->skip(($page - 1) * $perPage)
            ->get();

        // Return JSON response.
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}