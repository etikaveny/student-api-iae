<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $students = Student::all();

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil ditampilkan',
            'data' => $students
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       try {

            $student = Student::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Data mahasiswa berhasil ditambahkan',
                'data' => $student
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Data mahasiswa gagal ditambahkan',
                'data' => null
            ], 400);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
 $student = Student::find($id);

        if (!$student) {

            return response()->json([
                'status' => 'Not Found',
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);    } 
             return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa ditemukan',
            'data' => $student
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $student = Student::find($id);

        if (!$student) {

            return response()->json([
                'status' => 'Not Found',
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);
    }
      $student->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil diupdate',
            'data' => $student
        ]);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $student = Student::find($id);

        if (!$student) {

            return response()->json([
                'status' => 'Not Found',
                'message' => 'Data mahasiswa tidak ditemukan'
            ], 404);

        }
        $student->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil dihapus'
        ]);

    }
}
