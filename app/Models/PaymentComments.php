<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentComments extends Model
{
    protected $table      = 'directory_payments_comments';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['dir_id', 'posted_by', 'comments',];

    protected $useTimestamps = true;
    protected $createdField  = 'created_on';
    protected $updatedField  = 'updated_on';
    protected $dateFormat = 'datetime';
} 
 