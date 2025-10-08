<?php

namespace App\Controllers\admin;

use App\Controllers\General;
use App\Models\UserModel;
use App\Models\PropertyType;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\Create_profile;

class admin extends General
{

    public function __construct()
    {
        parent::__construct();
    }
    
    public function index()
    {
        return $this->dashboard();
    }

    public function dashboard()
    {
        $this->data['title'] = "Dashboard";

        $Create_profile = new Create_profile();

        $query = "SELECT count(id) as total,
        COUNT( CASE WHEN visibility = 1 THEN 1 ELSE NULL END) as Accepted,
        COUNT( CASE WHEN visibility = 2 THEN 1 ELSE NULL END) as Pending
        FROM create_profile";

        $row = $this->db->query($query)->getRow();

        $this->data['total'] = $row->total;
        $this->data['Accepted'] = $row->Accepted;
        $this->data['Pending'] = $row->Pending;

        return view('admin/dashboard', $this->data);
    }
public function getProfilesByMonth()
    {
        $Create_profile = new Create_profile();
        
        $query = "SELECT DATE_FORMAT(created_on, '%m-%Y') AS month, COUNT(id) as total
                  FROM create_profile
                  GROUP BY month
                  ORDER BY month ASC";
        
        $results = $this->db->query($query)->getResult();
        
        $data = [];
        $categories = [];
        
        foreach ($results as $row) {
            $categories[] = $row->month;
            $data[] = $row->total;
        }
        
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $data,
            'categories' => $categories
        ]);
    }
    public function agent_management()
    {
        $userModel = new UserModel();
        $agentData = $userModel->where('user_role', 2)->findAll();
        $this->data['title'] = "Agent Management";
        $this->data['user'] = $agentData;
        return view('admin/users/agent_management', $this->data);
    }

    public function client_management()
    {
        $userModel = new UserModel();
        $allUserData = $userModel->where('user_role', 3)->findAll();
        $this->data['title'] = "Client Management";
        $this->data['user'] = $allUserData;
        return view('admin/users/client_management', $this->data);
    }

    public function admin_exception(\Throwable $e)
    {
        $this->data['message'] = $e->getMessage();
        $this->data['title'] = $e->getMessage();
        return view('errors/html/admin_exception', $this->data);
    }
}