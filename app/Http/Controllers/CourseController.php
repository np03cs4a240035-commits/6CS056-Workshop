<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            $courses = Course::latest()->get();
        } else {
            $courses = $user->courses()->latest()->get();
        }

        return view('course.list', compact('courses'));
    }

    // Search courses using Fetch API.
    public function search(Request $request)
    {
        $search = $request->query('search', '');

        $user = $request->user();

        // Admin can search all courses.
        // Normal users can search only their own courses.
        if ($user->role === 'admin') {
            $query = Course::query();
        } else {
            $query = $user->courses();
        }

        $courses = $query
            ->where('name', 'like', '%' . $search . '%')
            ->latest()
            ->get();

        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate($this->rules());

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
            'is_active' => 'boolean',
        ];
    }
}