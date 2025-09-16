<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StudentModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class Student extends BaseController
{
    public function index()
    {
        $studentModel = new StudentModel();
        $data['students'] = $studentModel
            ->select('students.*, users.username, users.full_name')
            ->join('users', 'users.user_id = students.user_id')
            ->findAll();

        $data['title'] = 'Manage Students';
        return view('admin/students/index', $data);
    }

    public function create()
    {
        return view('admin/students/create', ['title' => 'Add Student']);
    }

    public function store()
    {
        $userModel = new UserModel();
        $studentModel = new StudentModel();

        // insert user
        $userModel->insert([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'student',
            'full_name' => $this->request->getPost('full_name'),
        ]);

        $user_id = $userModel->getInsertID();

        // insert student
        $studentModel->insert([
            'user_id' => $user_id,
            'entry_year' => $this->request->getPost('entry_year'),
            'nim' => $this->request->getPost('nim'), // <-- Tambahkan baris ini
        ]);

        return redirect()->to('/admin/students')->with('success', 'Student added successfully!');
    }

    public function edit($id)
    {
        $studentModel = new StudentModel();
        $data['student'] = $studentModel
            ->select('students.*, users.username, users.full_name')
            ->join('users', 'users.user_id = students.user_id')
            ->where('students.student_id', $id)
            ->first();

        return view('admin/students/edit', $data);
    }

    public function update($id)
    {
        $studentModel = new StudentModel();
        $userModel = new UserModel();

        $student = $studentModel->find($id);

        $userModel->update($student['user_id'], [
            'full_name' => $this->request->getPost('full_name'),
            'username' => $this->request->getPost('username'),
        ]);

        $studentModel->update($id, [
            'entry_year' => $this->request->getPost('entry_year'),
            'nim' => $this->request->getPost('nim'), // <-- Tambahkan baris ini
        ]);

        return redirect()->to('/admin/students')->with('success', 'Student updated!');
    }

    public function delete($id)
    {
        $studentModel = new StudentModel();
        $userModel = new UserModel();

        $student = $studentModel->find($id);

        if ($student) {
            $userModel->delete($student['user_id']);
            $studentModel->delete($id);
        }

        return redirect()->to('/admin/students')->with('success', 'Student deleted!');
    }
}
