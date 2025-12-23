<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // GET: api/students
    public function index()
    {
        $students = Student::where('is_deleted', 0)->get();
        return response()->json(['message'=>'Students fetched successfully', 'students'=>$students], 200);
    }

    // POST: api/students
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students,email',
            'phone'  => 'required',
            'course' => 'required'
        ]);

        $student = Student::create($validated);

        return response()->json(['message'=>'Student created successfully','student'=>$student], 201);
    }

    // PUT: api/students/{id}/delete
    public function softDelete($id)
    {
        $student = Student::find($id);
        if (!$student) return response()->json(['message'=>'Student not found'],404);
        $student->is_deleted = 1;
        $student->save();
        return response()->json(['message'=>'Student soft deleted']);
    }

    // PUT: api/students/{id}/restore
    public function restore($id)
    {
        $student = Student::find($id);
        if (!$student) return response()->json(['message'=>'Student not found'],404);
        $student->is_deleted = 0;
        $student->save();
        return response()->json(['message'=>'Student restored']);
    }

    // DELETE: api/students/{id} (hard delete)
    public function destroy($id)
    {
        $student = Student::find($id);
        if (!$student) return response()->json(['message'=>'Student not found'],404);
        $student->delete();
        return response()->json(['message'=>'Student deleted permanently']);
    }
}
?>
