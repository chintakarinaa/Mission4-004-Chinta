<?php

namespace App\Controllers;

class Mission4 extends BaseController
{
    public function courses()
    {
        $data = [
            'title' => 'Courses'
        ];
        return view('mission4/student/courses', $data);
    }

    public function admin()
    {
        $data = [
            'title' => 'Admin Page'
        ];
        return view('mission4/admin/index', $data);
    }

}
