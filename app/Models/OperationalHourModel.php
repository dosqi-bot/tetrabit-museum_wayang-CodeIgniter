<?php

namespace App\Models;

use CodeIgniter\Model;

class OperationalHourModel extends Model
{
    protected $table = 'operational_hour';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'start_day',
        'end_day',
        'time_open',
        'time_close'
    ];
}
