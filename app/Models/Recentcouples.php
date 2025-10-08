<?php

namespace App\Models;

use CodeIgniter\Model;

class Recentcouples extends Model
{
    protected $table      = 'recentcouples';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['slug', 'meta_title', 'meta_description',  'profile_img', 'visibility'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
