<?php

namespace App\Controllers\admin\master;

use App\Controllers\General;
use App\Models\Create_profile;
use CodeIgniter\API\ResponseTrait;


class ProfileManagement extends General
{
    use ResponseTrait;

    public function __construct()
    {
        helper(['form']);
        parent::__construct();
    }
    public function index()
    {
        return $this->dashboard();
    }
    public function dashboard()
    {
        $create_profile = new Create_profile();
        $Dataset = $create_profile->findAll();
        $this->data['title'] = "User Profile Management";
        $this->data['Dataset'] = $Dataset;
        


        return view('admin/users/profile_management', $this->data);
    }
    

    private function generate_subroles()
    {
        $SubRoles = new \App\Models\SubRoles();

        $arrayOfObjects = $SubRoles->select('id,name')->get()->getResult();
        $associativeArray = [];

        foreach ($arrayOfObjects as $object) {
            $associativeArray[$object->id] = $object->name;
        }
        return $associativeArray;
    }


}
