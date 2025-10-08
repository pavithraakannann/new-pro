<?php

namespace App\Controllers\API\admin;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use App\Models\Enquiries;

class Services extends General
{
    use ResponseTrait;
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
        return view('admin/dashboard', $this->data);
    }
    
  
    
      public function delete_service_enquiry()
    {
        try {
            $rules = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "required|is_not_unique[enquiries.id]",
                    'errors' => ['is_not_unique' => "Related lead not found"]
                ],
            ];

            if (!$this->validate($rules)) {
                return $this->respond(['status' => "error", 'errors' => $this->validator->getErrors()]);
            }

            $id = $this->request->getPost("id");
            $Enquiries = new Enquiries();

            if ($Enquiries->where('id', $id)->delete()) {
                return $this->respond(['status' => "success", 'msg' => "Data Deleted successfully."]);
            } else {
                return $this->respond(['status' => "error", 'errors' => "Failed to delete the Data."]);
            }
        } catch (\Exception $e) {
            return $this->respond(['status' => "error", 'errors' => $e->getMessage()]);
        }
    }

    private function handle_exception(\Exception $e)
    {
        $data = ['status' => 'bad'];
        $data['message'] = $e->getMessage();

        $data['errors'] = $e->getMessage();

        return $this->respond($data);
    }
    
}