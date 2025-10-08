<?php

namespace App\Controllers\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;



class howitworks extends General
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

        $this->data['title'] = "How it works";
        $Howitworks = new \App\Models\Howitworks();
        $this->data['Dataset'] = $Howitworks
            ->select()
            ->orderBy('id', 'DESC')->findAll();

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];
        return view('admin/cms/howitworks/index', $this->data);
    }
    public function create()
    {

        $this->data['title'] = "Howitworks";

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];

        return view('admin/cms/howitworks/create', $this->data);
    }
     public function view($id)
    {

        try {
            $Howitworks = new \App\Models\Howitworks();

            if (!$Howitworks = $Howitworks->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "CMS";
            $this->data['howitworks'] = $Howitworks;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];
            return view('admin/cms/howitworks/view', $this->data);
        } catch (\Exception $e) {
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }
    public function update($id)
    {

        try {
            $Howitworks = new \App\Models\Howitworks();

            if (!$Howitworks = $Howitworks->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "CMS";
            $this->data['howitworks'] = $Howitworks;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];
            return view('admin/cms/howitworks/update', $this->data);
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
}
