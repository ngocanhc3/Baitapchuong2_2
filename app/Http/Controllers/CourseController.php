<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::paginate(5);
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'credits' => 'required|integer|min:1'
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')->with('success', 'Thêm môn thành công');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'credits' => 'required|integer|min:1'
    ]);

    $course = Course::findOrFail($id);
    $course->update($request->all());

    return redirect()->route('courses.index')->with('success', 'Cập nhật thành công');
}

    public function destroy($id)
    {
        Course::destroy($id);
        return back()->with('success', 'Đã xóa');
    }
}