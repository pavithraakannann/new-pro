<?php

namespace App\Models;

use CodeIgniter\Model;

class Highlights extends Model
{
    protected $table      = 'highlights';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['slug', 'heading', 'heading1', 'content', 'meta_title', 'meta_description', 'hero_image', 'hero_image1', 'visibility'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
