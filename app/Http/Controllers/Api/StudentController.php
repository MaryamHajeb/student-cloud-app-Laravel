<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(): JsonResponse
    {
        $students = Student::with('courses')->get();

        return response()->json($students);
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'phone' => 'required|string|max:30',
    ]);

    $student = Student::create($validated);

    return response()->json([
        'message' => 'Student created successfully',
        'student' => $student,
    ], 201);
}
    public function show(Student $student): JsonResponse
    {
        $student->load('courses');

        return response()->json($student);
    }

    public function update(
        Request $request,
        Student $student
    ): JsonResponse {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],

            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')
                    ->ignore($student->id)
            ],

            'phone' => ['nullable', 'string', 'max:30'],

            'student_id' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_id')
                    ->ignore($student->id)
            ],
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student updated successfully',
            'student' => $student
        ]);
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }
}