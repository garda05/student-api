<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Resources\studentResource;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        return response()->json([
            'status' => 'Success',
            'message' => 'List of students',
            'data' => studentResource::collection($students)
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim' => 'required|unique:students,nim',
            'nama' => 'required',
            'email' => 'required|email|unique:students,email',
            'address' => 'required',
            'phone' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Failed',
                'message' => $validator->errors()
            ], 422);
        }

        try {
            $student = Student::create([
                'nim' => $request->nim,
                'nama' => $request->nama,
                'email' => $request->email,
                'address' => $request->address,
                'phone' => $request->phone,
            ]);

            return response()->json([
                'status' => 'Success',
                'message' => 'Student created successfully',
                'data' => $student
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'ERROR',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Student not found'
            ], 404);
        }

        return response()->json([
            'status' => 'Success',
            'message' => 'Student found',
            'data' => new studentResource($student)
        ]);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Student not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nim' => 'required|unique:students,nim,' . $id,
            'nama' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'address' => 'required',
            'phone' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Failed',
                'message' => $validator->errors()
            ], 422);
        }

        try {
            $student->update([
                'nim' => $request->nim,
                'nama' => $request->nama,
                'email' => $request->email,
                'address' => $request->address,
                'phone' => $request->phone,
            ]);

            return response()->json([
                'status' => 'Success',
                'message' => 'Student updated successfully',
                'data' => $student
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'ERROR',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Student not found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status' => 'Success',
            'message' => 'Student deleted successfully'
        ]);
    }
}