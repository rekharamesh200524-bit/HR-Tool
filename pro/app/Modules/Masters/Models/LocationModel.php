<?php

namespace App\Modules\Masters\Models;

use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $table = 'locations';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name', 'status'];

    protected $useTimestamps = true;
}
