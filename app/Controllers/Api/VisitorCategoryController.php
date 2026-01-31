<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\VisitorCategoryModel;

class VisitorCategoryController extends BaseController
{
    protected $visitorCategoryModel;

    public function __construct()
    {
        $this->visitorCategoryModel = new VisitorCategoryModel();
    }

    
    // GET /api/visitor-categories
    public function index()
    {
        $data = $this->visitorCategoryModel->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data'   => $data
        ]);
    }


    // GET /api/visitor-categories/{id}
    public function show($id)
    {
        $visitor_category = $this->visitorCategoryModel->find($id);

        if (!$visitor_category) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Visitor category not found'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $visitor_category
        ]);
    }


    // POST /api/visitor-categories
    public function create()
    {
        $rules = [
            'name' => 'required|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $this->visitorCategoryModel->insert([
            'name' => $this->request->getPost('name')
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status'  => true,
            'message' => 'Visitor category created'
        ]);
    }


    // PUT /api/categories/{id}
    public function update($id)
    {
        $visitor_category = $this->visitorCategoryModel->find($id);

        if (!$visitor_category) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Visitor category not found'
            ]);
        }

        $this->visitorCategoryModel->update($id, [
            'name' => $this->request->getRawInput()['name'] ?? $visitor_category['name']
        ]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Visitor category updated'
        ]);
    }

    // DELETE /api/visitor-categories/{id}
    public function delete($id)
    {
        $visitor_category = $this->visitorCategoryModel->find($id);

        if (!$visitor_category) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Visitor category not found'
            ]);
        }

        $this->visitorCategoryModel->delete($id);
        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Visitor category deleted'
        ]);
    }
}
