<?php

namespace App\Models;

use CodeIgniter\Model;

class Config extends Model
{
    protected $table      = 'config';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['key_name', 'key_value'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
