<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class Hello extends BaseController
{
    public function index()
    {
        $data = [
            'title'   => 'Hello World',
            'message' => 'Hello World dari CI 4'
        ];

        return view('hello', $data);
    }
}
