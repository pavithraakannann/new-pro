<?php

namespace App\Controllers\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;



class testimonial extends General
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

        $this->data['title'] = "Testimonial";
        $Testimonial = new \App\Models\Testimonial();
        $this->data['Dataset'] = $Testimonial
            ->select()
            ->orderBy('id', 'DESC')->findAll();

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];
        return view('admin/cms/testimonial/index', $this->data);
    }
    public function create()
    {

        $this->data['title'] = "Testimonial";

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];

        return view('admin/cms/testimonial/create', $this->data);
    }
     public function view($id)
    {

        try {
            $Testimonial = new \App\Models\Testimonial();

            if (!$Testimonial = $Testimonial->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "CMS";
            $this->data['testimonial'] = $Testimonial;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];
            return view('admin/cms/testimonial/view', $this->data);
        } catch (\Exception $e) {
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }
    public function update($id)
    {

        try {
            $Testimonial = new \App\Models\Testimonial();

            if (!$Testimonial = $Testimonial->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "CMS";
            $this->data['testimonial'] = $Testimonial;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];
            return view('admin/cms/testimonial/update', $this->data);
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
