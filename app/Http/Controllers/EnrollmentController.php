<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    // Hiển thị form
    public function create()
    {
        $students = Student::all();
        $courses = Course::all();

        return view('enrollments.create', compact('students', 'courses'));
    }

    // Lưu đăng ký
    public function store(Request $request)
    {
        // VALIDATION
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
        ]);

        // CHECK TRÙNG
        $exists = Enrollment::where('student_id', $request->student_id)
            ->where('course_id', $request->course_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Đã đăng ký môn này!');
        }

        // TÍNH TỔNG TÍN CHỈ
        $currentCredits = Enrollment::where('student_id', $request->student_id)
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->sum('courses.credits');

        $course = Course::find($request->course_id);

        if ($currentCredits + $course->credits > 18) {
            return back()->with('error', 'Vượt quá 18 tín chỉ!');
        }

        // LƯU
        Enrollment::create($request->all());

        return redirect()->route('enrollments.index')
            ->with('success', 'Đăng ký thành công!');
    }

    // Danh sách
    public function index()
    {
        $enrollments = Enrollment::with('student', 'course')->paginate(5);

        return view('enrollments.index', compact('enrollments'));
    }
}
