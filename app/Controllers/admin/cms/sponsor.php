<?php

namespace App\Controllers\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;



class sponsor extends General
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

        $this->data['title'] = "Sponsors";
        $Blogs = new \App\Models\SponserImage();
        $this->data['Dataset'] = $Blogs
            ->select()
            ->orderBy('id', 'DESC')->findAll();

            

        $this->data['Options'] = [
            'status' => ['inactive' => "Inactive", 'active' => "Active"],
            'sponsorname' => [
                'Sidebar ads',
                'Home Page Center Banner',
                'Home Page Top Banners',
                'Directory Landing Page',
                'Directory Search Page Left sidebar',
                'Detailed News Top Banners',
                'Detailed News Middle Banners',
                'Detailed News Bottom Banners',
                'Directory Search Page Right sidebar',
            ],

        ];
        return view('admin/cms/sponsor/index', $this->data);
    }
    public function create()
    {

        $this->data['title'] = "Sponsors";

        $this->data['Options'] = [
            'status' => ['active' => "Active", 'inactive' => "Inactive",],
            'sponsorname' => [
                'Sidebar ads',
                'Home Page Center Banner',
                'Home Page Top Banners',
                'Directory Landing Page',
                'Directory Search Page Left sidebar',
                'Detailed News Top Banners',
                'Detailed News Middle Banners',
                'Detailed News Bottom Banners',
                'Directory Search Page Right sidebar',
            ],
            'payment_status' => ['paid' => "Paid", 'not paid' => "Not Paid"],

        ];

        return view('admin/cms/sponsor/create', $this->data);
    }
    public function update($id)
    {

        try {
            $SponserImage = new \App\Models\SponserImage();

            if (!$Blog = $SponserImage->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "Sponsors CMS";
            $this->data['item'] = $Blog;

            $this->data['Options'] = [
                'status' => ['inactive' => "Inactive", 'active' => "Active"],
                'sponsorname' => [
                    'Sidebar ads',
                    'Home Page Center Banner',
                    'Home Page Top Banners',
                    'Directory Landing Page',
                    'Directory Search Page Left sidebar',
                    'Detailed News Top Banners',
                    'Detailed News Middle Banners',
                    'Detailed News Bottom Banners',
                    'Directory Search Page Right sidebar',

                ],
                'payment_status' => ['paid' => "Paid", 'not paid' => "Not Paid"],

            ];
            return view('admin/cms/sponsor/update', $this->data);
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
