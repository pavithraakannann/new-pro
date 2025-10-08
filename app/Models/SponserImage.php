<?php

namespace App\Models;

use CodeIgniter\Model;

class SponserImage extends Model
{
    protected $table      = 'sponsers';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'object';


    protected $allowedFields = ['name', 'sponser_name', 'image', 'status', 'link', 'order', 'payment_status'];

    protected $useTimestamps = true;


    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $dateFormat = 'datetime';
}
