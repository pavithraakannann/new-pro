<?php

namespace App\Controllers\API\admin\cms;


use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use DateTime;

class news_frames extends General
{
    use ResponseTrait;

    public function __construct()
    {
        parent::__construct();
    }

    public function create()
    {
        try {

            $rules  = [

                'name' => [
                    'label' => 'Frame Name',
                    'rules' => "trim|required|min_length[3]|max_length[100]",
                ], 'url' => [
                    'label' => 'Frame Url',
                    'rules' => "valid_url_strict",
                ],

                'hero_image' => [
                    'label' => "Display Image",
                    'rules' => "uploaded[hero_image]|max_size[hero_image,1048]|is_image[hero_image]",
                ],


                'visiblity' => [
                    'label' => " Visiblity",
                    'rules' => "required|in_list[Public,Private]",
                ],

            ];
            if ($this->validate($rules)) {
                $NewsFrames = new \App\Models\NewsFrames();


                $imagename = $this->uploadImage('hero_image');
                if (!$imagename) {
                    throw new \Exception("Upload Image failed to save");
                }


                $data = [
                    'name' => $this->request->getPost('name'),
                    'url' => $this->request->getPost('url'),
                    'hero_image' => $imagename,
                    'visibility' => $this->request->getPost('visiblity')
                ];


                // if ($this->request->getPost('visiblity') === 'Public') {
                //     $NewsFrames->where('id !=', 0)->set(['visibility' => 'Private'])->update();
                //     $data['visibility'] = 'Public';
                // }

                $query = $NewsFrames->insert($data);

                $this->session->setFlashdata('success', 'Created a Event successfully');



                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Stored data successfully."
                    ]);
                }
                throw new \Exception("Unable to store data");
            } else {
                throw new \Throwable("Invalid data");
            }
        } catch (\Throwable $e) {
            return $this->handle_exception($e);
        }
    }
    public function update()
    {
        try {

            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[news_frames.id]",
                    'errors' => [
                        'is_not_unique' => "Related News Frame not founded"
                    ],
                ],
                'name' => [
                    'label' => 'Frame Name',
                    'rules' => "trim|required|min_length[3]|max_length[100]",
                ],
                'url' => [
                    'label' => 'Frame Url',
                    'rules' => "valid_url_strict",
                ],
                'visiblity' => [
                    'label' => " Visiblity",
                    'rules' => "required|in_list[Public,Private]",
                ],
            ];
            if ($this->validate($rules)) {
                $NewsFrames = new \App\Models\NewsFrames();
                $id = $this->request->getPost("id");

                $update = [
                    'name' => $this->request->getPost('name'),
                    'url' => $this->request->getPost('url'),

                    'visibility' => $this->request->getPost('visiblity') 
                ];



                $olddata = $NewsFrames->select('hero_image')->where('id', $id)->first();
                $newimg = $this->request->getFile('hero_image');
                if ($newimg->getSize() > 0) {
                    $newimagename = $this->uploadImage('hero_image', $olddata->hero_image);

                    if ($newimagename) {
                        $update['hero_image'] = $newimagename;
                    }
                }

                // if ($this->request->getPost('visiblity') === 'Public') {
                //     $NewsFrames->where('id !=', 0)->set(['visibility' => 'Private'])->update();
                //     $update['visibility'] = 'Public';
                // }



                $query = $NewsFrames->where('id', $id)->set($update)->update();

                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Updated data successfully."
                    ]);
                }
                throw new \Exception("Unable to store data");
            } else {
                throw new \Throwable("Invalid data");
            }
        } catch (\Throwable $e) {
            return $this->handle_exception($e);
        }
    }

    public function delete()
    {
        try {

            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[news_frames.id]",
                    'errors' => [
                        'is_not_unique' => "Related News Frame not founded"
                    ],
                ],
            ];
            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $Blogs = new \App\Models\NewsFrames();
                $olddata = $Blogs->where('id', $id)->first();
                unlink(ROOTPATH . 'public/uploads/news-frames/' . $olddata->hero_image);
                $query = $Blogs->where('id', $id)->delete();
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




    private function handle_exception(\Throwable $e)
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
    private function uploadImage($imageName, $oldfilename = false)
    {


        $File = $this->request->getFile($imageName);
        if ($File->getSize() <= 0) {

            return false;
        }

        $baseroot = ROOTPATH . 'public/uploads/news-frames';
        $RandomName = $File->getRandomName();
        $SAVEDPATH = $baseroot . '/' . $RandomName;
        if (!$File->move($baseroot, $RandomName)) {

            return false;
        }


        if ($oldfilename) {
            $oldfile = new \CodeIgniter\Files\File($baseroot . '/' . $oldfilename);
            if ($oldfile->isFile()) {
                unlink($baseroot . '/' . $oldfilename);
            }
        }


        $file = new \CodeIgniter\Files\File($SAVEDPATH);

        return $file->getFilename();
    }
}
