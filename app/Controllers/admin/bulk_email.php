<?php

namespace App\Controllers\admin;

use App\Controllers\General;
use App\Models\UserModel;
use App\Models\PropertyType;
use CodeIgniter\HTTP\RequestInterface;
use App\Models\News;

class bulk_email extends General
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

        $news = new News();

        $query = "SELECT count(id) as total,
        COUNT( CASE WHEN status = 1 THEN 1 ELSE NULL END) as active,
        COUNT( CASE WHEN status = 0 THEN 1 ELSE NULL END) as inactive
        FROM news";

        $row = $this->db->query($query)->getRow();

        $this->data['total'] = $row->total;
        $this->data['active'] = $row->active;
        $this->data['inactive'] = $row->inactive;

        return view('admin/dashboard', $this->data);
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
