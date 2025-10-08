<?php

namespace App\Controllers\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;



class banners extends General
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

        $this->data['title'] = "Banners";
        $Banners = new \App\Models\Banners();
        $this->data['Dataset'] = $Banners
            ->select()
            ->orderBy('id', 'DESC')->findAll();

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];
        return view('admin/cms/banners/index', $this->data);
    }
    public function create()
    {

        $this->data['title'] = "Banners";

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];

        return view('admin/cms/banners/create', $this->data);
    }
     public function view($id)
    {

        try {
            $Banners = new \App\Models\Banners();

            if (!$Banners = $Banners->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "CMS";
            $this->data['banners'] = $Banners;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];
            return view('admin/cms/banners/view', $this->data);
        } catch (\Exception $e) {
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }
    public function update($id)
    {

        try {
            $Banners = new \App\Models\Banners();

            if (!$Banners = $Banners->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "CMS";
            $this->data['banners'] = $Banners;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];
            return view('admin/cms/banners/update', $this->data);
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
