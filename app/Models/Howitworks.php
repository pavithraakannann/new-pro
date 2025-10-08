<?php

namespace App\Models;

use CodeIgniter\Model;

class Howitworks extends Model
{
    protected $table      = 'howitworks';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['slug', 'meta_title', 'meta_description', 'heading1', 'content1', 'hero_image1', 'heading2', 'content2', 'hero_image2', 'heading3', 'content3', 'hero_image3', 'heading4', 'content4', 'hero_image4', 'heading5', 'content5', 'hero_image5', 'heading6', 'content6', 'hero_image6', 'visibility'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
