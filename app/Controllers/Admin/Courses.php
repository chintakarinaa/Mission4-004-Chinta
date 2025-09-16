<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CourseModel;
use CodeIgniter\HTTP\ResponseInterface;

class Courses extends BaseController
{
    public function index()
    {
        $courseModel = new CourseModel();
        $data['courses'] = $courseModel->findAll();
        $data['title'] = 'Manage Courses';
        return view('admin/courses/index', $data);
    }

    public function create()
    {
        return view('admin/courses/create', ['title' => 'Add Course']);
    }

    public function store()
    {
        $courseModel = new CourseModel();

        $courseModel->insert([
            'course_name' => $this->request->getPost('course_name'),
            'credits' => $this->request->getPost('credits'),
        ]);

        return redirect()->to('/admin/courses')->with('success', 'Course added successfully!');
    }

    public function edit($id)
    {
        $courseModel = new CourseModel();
        $data['course'] = $courseModel->find($id);
        return view('admin/courses/edit', $data);
    }

    public function update($id)
    {
        $courseModel = new CourseModel();

        $courseModel->update($id, [
            'course_name' => $this->request->getPost('course_name'),
            'credits' => $this->request->getPost('credits'),
        ]);

        return redirect()->to('/admin/courses')->with('success', 'Course updated!');
    }

    public function delete($id)
    {
        $courseModel = new CourseModel();
        $courseModel->delete($id);

        return redirect()->to('/admin/courses')->with('success', 'Course deleted!');
    }
}
