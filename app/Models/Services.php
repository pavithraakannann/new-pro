<?php

namespace App\Models;

use CodeIgniter\Model;

class Services extends Model
{
    protected $table      = 'services';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['slug', 'heading', 'content', 'meta_title', 'banner_image', 'banner_sub_heading', 'meta_description', 'intro_heading', 'intro_sub_heading', 'intro_description', 'gallery_heading', 'gallery_sub_heading', 'hero_image', 'video', 'intro_image', 'slider_image', 'visibility', 'sub_image'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
