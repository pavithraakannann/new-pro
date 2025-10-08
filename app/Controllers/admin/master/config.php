<?php

namespace App\Controllers\admin\master;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;



class config extends General
{
    use ResponseTrait;

    public function __construct()
    {
        helper(['form']);
        parent::__construct();
    }

    public function index()
    {
        helper('text');

        $this->data['title'] = "Roles";
        $Config = new \App\Models\Config();
        $this->data['Dataset'] = $Config
            ->select()
            ->orderBy('id', 'DESC')->findAll();

        $this->data['Options'] = [
            'visiblity' => [
                '' => 'Visiblity',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];
        return view('admin/all-master/config/index', $this->data);
    }
    public function new()
    {

        $this->data['title'] = "Events";

        $this->data['Options'] = [
            'visiblity' => [
                '' => 'Visiblity',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];

        return view('admin/all-master/config/create', $this->data);
    }
    public function edit($id)
    {

        try {
            $Config = new \App\Models\Config();

            if (!$SubRole = $Config->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "Events CMS";
            $this->data['item'] = $SubRole;


            return view('admin/all-master/config/update', $this->data);
        } catch (\Exception $e) {
            
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }

    private function handle_exception(\Exception $e)
    {
        $data = ['status' => 'bad'];
        $data['message'] = $e->getMessage();
        $errors = $this->validator->getErrors();
        if (count($errors) > 0) {
            $data['errors'] = $errors;
        } else {
            $data['errors'] = $e->getMessage();
        }
        return $this->respond($data);
    }

    public function create()
    {
        try {

            $rules  = [
                'key' => [
                    'label' => 'Key',
                    'rules' => "trim|alpha_dash|required|min_length[2]|max_length[100]|is_unique[config.key_name]",
                ],

                'value' => [
                    'label' => 'Value',
                    'rules' => "trim|required|max_length[500]",
                ],
            ];
            if ($this->validate($rules)) {

                $Config = new \App\Models\Config();


                $data = [
                    'key_name' =>  $this->request->getPost('key'),
                    'key_value' => $this->request->getPost('value'),
                ];


                $query = $Config->insert($data);

                $this->session->setFlashdata('success', 'Created a Key successfully');



                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Stored data successfully."
                    ]);
                }
                throw new \Exception("Unable to store data");
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }
    public function update()
    {
        try {

            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[config.id]",
                    'errors' => [
                        'is_not_unique' => "Related Role not founded"
                    ],
                ],
                'key' => [
                    'label' => 'Key',
                    'rules' => "trim|required|alpha_dash|min_length[2]|max_length[100]|is_unique[config.key_name,id,{id}]",
                ],

                'value' => [
                    'label' => 'Value',
                    'rules' => "trim|required|max_length[500]",
                ],

            ];
            if ($this->validate($rules)) {
                $Config = new \App\Models\Config();
                $id = $this->request->getPost("id");

               
               
                $update = [
                    'key_name' =>  $this->request->getPost('key'),
                    'key_value' => $this->request->getPost('value'),
                ];

                $query = $Config->where('id', $id)->set($update)->update();

                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Updated  data successfully."
                    ]);
                }
                throw new \Exception("Unable to store data");
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            
            return $this->handle_exception($e);
        }
    }

    public function delete()
    {
        try {

            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[config.id]",
                    'errors' => [
                        'is_not_unique' => "Related Role not founded"
                    ],
                ],
            ];
            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                
                $Config = new \App\Models\Config();


                $query = $Config->where('id', $id)->delete();
                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Data Deleted successfully."
                    ]);
                }
                throw new \Exception("Unable to store data");
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }
}
