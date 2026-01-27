<?php

namespace App\Models;

use CodeIgniter\Model;

class CollectionModel extends Model
{
    protected $table = 'collection';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'category_id',
        'name',
        'desc',
        'image',
        'video_url'
    ];

    protected $useTimestamps = true;

    public function getAllWithCategory()
    {
        return $this->select('
                collection.id,
                collection.name,
                collection.desc,
                collection.image,
                collection.video_url,
                category.id as category_id,
                category.name as category_name
            ')
            ->join('category', 'category.id = collection.category_id')
            ->findAll();
    }

    public function getByIdWithCategory($id)
    {
        return $this->select('
                collection.id,
                collection.name,
                collection.desc,
                collection.image,
                collection.video_url,
                category.id as category_id,
                category.name as category_name
            ')
            ->join('category', 'category.id = collection.category_id')
            ->where('collection.id', $id)
            ->first();
    }
}
