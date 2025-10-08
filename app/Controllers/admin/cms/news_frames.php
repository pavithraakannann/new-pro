<?php

namespace App\Controllers\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;



class news_frames extends General
{
    use ResponseTrait;
    public $GALLERY_PATH;

    public function __construct()
    {
        helper(['form']);
        parent::__construct();

        $this->GALLERY_PATH = ROOTPATH . 'public/uploads/news-frames/';
    }

    public function index()
    {
        helper('text');

        $this->data['title'] = "News Frames";
        $Blogs = new \App\Models\NewsFrames();
        $this->data['Dataset'] = $Blogs
            ->select()
            ->orderBy('id', 'DESC')->findAll();

        $this->data['Options'] = [
            'visiblity' => [
                '' => 'Visiblity',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];
        return view('admin/cms/newsframes/index', $this->data);
    }
    public function create()
    {

        $this->data['title'] = "News Frames";

        $this->data['Options'] = [
            'visiblity' => [
                '' => 'Visiblity',
                'Public' => 'Public',
                'Private' => 'Private'
            ]
        ];

        return view('admin/cms/newsframes/create', $this->data);
    }
    public function update($id)
    {

        try {
            $NewsFrames = new \App\Models\NewsFrames();

            if (!$NewsFrame = $NewsFrames->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "News Frames";
            $this->data['data'] = $NewsFrame;

            $this->data['Options'] = [
                'visiblity' => [
                    '' => 'Visiblity',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];


            return view('admin/cms/newsframes/update', $this->data);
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
