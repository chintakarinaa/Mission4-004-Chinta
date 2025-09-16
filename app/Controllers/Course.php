<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CourseModel;
use App\Models\StudentModel;
use App\Models\TakesModel;
use CodeIgniter\HTTP\ResponseInterface;

class Course extends BaseController
{
    public function index()
    {
        $courseModel = new CourseModel();
        $data['courses'] = $courseModel->findAll();
        $data['title'] = 'Available Courses';
        return view('student/courses/index', $data);
    }

    public function enroll($course_id)
    {
        $studentModel = new StudentModel();
        $takesModel = new TakesModel();

        // cari student_id berdasarkan user_id yang login
        $student = $studentModel->where('user_id', session()->get('user_id'))->first();

        if ($student) {
            // cek kalau belum enroll
            $already = $takesModel->where([
                'student_id' => $student['student_id'],
                'course_id' => $course_id
            ])->first();

            if (!$already) {
                $takesModel->insert([
                    'student_id' => $student['student_id'],
                    'course_id' => $course_id,
                    'enroll_date' => date('Y-m-d')
                ]);
                return redirect()->to('/courses/my')->with('success', 'Course enrolled successfully!');
            }
        }

        return redirect()->to('/courses')->with('error', 'You are already enrolled or not a valid student!');
    }

    public function myCourses()
    {
        $studentModel = new StudentModel();
        $takesModel = new TakesModel();

        $student = $studentModel->where('user_id', session()->get('user_id'))->first();

        $data['courses'] = [];
        if ($student) {
            $data['courses'] = $takesModel
                ->select('courses.course_name, courses.credits, takes.enroll_date')
                ->join('courses', 'courses.course_id = takes.course_id')
                ->where('takes.student_id', $student['student_id'])
                ->findAll();
        }

        $data['title'] = 'My Courses';
        return view('student/courses/my', $data);
    }
}
