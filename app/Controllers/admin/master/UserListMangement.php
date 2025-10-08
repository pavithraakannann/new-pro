<?php

namespace App\Controllers\admin\master;

use App\Controllers\General;
use App\Models\Authusers;
use CodeIgniter\API\ResponseTrait;


class UserListMangement extends General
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
        $authusers = new Authusers();
        $Dataset = $authusers->findAll();
        $this->data['title'] = "User List Management";
        $this->data['Dataset'] = $Dataset;
        $this->data['Options'] = [
            'subroles' => $this->generate_subroles(),
            'in_active ' => [
                0 => "Inactive",
                1 => "Active"
            ]
        ];


        return view('admin/users/userlist_management', $this->data);
    }
    
    public function delete_user()
{
    $id = $this->request->getPost('id');

    if (!$id) {
        return $this->fail('Invalid request: Missing user ID');
    }

    $authusers = new \App\Models\Authusers();

    $user = $authusers->find($id);
    if (!$user) {
        return $this->failNotFound('User not found');
    }

    if ($authusers->delete($id)) {
        return $this->respond([
            'status' => 'success',
            'message' => 'User deleted successfully',
        ]);
    }

    return $this->fail('Failed to delete user');
}

public function update_user()
{
    $id = $this->request->getPost('id');
    $status = $this->request->getPost('in_active');

    if (!$id || !in_array($status, ['0', '1'], true)) {
        return $this->fail('Invalid input data');
    }

    $authusers = new \App\Models\Authusers();

    if (!$authusers->find($id)) {
        return $this->failNotFound('User not found');
    }

    if ($authusers->update($id, ['in_active' => $status])) {
        return $this->respond([
            'status' => 'success',
            'message' => 'User status updated successfully',
        ]);
    }

    return $this->fail('Failed to update user status');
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
