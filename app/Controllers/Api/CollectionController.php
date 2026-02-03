<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CollectionModel;
use App\Models\CategoryModel;

class CollectionController extends BaseController
{
    protected $collectionModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->collectionModel = new CollectionModel();
        $this->categoryModel   = new CategoryModel();
    }

    
    // GET /api/collections
    public function index()
    {
        $data = $this->collectionModel->getAllWithCategory();

        return $this->response->setJSON([
            'status' => true,
            'data'   => $data
        ]);
    }


    // GET /api/collections/{id}
    public function show($id)
    {
        $collection = $this->collectionModel->getByIdWithCategory($id);

        if (!$collection) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Collection not found'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $collection
        ]);
    }


    // POST /api/collections
    public function create()
    {
        $rules = [
            'category_id' => 'required|is_not_unique[category.id]',
            'name'        => 'required|min_length[3]',
            'desc'        => 'required',
            'image'       => 'uploaded[image]|max_size[image,2048]|is_image[image]',
            'video_url'   => 'permit_empty|valid_url'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $image = $this->request->getFile('image');

        $imageName = $image->getRandomName();

        $image->move(WRITEPATH . 'uploads/collections', $imageName);

        $this->collectionModel->insert([
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'desc'        => $this->request->getPost('desc'),
            'image'       => $imageName,
            'video_url'   => $this->request->getPost('video_url'),
        ]);

        return $this->response->setStatusCode(201)->setJSON([
            'status'  => true,
            'message' => 'Collection created'
        ]);
    }

    // PUT /api/collections/{id}
    public function update($id)
    {
        $collection = $this->collectionModel->find($id);

        if (!$collection) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Collection not found'
            ]);
        }

        $rules = [
            'category_id' => 'required|is_not_unique[category.id]',
            'name'        => 'required|min_length[3]',
            'desc'        => 'required',
            'image'       => 'permit_empty|is_image[image]|max_size[image,2048]',
            'video_url'   => 'permit_empty|valid_url'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $image     = $this->request->getFile('image');
        $imageName = $collection['image'];

        if ($image && $image->isValid() && !$image->hasMoved()) {

            $oldPath = WRITEPATH . 'uploads/collections/' . $collection['image'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }

            $imageName = $image->getRandomName();
            $image->move(WRITEPATH . 'uploads/collections', $imageName);
        }

        $this->collectionModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'desc'        => $this->request->getPost('desc'),
            'image'       => $imageName,
            'video_url'   => $this->request->getPost('video_url'),
        ]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Collection updated'
        ]);
    }


    // DELETE /api/collections/{id}
    public function delete($id)
    {
        $collection = $this->collectionModel->find($id);

        if (!$collection) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => false,
                'message' => 'Collection not found'
            ]);
        }

        if (!empty($collection['image'])) {
            $imagePath = 'uploads/collections/' . $collection['image'];

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $this->collectionModel->delete($id);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Collection deleted'
        ]);
    }
}
