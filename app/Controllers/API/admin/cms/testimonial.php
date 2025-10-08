<?php

namespace App\Controllers\API\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use DateTime;

class Testimonial extends General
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
                'meta_title' => [
                    'label' => 'Meta Title',
                    'rules' => "trim|required|min_length[3]|max_length[100]",
                ],
                'slug' => [
                    'label' => 'Slug',
                    'rules' => "trim|alpha_dash|is_unique[testimonial.slug]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_name' => [
                    'label' => 'Name',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_comment' => [
                    'label' => 'Comment',
                    'rules' => "trim|required",
                ],
                'profile_img' => [
                    'label' => "Display Image",
                    'rules' => "uploaded[profile_img]|is_image[profile_img]",
                ],
                'visibility' => [
                    'label' => " Status",
                    'rules' => "required|in_list[Public,Private]",
                ]
            ];
            if ($this->validate($rules)) {
                $Testimonial = new \App\Models\Testimonial();

                $imagename = $this->uploadImage('profile_img');
                if (!$imagename) {
                    throw new \Exception("Upload Image failed to save");
                }

                $data = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'name' => $this->request->getPost('cms_name'),
                    'comment' => $this->request->getPost('cms_comment'),
                    'visibility' => $this->request->getPost("visibility"),
                    'profile_img' => $imagename
                ];

                $query = $Testimonial->insert($data);

                $this->session->setFlashdata('success', 'Created a blog successfully');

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
                    'rules' => "trim|required|is_natural|is_not_unique[testimonial.id]",
                    'errors' => [
                        'is_not_unique' => "Related Blog not found"
                    ],
                ],
                'meta_title' => [
                    'label' => 'Meta Title',
                    'rules' => "trim|required|min_length[3]|max_length[100]",
                ],
                'slug' => [
                    'label' => 'Slug',
                    'rules' => "trim|alpha_dash|is_unique[testimonial.slug,id,{id}]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_name' => [
                    'label' => 'Name',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_comment' => [
                    'label' => 'Comment',
                    'rules' => "trim|required",
                ],
                'visibility' => [
                    'label' => " Status",
                    'rules' => "required|in_list[Public,Private]",
                ]
            ];
            if ($this->validate($rules)) {
                $Testimonial = new \App\Models\Testimonial();
                $id = $this->request->getPost("id");

                $update = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'name' => $this->request->getPost('cms_name'),
                    'comment' => $this->request->getPost('cms_comment'),
                    'visibility' => $this->request->getPost("visibility"),
                ];

                $olddata = $Testimonial->select('profile_img')->where('id', $id)->first();
                $newimg = $this->request->getFile('profile_img');

                if ($newimg->getSize() > 0) {
                    $newimagename = $this->uploadImage('profile_img', $olddata->profile_img);

                    if ($newimagename) {
                        $update['profile_img'] = $newimagename;
                    }
                }

                $query = $Testimonial->where('id', $id)->set($update)->update();

                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Updated data successfully."
                    ]);
                }
                throw new \Exception("Unable to update data");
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
                    'rules' => "trim|required|is_natural|is_not_unique[testimonial.id]",
                    'errors' => [
                        'is_not_unique' => "Related Blog not found"
                    ],
                ],
            ];
            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $Testimonial = new \App\Models\Testimonial();
                $olddata = $Testimonial->where('id', $id)->first();

                unlink(ROOTPATH . 'public/uploads/testimonial/' . $olddata->profile_img);

                $query = $Testimonial->where('id', $id)->delete();
                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Data deleted successfully."
                    ]);
                }
                throw new \Exception("Unable to delete data");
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
    
        $baseroot = ROOTPATH . 'public/uploads/testimonial/';
        $newFileName = $IMAGE->getRandomName();
    
        // Save the original file without cropping
        $IMAGE->move($baseroot, $newFileName);
    
        // Delete the old file if it exists
        if ($oldfilename) {
            $oldfile = $baseroot . $oldfilename;
            if (is_file($oldfile)) {
                unlink($oldfile);
            }
        }
    
        return $newFileName;
    }
    
}
