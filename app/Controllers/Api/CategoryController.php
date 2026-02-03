<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    
    // GET /api/categories
    public function index()
    {
        $data = $this->categoryModel->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data'   => $data
        ]);
    }


    // GET /api/categories/{id}
    public function show($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Category not found'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $category
        ]);
    }


    // POST /api/categories
    public function create()
    {
        $data = $this->request->getJSON(true);

        $rules = [
            'name' => 'required|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => false,
                'errors'  => $this->validator->getErrors()
            ]);
        }

        $this->categoryModel->insert([
            'name' => $data['name']
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status'  => true,
            'message' => 'Category created'
        ]);
    }


    // PUT /api/categories/{id}
    public function update($id)
    {
        $data = $this->request->getJSON(true);

        $updated = $this->categoryModel->update($id, [
            'name' => $data['name'] ?? ''
        ]);

        if (!$updated) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => false,
                'message' => 'Failed to update category'
            ]);
        }

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Category updated successfully'
        ]);
    }

    // DELETE /api/categories/{id}
    public function delete($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Category not found'
            ]);
        }

        $this->categoryModel->delete($id);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Category deleted'
        ]);
    }
}
