<?php

namespace App\Controllers\admin\master;

use App\Controllers\General;
use App\Models\Create_profile;
use CodeIgniter\API\ResponseTrait;

class RequestListMangement extends General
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
        $userRequestModel = new \App\Models\UserRequest();
        $Dataset = $userRequestModel->orderBy('id', 'DESC')->findAll();
        $this->data['title'] = "Request Profile Management";
        $this->data['Dataset'] = $Dataset;
        return view('admin/users/request_list', $this->data);
    }

    public function viewProfile($request_id)
    {
        $session = session();

        $requestModel = new \App\Models\UserRequest();
        $profileModel = new \App\Models\Create_profile();
        $profile = $requestModel->find($request_id);

        $this->data['title'] = "Request Profile Management";
        $this->data['profile'] = $profile;


        $requestDetails = $requestModel->find($request_id);
        if (!$requestDetails) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Request not found");
        }


        $requestToProfile = $profileModel->find($requestDetails->profile_id);
        $requestFromProfile = $profileModel->where('user_id', $requestDetails->user_id)->first();

        if (!$requestToProfile || !$requestFromProfile) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Profile data not found");
        }

        $this->data['requestDetails'] = $requestDetails;
        $this->data['requestToProfile'] = $requestToProfile;
        $this->data['requestFromProfile'] = $requestFromProfile;
        $this->data['session'] = $session;

        return view('admin/users/request_profile', $this->data);
    }

    public function update_request()
    {
        $requestModel = new \App\Models\UserRequest();
        $session = session();

        $id = $this->request->getPost('id'); // Get request ID
        $status = $this->request->getPost('status'); // Get new status

        try {
            $request = $requestModel->where('id', $id)->first();

            if (!$request) {
                $session->setFlashdata('error', 'Request not found.');
                return redirect()->back();
            }

            // Update request status
            $requestModel->update($id, ['status' => $status]);

            if ($status === 'accepted') {
                $session->setFlashdata('success', 'Request has been approved.');

                // Ensure Profile B (requested-to user) also sees User A
                $existingRequest = $requestModel
                    ->where('user_id', $request->profile_id) // Reverse relation
                    ->where('profile_id', $request->user_id)
                    ->first();

                if (!$existingRequest) {
                    $requestModel->insert([
                        'user_id' => $request->profile_id,  // Profile B now sees User A
                        'profile_id' => $request->user_id,
                        'status' => 'accepted'
                    ]);
                } else {
                    $requestModel->update($existingRequest->id, ['status' => 'accepted']);
                }
            } elseif ($status === 'denied') {
                $session->setFlashdata('success', 'Request has been denied.');
            }

            return redirect()->to('admin/management/request_list');
        } catch (\Exception $e) {
            $session->setFlashdata('error', $e->getMessage());
            return redirect()->back();
        }
    }

    public function delete_request()
    {
        try {
            $rules = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[user_requests.id]",
                    'errors' => [
                        'is_not_unique' => "Request not found."
                    ],
                ],
            ];

            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $UserRequest = new \App\Models\UserRequest();
                $query = $UserRequest->where('id', $id)->delete();

                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Request deleted successfully."
                    ]);
                }

                throw new \Exception("Unable to delete data.");
            } else {
                throw new \Exception("Invalid data.");
            }
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'msg' => $e->getMessage(),
            ]);
        }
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
