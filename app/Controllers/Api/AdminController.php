<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class AdminController extends BaseController
{
    protected $adminModel;
    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    
    // GET /api/admins
    public function index()
    {
        $data = $this->adminModel->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data'   => $data
        ]);
    }


    // GET /api/admins/{id}
    public function show($id)
    {
        $admin = $this->adminModel->find($id);

        if (!$admin) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Admin not found'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $admin
        ]);
    }


    // POST /api/admins
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        $this->adminModel->insert([
            'username' => $data['username'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT)
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status'  => true,
            'message' => 'Admin created'
        ]);
    }


    // PUT /api/admins/{id}
    public function update($id)
    {
        $data = $this->request->getJSON(true);

        $updated = $this->adminModel->update($id, [
            'username' => $data['username'] ?? '',
            'password' => password_hash($data['password'] ?? '', PASSWORD_DEFAULT)
        ]);

        if (!$updated) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => false,
                'message' => 'Failed to update admin'
            ]);
        }

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Admin updated successfully'
        ]);
    }

    // DELETE /api/admins/{id}
    public function delete($id)
    {
        $admin = $this->adminModel->find($id);

        if (!$admin) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Admin not found'
            ]);
        }

        $this->adminModel->delete($id);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Admin deleted'
        ]);
    }
}
