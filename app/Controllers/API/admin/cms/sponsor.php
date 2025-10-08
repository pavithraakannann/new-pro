<?php

namespace App\Controllers\API\admin\cms;


use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use DateTime;

class sponsor extends General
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
                    'label' => 'News type',
                    'rules' => "trim|required",
                ],
                'link' => [
                    'label' => 'Link',
                    'rules' => "trim|required|valid_url",
                ],
                'sponser_name' => [
                    'label' => 'Sponser name',
                    'rules' => "trim|required",
                ],
                'status' => [
                    'label' => 'Status',
                    'rules' => "trim|required|in_list[active,inactive]",
                ],
                'order' => [
                    'label' => 'Order Priority',
                    'rules' => "trim|required|is_natural",
                ],
                'hero_image' => [
                    'label' => "Sponsor Image",
                    'rules' => "uploaded[hero_image]|max_size[hero_image,1048]|is_image[hero_image]",
                ],
                'payment_status' => [
                    'label' => 'Payment Status',
                    'rules' => "trim|required|in_list[paid,not paid]",
                ]
            ];
            if ($this->validate($rules)) {

                $SponserImage = new \App\Models\SponserImage();

                $imagename = $this->uploadImage('hero_image');
                if (!$imagename) {
                    throw new \Exception("Upload Image failed to save");
                }


                $data = [
                    'name' => $this->request->getPost('name'),
                    'sponser_name' => $this->request->getPost('sponser_name'),
                    'link' => $this->request->getPost('link'),
                    'status' => $this->request->getPost('status'),
                    'order' => $this->request->getPost('order'),
                    'image' => $imagename,
                    'payment_status' => $this->request->getPost('payment_status'),
                ];


                $query = $SponserImage->insert($data);

                $this->session->setFlashdata('success', 'Created a Sponsor successfully');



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
                    'rules' => "trim|required|is_natural|is_not_unique[sponsers.id]",
                    'errors' => [
                        'is_not_unique' => "Related sponser image not founded"
                    ],
                ],
                'name' => [
                    'label' => 'Name',
                    'rules' => "trim|required",
                ],
                'sponser_name' => [
                    'label' => 'Sponser name',
                    'rules' => "trim|required",
                ],
                'link' => [
                    'label' => 'Link',
                    'rules' => "trim|required|valid_url",
                ],
                'order' => [
                    'label' => 'Order Priority',
                    'rules' => "trim|required|is_natural",
                ],
                'status' => [
                    'label' => 'Status',
                    'rules' => "trim|required|in_list[active,inactive]",
                ],
                'payment_status' => [
                    'label' => 'Payment Status',
                    'rules' => "trim|required|in_list[paid,not paid]",
                ]
            ];
            if ($this->validate($rules)) {
                $SponserImage = new \App\Models\SponserImage();
                $id = $this->request->getPost("id");

                $update = [
                    'name' => $this->request->getPost('name'),
                    'sponser_name' => $this->request->getPost('sponser_name'),
                    'link' => $this->request->getPost('link'),
                    'order' => $this->request->getPost('order'),
                    'status' => $this->request->getPost('status'),
                    'payment_status' => $this->request->getPost('payment_status'),
                ];

                $olddata = $SponserImage->select('image')->where('id', $id)->first();
                $newimg = $this->request->getFile('hero_image');

                if ($newimg->getSize() > 0) {
                    $newimagename = $this->uploadImage('hero_image', $olddata->image);

                    if ($newimagename) {
                        $update['image'] = $newimagename;
                    }
                }

                $query = $SponserImage->where('id', $id)->set($update)->update();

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
    public function move_to_position()
    {
        try {

            $rules  = [
                'id.*' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural",
                    'errors' => [
                        'is_not_unique' => "Related sponser image not founded"
                    ],
                ],
                'position' => [
                    'label' => 'Cms position',
                    'rules' => "trim|required",
                ],
            ];
            if ($this->validate($rules)) {
                $SponserImage = new \App\Models\SponserImage();
                $id = $this->request->getPost("id");

                $update = [
                    'name' => $this->request->getPost('position'),

                ];








                $query = $SponserImage->whereIn('id', $id)->set($update)->update();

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
                    'rules' => "trim|required|is_natural|is_not_unique[sponsers.id]",
                    'errors' => [
                        'is_not_unique' => "Related Doctor not founded"
                    ],
                ],
            ];
            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $SponserImage = new \App\Models\SponserImage();
                $olddata = $SponserImage->where('id', $id)->first();

                $oldfile = new \CodeIgniter\Files\File(ROOTPATH . 'public/uploads/sponsor/' . $olddata->image);
                if ($oldfile->isFile()) {
                    unlink(ROOTPATH . 'public/uploads/sponsor/' . $olddata->image);
                }

                $query = $SponserImage->where('id', $id)->delete();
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

        $IMAGE = $this->request->getFile($imageName);

        $baseroot = ROOTPATH . 'public/uploads/sponsor/';
        $SAVEDPATH = $baseroot . $IMAGE->getRandomName();

        $image = \Config\Services::image()
            ->withFile($IMAGE)
            // ->fit(899, 500, 'center')
            ->save($SAVEDPATH);
        if (!$image) {
            return false;
        }

        if ($oldfilename) {
            $oldfile = new \CodeIgniter\Files\File($baseroot . $oldfilename);
            if ($oldfile->isFile()) {
                unlink($baseroot . $oldfilename);
            }
        }


        $file = new \CodeIgniter\Files\File($SAVEDPATH);

        return $file->getFilename();
    }
}
