<?php

namespace App\Modules\Vacancy\Controllers;

use App\Controllers\BaseController;
use App\Modules\Vacancy\Models\VacancyModel;
use App\Modules\Masters\Models\SkillModel;
use App\Modules\Masters\Models\DepartmentModel;
use App\Modules\Masters\Models\JobTitleModel;
use App\Modules\Masters\Models\LocationModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class VacancyController extends BaseController
{
    protected $vacancyModel;

    public function __construct()
    {
        $this->vacancyModel = new VacancyModel();
    }

    // ==========================
    // LIST + FILTER + PAGINATION
    // ==========================
  public function index()
{
    $filters = $this->request->getGet();
    $model   = new VacancyModel();

    // JOIN QUERY
    $model->select('
            vacancies.*,
            job_titles.name AS job_title,
            departments.name AS department,
            locations.name AS location
        ')
        ->join('job_titles', 'job_titles.id = vacancies.job_title_id', 'left')
        ->join('departments', 'departments.id = vacancies.department_id', 'left')
        ->join('locations', 'locations.id = vacancies.location_id', 'left');

    // ------------------
    // FILTERS (ALL INDEPENDENT)
    // ------------------

    if (!empty($filters['job_title_id'])) {
        $model->where('vacancies.job_title_id', $filters['job_title_id']);
    }

    if (!empty($filters['department_id'])) {
        $model->where('vacancies.department_id', $filters['department_id']);
    }

    if (!empty($filters['location_id'])) {
        $model->where('vacancies.location_id', $filters['location_id']);
    }

    if (!empty($filters['status'])) {
        $model->where('vacancies.status', $filters['status']);
    }

    if (!empty($filters['work_mode'])) {
        $model->where('vacancies.work_mode', $filters['work_mode']);
    }

    if (!empty($filters['employment_type'])) {
        $model->where('vacancies.employment_type', $filters['employment_type']);
    }

    if (!empty($filters['min_positions'])) {
        $model->where('vacancies.positions >=', (int)$filters['min_positions']);
    }

    if (!empty($filters['keyword'])) {
        $model->groupStart()
              ->like('vacancies.vacancy_code', $filters['keyword'])
              ->orLike('job_titles.name', $filters['keyword'])
              ->groupEnd();
    }

    // ORDER
    $model->orderBy('vacancies.id', 'DESC');

    // PAGINATION (LAST)
    $data['vacancies'] = $model->paginate(10);
    $data['pager']     = $model->pager;

    // FILTER DROPDOWNS
    $data['jobTitles']   = (new JobTitleModel())->findAll();
    $data['departments'] = (new DepartmentModel())->findAll();
    $data['locations']   = (new LocationModel())->findAll();

    return view('App\Modules\Vacancy\Views\list', $data);
}


public function show($id)
{
    $model = new VacancyModel();

    $vacancy = $model
        ->select('
            vacancies.*,
            job_titles.name AS job_title,
            departments.name AS department,
            locations.name AS location
        ')
        ->join('job_titles', 'job_titles.id = vacancies.job_title_id', 'left')
        ->join('departments', 'departments.id = vacancies.department_id', 'left')
        ->join('locations', 'locations.id = vacancies.location_id', 'left')
        ->where('vacancies.id', $id)
        ->first();

    if (!$vacancy) {
        throw PageNotFoundException::forPageNotFound('Vacancy not found');
    }

    // Fetch skill names
    $skills = [];
    if (!empty($vacancy['skills'])) {
        $skillIds = explode(',', $vacancy['skills']);
        $skills   = (new \App\Modules\Masters\Models\SkillModel())
                        ->whereIn('id', $skillIds)
                        ->findAll();
    }

    return view('App\Modules\Vacancy\Views\detail', [
        'vacancy' => $vacancy,
        'skills'  => $skills
    ]);
}


    // ==========================
    // CREATE FORM
    // ==========================
    public function create()
    {
        return view('App\Modules\Vacancy\Views\create', [
            'jobTitles'   => (new JobTitleModel())->findAll(),
            'departments' => (new DepartmentModel())->findAll(),
            'locations'   => (new LocationModel())->findAll(),
            'skills'      => (new SkillModel())->findAll(),
        ]);
    }

    // ==========================
    // STORE NEW VACANCY
    // ==========================
  
   public function store()
{
    $skills = $this->request->getPost('skills');
    if (!is_array($skills)) {
        $skills = [];
    }

    if ((int)$this->request->getPost('positions') < 1) {
        return redirect()->back()->with('error', 'Positions must be at least 1');
    }

    // 1️⃣ Get department
    $departmentId = $this->request->getPost('department_id');
    $department   = (new DepartmentModel())->find($departmentId);

    $deptCode = strtoupper(substr($department['name'], 0, 3)); // IT, HR, ENG

    // 2️⃣ Get last vacancy id
    $lastVacancy = $this->vacancyModel
        ->select('id')
        ->orderBy('id', 'DESC')
        ->first();

    $nextNumber = $lastVacancy ? $lastVacancy['id'] + 1 : 1;

    // 3️⃣ Generate reference code
    $vacancyCode = 'VAC-' . $deptCode . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

    // 4️⃣ Insert vacancy
    $this->vacancyModel->insert([
        'vacancy_code'    => $vacancyCode,
        'job_title_id'    => $this->request->getPost('job_title_id'),
        'department_id'   => $departmentId,
        'location_id'     => $this->request->getPost('location_id'),
        'employment_type' => $this->request->getPost('employment_type'),
        'work_mode'       => $this->request->getPost('work_mode'),
        'skills'          => implode(',', $skills),
        'status'          => 'open',
        'positions'       => $this->request->getPost('positions'),
    ]);

    return redirect()->to(site_url('vacancy'));
}


    // ==========================
    // EDIT FORM
    // ==========================
    public function edit($id)
    {
        return view('App\Modules\Vacancy\Views\edit', [
            'vacancy'     => $this->vacancyModel->find($id),
            'jobTitles'   => (new JobTitleModel())->findAll(),
            'departments' => (new DepartmentModel())->findAll(),
            'locations'   => (new LocationModel())->findAll(),
            'skills'      => (new SkillModel())->findAll(),
        ]);
    }

    // ==========================
    // UPDATE VACANCY
    // ==========================
    public function update($id)
    {
        $skills = $this->request->getPost('skills');
        if (!is_array($skills)) {
            $skills = [];
        }

        $this->vacancyModel->update($id, [
            'job_title_id'    => $this->request->getPost('job_title_id'),
            'department_id'   => $this->request->getPost('department_id'),
            'location_id'     => $this->request->getPost('location_id'),
            'employment_type' => $this->request->getPost('employment_type'),
            'work_mode'       => $this->request->getPost('work_mode'),
            'skills'          => implode(',', $skills),
            'status'          => $this->request->getPost('status'),
            'positions'       => $this->request->getPost('positions'),
        ]);

        return redirect()->to(site_url('vacancy'));
    }

    // ==========================
    // CLOSE VACANCY
    // ==========================
    public function close($id)
    {
        $this->vacancyModel->update($id, ['status' => 'closed']);
        return redirect()->to(site_url('vacancy'));
    }
}
