<?php
namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        $keyword = $this->request->getVar('keyword');

        if ($keyword) {
            $data['mahasiswa'] = $model
                ->like('nim', $keyword)
                ->orLike('nama', $keyword)
                ->findAll();
        } else {
            $data['mahasiswa'] = $model->findAll();
        }

        $data['keyword'] = $keyword;
        return view('list_mahasiswa', $data);
    }

    public function show($id = null)
    {
        $model = new MahasiswaModel();
        $student = $model->find($id);

        if (!$student) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Mahasiswa dengan ID $id tidak ditemukan");
        }

        return view('detail_mahasiswa', ['student' => $student]);
    }

    public function create()
    {
        return view('form_mahasiswa');
    }

    public function store()
    {
        $model = new MahasiswaModel();
        $model->insert([
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'umur' => $this->request->getPost('umur'),
        ]);
        return redirect()->to('/mahasiswa');
    }

    public function edit($id)
    {
        $model = new MahasiswaModel();
        $data['student'] = $model->find($id);
        return view('form_mahasiswa', $data);
    }

    public function update($id)
    {
        $model = new MahasiswaModel();
        $model->update($id, [
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'umur' => $this->request->getPost('umur'),
        ]);
        return redirect()->to('/mahasiswa');
    }

    public function delete($id)
    {
        $model = new MahasiswaModel();
        $model->delete($id);
        return redirect()->to('/mahasiswa');
    }
}