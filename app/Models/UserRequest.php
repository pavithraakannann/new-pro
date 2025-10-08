<?php

namespace App\Models;

use CodeIgniter\Model;

class UserRequest extends Model
{
    protected $table      = 'user_requests';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['user_id', 'user_name', 'profile_id', 'profile_user_id', 'profile_name', 'status'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
