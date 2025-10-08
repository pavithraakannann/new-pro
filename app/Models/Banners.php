<?php

namespace App\Models;

use CodeIgniter\Model;

class Banners extends Model
{
    protected $table      = 'banners';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['slug', 'heading', 'heading1', 'meta_title', 'meta_description', 'content', 'hero_image', 'hero_image1', 'hero_image2', 'visibility'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
