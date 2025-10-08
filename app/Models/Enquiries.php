<?php

namespace App\Models;

use CodeIgniter\Model;

class Enquiries extends Model
{
    protected $table      = 'enquiries';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['name', 'email', 'telephone', 'service', 'subject', 'comments'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
}
