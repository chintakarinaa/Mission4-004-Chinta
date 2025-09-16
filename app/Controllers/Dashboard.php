<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Dashboard extends BaseController
{
    public function index()
    {
        $role = session()->get('role');
        if ($role === 'admin') {
            return view('dashboard/admin');
        } elseif ($role === 'student') {
            return view('dashboard/student');
        }
        return redirect()->to('/login');
    }
}
