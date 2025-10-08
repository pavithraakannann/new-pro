<?php

namespace App\Controllers\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;



class recentcouples extends General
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

        $this->data['title'] = "Recentcouples";
        $Recentcouples = new \App\Models\Recentcouples();
        $this->data['Dataset'] = $Recentcouples
            ->select()
            ->orderBy('id', 'DESC')->findAll();

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];
        return view('admin/cms/recentcouples/index', $this->data);
    }
    public function create()
    {

        $this->data['title'] = "Recentcouples";

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];

        return view('admin/cms/recentcouples/create', $this->data);
    }
     public function view($id)
    {

        try {
            $Recentcouples = new \App\Models\Recentcouples();

            if (!$Recentcouples = $Recentcouples->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "CMS";
            $this->data['recentcouples'] = $Recentcouples;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];
            return view('admin/cms/recentcouples/view', $this->data);
        } catch (\Exception $e) {
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }
    public function update($id)
    {

        try {
            $Recentcouples = new \App\Models\Recentcouples();

            if (!$Recentcouples = $Recentcouples->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "CMS";
            $this->data['recentcouples'] = $Recentcouples;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];
            return view('admin/cms/recentcouples/update', $this->data);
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
