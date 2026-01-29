<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorCategoryModel extends Model
{
    protected $table = 'visitor_category';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name'];
}
