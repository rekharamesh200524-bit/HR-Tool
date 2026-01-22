<?php

namespace App\Modules\Vacancy\Models;

use CodeIgniter\Model;

class VacancyModel extends Model
{
    protected $table      = 'vacancies';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'vacancy_code',
        'job_title_id',
        'department_id',
        'location_id',
        'employment_type',
        'work_mode',
        'skills',
        'status',
        'positions'
    ];
     protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Apply joins + filters for vacancy listing
     */
    public function applyFilters(array $filters = [])
    {
        $this->select('
                vacancies.*,
                jt.name AS job_title,
                d.name AS department,
                l.name AS location
            ')
            ->join('job_titles jt', 'jt.id = vacancies.job_title_id', 'left')
            ->join('departments d', 'd.id = vacancies.department_id', 'left')
            ->join('locations l', 'l.id = vacancies.location_id', 'left');

        if (!empty($filters['job_title_id'])) {
            $this->where('vacancies.job_title_id', $filters['job_title_id']);
        }

        if (!empty($filters['department_id'])) {
            $this->where('vacancies.department_id', $filters['department_id']);
        }

        if (!empty($filters['location_id'])) {
            $this->where('vacancies.location_id', $filters['location_id']);
        }

        if (!empty($filters['status'])) {
            $this->where('vacancies.status', $filters['status']);
        }

        $this->orderBy('vacancies.id', 'DESC');

        return $this;
    }
}
