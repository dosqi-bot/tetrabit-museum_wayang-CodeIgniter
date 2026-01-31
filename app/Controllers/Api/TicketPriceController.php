<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TicketPriceModel;
use App\Models\VisitorCategoryModel;

class TicketPriceController extends BaseController
{
    protected $ticketPriceModel;
    protected $visitorCategoryModel;

    public function __construct()
    {
        $this->ticketPriceModel = new TicketPriceModel();
        $this->visitorCategoryModel   = new VisitorCategoryModel();
    }

    
    // GET /api/ticket-prices
    public function index()
    {
        $data = $this->ticketPriceModel->getAllWithVisitorCategory();

        return $this->response->setJSON([
            'status' => true,
            'data'   => $data
        ]);
    }


    // GET /api/ticket-prices/{id}
    public function show($id)
    {
        $ticketPrice = $this->ticketPriceModel->getByIdWithVisitorCategory($id);

        if (!$ticketPrice) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Ticket price not found'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $ticketPrice
        ]);
    }


    // POST /api/ticket-prices
    public function create()
    {
        $data = $this->request->getJSON(true);

        $this->ticketPriceModel->insert([
            'visitor_category_id' => $data['visitor_category_id'] ?? null,
            'start_day'           => (string) ($data['start_day'] ?? ''),
            'end_day'             => (string) ($data['end_day'] ?? ''),
            'price'               => (int) ($data['price'] ?? 0),
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status'  => true,
            'message' => 'Ticket price created'
        ]);
    }

    // PUT /api/ticket-prices/{id}
    public function update($id)
    {
        if (!$this->ticketPriceModel->find($id)) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Ticket price not found'
            ]);
        }

        $data = $this->request->getJSON(true);

        $this->ticketPriceModel->update($id, [
            'visitor_category_id' => $data['visitor_category_id'] ?? null,
            'start_day'           => (string) ($data['start_day'] ?? ''),
            'end_day'             => (string) ($data['end_day'] ?? ''),
            'price'               => (int) ($data['price'] ?? 0),
        ]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Ticket price updated'
        ]);
    }


    // DELETE /api/ticket-prices/{id}
    public function delete($id)
    {
        $ticketPrice = $this->ticketPriceModel->find($id);

        if (!$ticketPrice) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Ticket price not found'
            ]);
        }

        $this->ticketPriceModel->delete($id);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Ticket price deleted'
        ]);
    }
}
