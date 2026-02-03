<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\OperationalHourModel;

class OperationalHourController extends BaseController
{
    protected $operationalHourModel;

    public function __construct()
    {
        $this->operationalHourModel = new OperationalHourModel();
    }

    
    // GET /api/operational-hours
    public function index()
    {
        $data = $this->operationalHourModel->findAll();

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'No operational hours found'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $data
        ]);
    }

    // GET /api/operational-hours/{id}
    public function show($id)
    {
        $operational_hour = $this->operationalHourModel->find($id);
        
        if (!$operational_hour) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Operational hour not found'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $operational_hour
        ]);
    }

    // PUT /api/operational-hours/{id}
    public function update($id)
    {
        $data = $this->request->getJSON(true);

        $updated = $this->operationalHourModel->update($id, [
            'start_day' => (string) ($data['start_day'] ?? ''),
            'end_day'   => (string) ($data['end_day'] ?? ''),
            'time_open' => (string) ($data['time_open'] ?? ''),
            'time_close'=> (string) ($data['time_close'] ?? '')
        ]);

        if (!$updated) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => false,
                'message' => 'Failed to update operational hour'
            ]);
        }

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Operational hour updated successfully'
        ]);
    }
}