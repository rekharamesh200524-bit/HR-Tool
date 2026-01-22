<?php

namespace App\Modules\Masters\Controllers;

use App\Controllers\BaseController;
use App\Modules\Masters\Models\JobTitleModel;

class JobTitleController extends BaseController
{
    protected $jobTitleModel;

    public function __construct()
    {
        $this->jobTitleModel = new JobTitleModel();
    }


    public function index()
    {
        $data['jobTitles'] = $this->jobTitleModel
                                  ->orderBy('created_at', 'DESC')
                                  ->findAll();

        return view('App\Modules\Masters\Views\jobtitles\index', $data);
    }

  
    public function store()
    {
        $this->jobTitleModel->insert([
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('masters/jobtitles'));
    }

   
    public function edit($id)
    {
        $data['jobTitle'] = $this->jobTitleModel->find($id);

        return view('App\Modules\Masters\Views\jobtitles\edit', $data);
    }

   
    public function update($id)
    {
        $this->jobTitleModel->update($id, [
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('masters/jobtitles'));
    }
}
