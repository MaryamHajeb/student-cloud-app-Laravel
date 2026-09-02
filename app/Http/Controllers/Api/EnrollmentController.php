<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EnrollmentController extends Controller
{
    public function index(): JsonResponse
    {
        $enrollments = Enrollment::with([
            'student',
            'course'
        ])->get();

        return response()->json($enrollments);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                'exists:students,id'
            ],

            'course_id' => [
                'required',
                'exists:courses,id'
            ],

            'enrollment_date' => [
                'required',
                'date'
            ],

            'status' => [
                'nullable',
                'in:active,completed,dropped'
            ],
        ]);

        $alreadyEnrolled = Enrollment::where(
            'student_id',
            $validated['student_id']
        )
        ->where(
            'course_id',
            $validated['course_id']
        )
        ->exists();

        if ($alreadyEnrolled) {
            return response()->json([
                'message' => 'Student is already enrolled in this course.'
            ], 422);
        }

        $enrollment = Enrollment::create($validated);

        $enrollment->load([
            'student',
            'course'
        ]);

        return response()->json([
            'message' => 'Student enrolled successfully',
            'enrollment' => $enrollment
        ], 201);
    }

    public function show(Enrollment $enrollment): JsonResponse
    {
        $enrollment->load([
            'student',
            'course'
        ]);

        return response()->json($enrollment);
    }

    public function update(
        Request $request,
        Enrollment $enrollment
    ): JsonResponse {
        $validated = $request->validate([
            'enrollment_date' => [
                'sometimes',
                'required',
                'date'
            ],

            'status' => [
                'sometimes',
                'required',
                'in:active,completed,dropped'
            ],
        ]);

        $enrollment->update($validated);

        $enrollment->load([
            'student',
            'course'
        ]);

        return response()->json([
            'message' => 'Enrollment updated successfully',
            'enrollment' => $enrollment
        ]);
    }

    public function destroy(
        Enrollment $enrollment
    ): JsonResponse {
        $enrollment->delete();

        return response()->json([
            'message' => 'Enrollment deleted successfully'
        ]);
    }
}