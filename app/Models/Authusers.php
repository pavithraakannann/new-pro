<?php

namespace App\Models;

use CodeIgniter\Model;

class Authusers extends Model
{
    protected $table      = 'auth_users';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';


    protected $allowedFields = ['username', 'fname',
    // 'gender', 'religion', 
    'telephone', 'about', "location", 'profile_url', 'email', 'password', 'user_role', 'sub_role', 'is_logged', 'token', 'country', 'conn_id', 'in_active'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
