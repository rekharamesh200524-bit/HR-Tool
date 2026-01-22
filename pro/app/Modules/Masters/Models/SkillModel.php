<?php

namespace App\Modules\Masters\Models;

use CodeIgniter\Model;

class SkillModel extends Model
{
    protected $table = 'skills';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name', 'status'];

    protected $useTimestamps = true;
}
