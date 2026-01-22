<?php

namespace App\Modules\Masters\Controllers;

use App\Controllers\BaseController;
use App\Modules\Masters\Models\LocationModel;

class LocationController extends BaseController
{
    protected $locationModel;

    public function __construct()
    {
        $this->locationModel = new LocationModel();
    }

   
    public function index()
    {
        $data['locations'] = $this->locationModel
                                  ->orderBy('created_at', 'DESC')
                                  ->findAll();

        return view('App\Modules\Masters\Views\locations\index', $data);
    }

    
    public function store()
    {
        $this->locationModel->insert([
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('masters/locations'));
    }

   
    public function edit($id)
    {
        $data['location'] = $this->locationModel->find($id);

        return view('App\Modules\Masters\Views\locations\edit', $data);
    }

    
    public function update($id)
    {
        $this->locationModel->update($id, [
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to(site_url('masters/locations'));
    }
}
