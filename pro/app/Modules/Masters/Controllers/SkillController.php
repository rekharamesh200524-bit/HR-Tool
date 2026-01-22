<?php

namespace App\Modules\Masters\Controllers;

use App\Controllers\BaseController;
use App\Modules\Masters\Models\SkillModel;

class SkillController extends BaseController
{
    protected $skillModel;

    public function __construct()
    {
        $this->skillModel = new SkillModel();
    }

 
    public function index()
    {
        $data['skills'] = $this->skillModel
                                ->orderBy('created_at', 'DESC')
                                ->findAll();

        return view('App\Modules\Masters\Views\skills\index', $data);
    }

   
    public function store()
    {
        $this->skillModel->insert([
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('masters/skills'));
    }

   
    public function edit($id)
    {
        $data['skill'] = $this->skillModel->find($id);

        return view('App\Modules\Masters\Views\skills\edit', $data);
    }

   
    public function update($id)
    {
        $this->skillModel->update($id, [
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('masters/skills'));
    }
}
