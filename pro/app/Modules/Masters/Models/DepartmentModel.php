<?php

namespace App\Modules\Masters\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table = 'departments';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name', 'status'];

    protected $useTimestamps = true;
}
