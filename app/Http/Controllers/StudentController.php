<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $student = Student::all();

        return response()->json([
            'status' => 'success',
            'message' => 'get_all_students',
            'data' => $student,
        ]);
    }

        public function createStudent(Request $request){

        $student = Student::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'student_created',
            'data' => $student,
        ]);
    }
    

    public function show($id)
    {
        $student = Student::find($id);

        if (! $student) {
            return response()->json([
                'status' => 'error',
                'message' => 'student_not_found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'get_student',
            'data' => $student,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact' => 'nullable|string|max:50',
            'course' => 'nullable|string|max:255',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'student_created',
            'data' => $student,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (! $student) {
            return response()->json([
                'status' => 'error',
                'message' => 'student_not_found',
            ], 404);
        }

        $validated = $request->validate([
            'fullname' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'contact' => 'nullable|string|max:50',
            'course' => 'nullable|string|max:255',
        ]);

        $student->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'student_updated',
            'data' => $student,
        ]);
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if (! $student) {
            return response()->json([
                'status' => 'error',
                'message' => 'student_not_found',
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'student_deleted',
        ]);
    }
}
