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

    protected $useTimestamps = false;
    
    public function getAllWithVisitorCategory()
    {
        return $this->select('
                ticket_price.id,
                ticket_price.visitor_category_id,
                ticket_price.start_day,
                ticket_price.end_day,
                ticket_price.price,
                visitor_category.name as visitor_category_name
            ')
            ->join('visitor_category', 'visitor_category.id = ticket_price.visitor_category_id')
            ->findAll();
    }
    

    public function getByIdWithVisitorCategory($id)
    {
        return $this->select('
                ticket_price.id,
                ticket_price.visitor_category_id,
                ticket_price.start_day,
                ticket_price.end_day,
                ticket_price.price,
                visitor_category.name as visitor_category_name
            ')
            ->join('visitor_category', 'visitor_category.id = ticket_price.visitor_category_id')
            ->where('ticket_price.id', $id)
            ->first();
    }
}
