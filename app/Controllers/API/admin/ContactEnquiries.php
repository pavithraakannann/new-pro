<?php

namespace App\Controllers\API\admin;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use App\Models\Contact_enquiries;
use App\Models\Enquiries;

class ContactEnquiries extends General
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
    
   
    
     public function delete_contact_us()
    {
        try {
            $rules = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "required|is_not_unique[contact_enquiries.id]",
                    'errors' => ['is_not_unique' => "Related lead not found"]
                ],
            ];

            if (!$this->validate($rules)) {
                return $this->respond(['status' => "error", 'errors' => $this->validator->getErrors()]);
            }

            $id = $this->request->getPost("id");
            $Contact_enquiries = new Contact_enquiries();

            if ($Contact_enquiries->where('id', $id)->delete()) {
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