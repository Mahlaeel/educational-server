<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index() {
        $courses = Course::with(['category', 'training_sessions'])
        ->get();

        return response()
        ->json([
            'courses' => $courses
        ]);
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'requirements' => 'required',
            'hours' => 'required',
            'category_id' => 'required',
            'tenant_id' => 'required'
        ]);

        $course = Course::create([
            'name' => $request->name,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'hours' => $request->hours,
            'category_id' => $request->category_id,
            'tenant_id' => $request->tenant_id
        ]);

        return response()
        ->json([
            'meassge' => 'تم اضافة الدورة بنجاح',
            'course' => $course
        ]);
    }

    public function show(Course $course) {
        $c = Course::where('id', '=', $course->id)
        ->get();

        return response()
        ->json([
            'course' => $c
        ]);
    }

    public function update(Request $request, Course $id) {
        $data = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'requirements' => 'required',
            'hours' => 'required',
            'category_id' => 'required',
        ]);

        $course = Course::findOrFail($id);

        $course->update($data);

        return response()
        ->json([
            'meassage' => 'تم التعديل بنجاح',
            'course' => $course
        ]);
    }

    public function destroy(Course $id) {
        $course = Course::findOrFail($id);

        $course->delete();

        return response()
        ->json([
            'message' => 'تم حذف الدورة بنجاح'
        ]);
    }
}
