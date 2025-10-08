<?php

namespace App\Controllers\API\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use DateTime;

class Highlights extends General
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
                    'rules' => "trim|alpha_dash|is_unique[highlights.slug]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading' => [
                    'label' => 'Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading1' => [
                    'label' => 'Heading One',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_content' => [
                    'label' => 'Content',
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
                $Highlights = new \App\Models\Highlights();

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
                    'heading1' => $this->request->getPost('cms_heading1'),
                    'content' => $this->request->getPost('cms_content'),
                    'visibility' => $this->request->getPost("visibility"),
                    'hero_image' => $imagename,
                    'hero_image1' => $imagename1
                ];

                $query = $Highlights->insert($data);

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
                    'rules' => "trim|required|is_natural|is_not_unique[highlights.id]",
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
                    'rules' => "trim|alpha_dash|is_unique[highlights.slug,id,{id}]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading' => [
                    'label' => 'Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading1' => [
                    'label' => 'Heading One',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_content' => [
                    'label' => 'Content',
                    'rules' => "trim|required",
                ],
                'visibility' => [
                    'label' => " Status",
                    'rules' => "required|in_list[Public,Private]",
                ]
            ];
            if ($this->validate($rules)) {
                $Highlights = new \App\Models\Highlights();
                $id = $this->request->getPost("id");

                $update = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'heading' => $this->request->getPost('cms_heading'),
                    'heading1' => $this->request->getPost('cms_heading1'),
                    'content' => $this->request->getPost('cms_content'),
                    'visibility' => $this->request->getPost("visibility"),
                ];

                $olddata = $Highlights->select('hero_image, hero_image1')->where('id', $id)->first();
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

                $query = $Highlights->where('id', $id)->set($update)->update();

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
                    'rules' => "trim|required|is_natural|is_not_unique[highlights.id]",
                    'errors' => [
                        'is_not_unique' => "Related Blog not found"
                    ],
                ],
            ];
            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $Highlights = new \App\Models\Highlights();
                $olddata = $Highlights->where('id', $id)->first();

                unlink(ROOTPATH . 'public/uploads/highlights/' . $olddata->hero_image);
                unlink(ROOTPATH . 'public/uploads/highlights/' . $olddata->hero_image1);

                $query = $Highlights->where('id', $id)->delete();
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
    
        $baseroot = ROOTPATH . 'public/uploads/highlights/';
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
