<?php

namespace App\Controllers\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;



class events extends General
{
    use ResponseTrait;
    public   $GALLERY_PATH;

    public function __construct()
    {
        helper(['form']);
        parent::__construct();

        $this->GALLERY_PATH = ROOTPATH . 'public/uploads/event-gallery/';
    }

    public function index()
    {
        helper('text');

        $this->data['title'] = "Events";
        $Blogs = new \App\Models\Events();
        $this->data['Dataset'] = $Blogs
            ->select()
            ->orderBy('created_on', 'DESC')->findAll();

        $this->data['Options'] = [
            'visiblity' => [
                '' => 'Visiblity',
                'Public' => 'Public',
                'Private' => 'Private'
            ],
        ];
        return view('admin/cms/events/index', $this->data);
    }
    public function create()
    {

        $this->data['title'] = "Events";

        $this->data['Options'] = [
            'visiblity' => [
                '' => 'Visiblity',
                'Public' => 'Public',
                'Private' => 'Private'
            ],
            'uuid' => \Ramsey\Uuid\Uuid::uuid4()
        ];

        return view('admin/cms/events/create', $this->data);
    }
    public function update($id)
    {

        try {
            $Blogs = new \App\Models\Events();

            if (!$Blog = $Blogs->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "Events CMS";
            $this->data['blog'] = $Blog;

            $this->data['Options'] = [
                'visiblity' => [
                    '' => 'Visiblity',
                    'Public' => 'Public',
                    'Private' => 'Private'
                ]
            ];


            return view('admin/cms/events/update', $this->data);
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

    public function gallery($id)
    {
        try {
            $Blogs = new \App\Models\Events();
            $EventGallery = new \App\Models\EventGallery();

            if (!$Blog = $Blogs->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }


            $this->data['title'] = "Events Gallery";
            $this->data['id'] = $Blog->id;
            $this->data['Dataset'] = $EventGallery->where('event_id', $Blog->id)->get()->getResult();




            return view('admin/cms/events/gallery', $this->data);
        } catch (\Exception $e) {
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function create_gallery()
    {
        try {

            $rules  = [
                'imagefile.*' => [
                    'label' => "Event Image",
                    'rules' => "uploaded[imagefile]",
                ],
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[events.id]",
                    'errors' => [
                        'is_not_unique' => "Related Event not founded"
                    ],
                ],
            ];
            if ($this->validate($rules)) {

                $id = $this->request->getPost('id');
                $Mimes = new \Config\Mimes();



                if ($imagefile = $this->request->getFiles()) {
                    foreach ($imagefile['imagefile'] as $img) {
                        if (!$img->isValid()) {
                            throw new \Exception("Invalid image file");
                        }
                        if (!$img->getSize() > 1080) {
                            throw new \Exception("Invalid image Size");
                        }
                        $mimeType = $Mimes->guessTypeFromExtension($img->guessExtension());


                        if (!preg_match('/^image\//', $mimeType)) {
                            throw new \Exception("Invalid image file");
                        }

                        $newName = $img->getRandomName();
                        $img->move($this->GALLERY_PATH, $newName);

                        $EventGallery = new \App\Models\EventGallery();

                        $query = $EventGallery->insert([
                            'event_id' => $id,
                            'image' => $newName,
                        ]);

                        if (!$query) {
                            throw new \Exception("Failed to store image");
                        }
                    }
                }



                return $this->respond([
                    'status' => "success",
                    'msg' => "Stored data successfully."
                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }
    public function delete_gallery()
    {
        try {

            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[event_gallery.id]",
                    'errors' => [
                        'is_not_unique' => "Related Gallery Image not founded"
                    ],
                ],
            ];


            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $EventGallery = new \App\Models\EventGallery();

                $oldimage = $EventGallery->where('id', $id)->first()->image;
                $imagePATH = $this->GALLERY_PATH . $oldimage;

                $oldfile = new \CodeIgniter\Files\File($imagePATH);
                if ($oldfile->isFile()) {
                    unlink($imagePATH);
                }


                $query = $EventGallery->where('id', $id)->delete();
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
