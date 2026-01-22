<?php

namespace App\Modules\Masters\Models;

use CodeIgniter\Model;

class JobTitleModel extends Model
{
    protected $table = 'job_titles';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name', 'status'];

    protected $useTimestamps = true;
}
