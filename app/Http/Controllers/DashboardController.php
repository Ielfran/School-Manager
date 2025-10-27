<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\classes;
use App\Models\Fee;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total students
        $totalStudents = Student::count();

        // Total teachers
        $totalTeachers = Teacher::count();

        // Total classes
        $totalClasses = classes::count();

        // Total unpaid fees
        $totalUnpaid = Fee::where('paid', false)->sum('amount');

        // Optional: fees grouped by student
        $feesByStudent = Fee::where('paid', false)
                            ->with('student')
                            ->get()
                            ->groupBy('student_id');

        return view('dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalUnpaid',
            'feesByStudent'
        ));
    }
}
