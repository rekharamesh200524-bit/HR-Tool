<?php

namespace App\Modules\Masters\Controllers;

use App\Controllers\BaseController;
use App\Modules\Masters\Models\DepartmentModel;

class DepartmentController extends BaseController
{
    protected $departmentModel;

    public function __construct()
    {
        $this->departmentModel = new DepartmentModel();
    }

   
    public function index()
    {
        $data['departments'] = $this->departmentModel
                                    ->orderBy('created_at', 'DESC')
                                    ->findAll();

        return view('App\Modules\Masters\Views\departments\index', $data);
    }


    public function store()
    {
        $this->departmentModel->insert([
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('masters/departments'));
    }

  
    public function edit($id)
    {
        $data['department'] = $this->departmentModel->find($id);

        return view('App\Modules\Masters\Views\departments\edit', $data);
    }

    
    public function update($id)
    {
        $this->departmentModel->update($id, [
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('masters/departments'));
    }
}
