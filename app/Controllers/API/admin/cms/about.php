<?php

namespace App\Controllers\API\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use DateTime;

class About extends General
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
                    'rules' => "trim|alpha_dash|is_unique[about_us.slug]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading' => [
                    'label' => 'Heading One',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading_one' => [
                    'label' => 'Heading Two',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_content' => [
                    'label' => 'Content One',
                    'rules' => "trim|required",
                ],
                'cms_content_one' => [
                    'label' => 'Content Two',
                    'rules' => "trim|required",
                ],
                'hero_image' => [
                    'label' => "Display Image",
                    'rules' => "uploaded[hero_image]|is_image[hero_image]",
                ],
                'hero_image1' => [
                    'label' => "Secondary Display Image",
                    'rules' => "uploaded[hero_image1]|is_image[hero_image1]",
                ],
                'visibility' => [
                    'label' => " Status",
                    'rules' => "required|in_list[Public,Private]",
                ]
            ];
            if ($this->validate($rules)) {
                $About = new \App\Models\About();

                $imagename = $this->uploadImage('hero_image');
                if (!$imagename) {
                    throw new \Exception("Upload Image failed to save");
                }

                $imagename1 = $this->uploadImage('hero_image1');
                if (!$imagename1) {
                    throw new \Exception("Upload Secondary Image failed to save");
                }

                $data = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'heading' => $this->request->getPost('cms_heading'),
                    'heading_one' => $this->request->getPost('cms_heading_one'),
                    'content' => $this->request->getPost('cms_content'),
                    'content_one' => $this->request->getPost('cms_content_one'),
                    'visibility' => $this->request->getPost("visibility"),
                    'hero_image' => $imagename,
                    'hero_image1' => $imagename1
                ];

                $query = $About->insert($data);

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
                    'rules' => "trim|required|is_natural|is_not_unique[about_us.id]",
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
                    'rules' => "trim|alpha_dash|is_unique[about_us.slug,id,{id}]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading' => [
                    'label' => 'Heading One',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_content' => [
                    'label' => 'Content One',
                    'rules' => "trim|required",
                ],
                'cms_heading_one' => [
                    'label' => 'Heading Two',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_content_one' => [
                    'label' => 'Content Two',
                    'rules' => "trim|required",
                ],
                'visibility' => [
                    'label' => " Status",
                    'rules' => "required|in_list[Public,Private]",
                ]
            ];
            if ($this->validate($rules)) {
                $About = new \App\Models\About();
                $id = $this->request->getPost("id");

                $update = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'heading' => $this->request->getPost('cms_heading'),
                    'content' => $this->request->getPost('cms_content'),
                    'heading_one' => $this->request->getPost('cms_heading_one'),
                    'content_one' => $this->request->getPost('cms_content_one'),
                    'visibility' => $this->request->getPost("visibility"),
                ];

                $olddata = $About->select('hero_image, hero_image1')->where('id', $id)->first();
                $newimg = $this->request->getFile('hero_image');
                $newimg1 = $this->request->getFile('hero_image1');

                if ($newimg->getSize() > 0) {
                    $newimagename = $this->uploadImage('hero_image', $olddata->hero_image);

                    if ($newimagename) {
                        $update['hero_image'] = $newimagename;
                    }
                }

                if ($newimg1->getSize() > 0) {
                    $newimagename1 = $this->uploadImage('hero_image1', $olddata->hero_image1);

                    if ($newimagename1) {
                        $update['hero_image1'] = $newimagename1;
                    }
                }

                $query = $About->where('id', $id)->set($update)->update();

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
                    'rules' => "trim|required|is_natural|is_not_unique[about_us.id]",
                    'errors' => [
                        'is_not_unique' => "Related Blog not found"
                    ],
                ],
            ];
            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $About = new \App\Models\About();
                $olddata = $About->where('id', $id)->first();

                unlink(ROOTPATH . 'public/uploads/about/' . $olddata->hero_image);
                unlink(ROOTPATH . 'public/uploads/about/' . $olddata->hero_image1);

                $query = $About->where('id', $id)->delete();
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
    
        $baseroot = ROOTPATH . 'public/uploads/about/';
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
