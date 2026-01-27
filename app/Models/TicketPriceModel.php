<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketPriceModel extends Model
{
    protected $table = 'ticket_price';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'visitor_category_id',
        'start_day',
        'end_day',
        'price'
    ];
}
