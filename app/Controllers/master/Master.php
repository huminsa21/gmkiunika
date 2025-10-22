<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MasterModel;

class Master extends BaseController
{
    protected $masterModel;

    public function __construct()
    {
        $this->masterModel = new MasterModel();
    }

    public function index()
    {
        $data['masters'] = $this->masterModel->findAll();
        return view('master/index', $data);
    }

    public function create()
    {
        return view('master/create');
    }

    public function store()
    {
        $this->masterModel->save($this->request->getPost());
        return redirect()->to('/master');
    }

    public function edit($id)
    {
        $data['master'] = $this->masterModel->find($id);
        return view('master/edit', $data);
    }

    public function update($id)
    {
        $this->masterModel->update($id, $this->request->getPost());
        return redirect()->to('/master');
    }

    public function delete($id)
    {
        $this->masterModel->delete($id);
        return redirect()->to('/master');
    }
}
