<?php

namespace App\Models;

use CodeIgniter\Model;

class Projects extends Model
{
    protected $table      = 'projects';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['slug', 'heading', 'content', 'meta_title', 'meta_description',  'hero_image', 'visibility'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
