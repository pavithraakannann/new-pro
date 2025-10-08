<?php

namespace App\Controllers\API\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use DateTime;

class Howitworks extends General
{
    use ResponseTrait;

    public function __construct()
    {
        parent::__construct();
    }

    public function create()
    {
        try {
            $rules = [
                'meta_title' => [
                    'label' => 'Meta Title',
                    'rules' => "trim|required|min_length[3]|max_length[100]",
                ],
                'slug' => [
                    'label' => 'Slug',
                    'rules' => "trim|alpha_dash|is_unique[howitworks.slug]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading1' => [
                    'label' => 'Heading One',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading2' => [
                    'label' => 'Heading Two',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading3' => [
                    'label' => 'Heading Three',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading4' => [
                    'label' => 'Heading Four',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading5' => [
                    'label' => 'Heading Five',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading6' => [
                    'label' => 'Heading Six',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_content1' => [
                    'label' => 'Content One',
                    'rules' => "trim|required",
                ],
                'cms_content2' => [
                    'label' => 'Content Two',
                    'rules' => "trim|required",
                ],
                'cms_content3' => [
                    'label' => 'Content Three',
                    'rules' => "trim|required",
                ],
                'cms_content4' => [
                    'label' => 'Content Four',
                    'rules' => "trim|required",
                ],
                'cms_content5' => [
                    'label' => 'Content Five',
                    'rules' => "trim|required",
                ],
                'cms_content6' => [
                    'label' => 'Content Six',
                    'rules' => "trim|required",
                ],
                'hero_image1' => [
                    'label' => "Display Image One",
                    'rules' => "uploaded[hero_image1]|is_image[hero_image1]",
                ],
                'hero_image2' => [
                    'label' => "Display Image Two",
                    'rules' => "uploaded[hero_image2]|is_image[hero_image2]",
                ],
                'hero_image3' => [
                    'label' => "Display Image Three",
                    'rules' => "uploaded[hero_image3]|is_image[hero_image3]",
                ],
                'hero_image4' => [
                    'label' => "Display Image Four",
                    'rules' => "uploaded[hero_image4]|is_image[hero_image4]",
                ],
                'hero_image5' => [
                    'label' => "Display Image Five",
                    'rules' => "uploaded[hero_image5]|is_image[hero_image5]",
                ],
                'hero_image6' => [
                    'label' => "Display Image Six",
                    'rules' => "uploaded[hero_image6]|is_image[hero_image6]",
                ],
                'visibility' => [
                    'label' => " Status",
                    'rules' => "required|in_list[Public,Private]",
                ]
            ];
            if ($this->validate($rules)) {
                $Howitworks = new \App\Models\Howitworks();

                $imagename = $this->uploadImage('hero_image');
                if (!$imagename) {
                    throw new \Exception("Upload Image failed to save");
                }

                $imagename1 = $this->uploadImage('hero_image1');
                if (!$imagename1) {
                    throw new \Exception("Upload Secondary Image failed to save");
                }
                $imagename2 = $this->uploadImage('hero_image2');
                if (!$imagename2) {
                    throw new \Exception("Upload Third Image failed to save");
                }
                $imagename3 = $this->uploadImage('hero_image3');
                if (!$imagename3) {
                    throw new \Exception("Upload Fourth Image failed to save");
                }
                $imagename4 = $this->uploadImage('hero_image4');
                if (!$imagename4) {
                    throw new \Exception("Upload Fivth Image failed to save");
                }
                $imagename5 = $this->uploadImage('hero_image5');
                if (!$imagename5) {
                    throw new \Exception("Upload Sixth Image failed to save");
                }

                $data = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'heading1' => $this->request->getPost('cms_heading1'),
                    'heading2' => $this->request->getPost('cms_heading2'),
                    'heading3' => $this->request->getPost('cms_heading3'),
                    'heading4' => $this->request->getPost('cms_heading4'),
                    'heading5' => $this->request->getPost('cms_heading5'),
                    'heading6' => $this->request->getPost('cms_heading6'),
                    'content1' => $this->request->getPost('cms_content1'),
                    'content2' => $this->request->getPost('cms_content2'),
                    'content3' => $this->request->getPost('cms_content3'),
                    'content4' => $this->request->getPost('cms_content4'),
                    'content5' => $this->request->getPost('cms_content5'),
                    'content6' => $this->request->getPost('cms_content6'),
                    'visibility' => $this->request->getPost("visibility"),
                    'hero_image' => $imagename,
                    'hero_image1' => $imagename1,
                    'hero_image2' => $imagename2,
                    'hero_image3' => $imagename3,
                    'hero_image4' => $imagename4,
                    'hero_image5' => $imagename5,
                ];

                $query = $Howitworks->insert($data);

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
            $rules = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[howitworks.id]",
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
                    'rules' => "trim|alpha_dash|is_unique[howitworks.slug,id,{id}]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading1' => [
                    'label' => 'Heading One',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading2' => [
                    'label' => 'Heading Two',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading3' => [
                    'label' => 'Heading Three',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading4' => [
                    'label' => 'Heading Four',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading5' => [
                    'label' => 'Heading Five',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading6' => [
                    'label' => 'Heading Six',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_content1' => [
                    'label' => 'Content One',
                    'rules' => "trim|required",
                ],
                'cms_content2' => [
                    'label' => 'Content Two',
                    'rules' => "trim|required",
                ],
                'cms_content3' => [
                    'label' => 'Content Three',
                    'rules' => "trim|required",
                ],
                'cms_content4' => [
                    'label' => 'Content Four',
                    'rules' => "trim|required",
                ],
                'cms_content5' => [
                    'label' => 'Content Five',
                    'rules' => "trim|required",
                ],
                'cms_content6' => [
                    'label' => 'Content Six',
                    'rules' => "trim|required",
                ],
                'visibility' => [
                    'label' => " Status",
                    'rules' => "required|in_list[Public,Private]",
                ]
            ];
            if ($this->validate($rules)) {
                $Howitworks = new \App\Models\Howitworks();
                $id = $this->request->getPost("id");

                $update = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'heading1' => $this->request->getPost('cms_heading1'),
                    'heading2' => $this->request->getPost('cms_heading2'),
                    'heading3' => $this->request->getPost('cms_heading3'),
                    'heading4' => $this->request->getPost('cms_heading4'),
                    'heading5' => $this->request->getPost('cms_heading5'),
                    'heading6' => $this->request->getPost('cms_heading6'),
                    'content1' => $this->request->getPost('cms_content1'),
                    'content2' => $this->request->getPost('cms_content2'),
                    'content3' => $this->request->getPost('cms_content3'),
                    'content4' => $this->request->getPost('cms_content4'),
                    'content5' => $this->request->getPost('cms_content5'),
                    'content6' => $this->request->getPost('cms_content6'),
                    'visibility' => $this->request->getPost("visibility"),
                ];

                $olddata = $Howitworks->select('hero_image, hero_image1, hero_image2, hero_image3, hero_image4, hero_image5,')->where('id', $id)->first();
                $newimg = $this->request->getFile('hero_image');
                $newimg1 = $this->request->getFile('hero_image1');
                $newimg2 = $this->request->getFile('hero_image2');
                $newimg3 = $this->request->getFile('hero_image3');
                $newimg4 = $this->request->getFile('hero_image4');
                $newimg5 = $this->request->getFile('hero_image5');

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

                if ($newimg2->getSize() > 0) {
                    $newimagename2 = $this->uploadImage('hero_image2', $olddata->hero_image2);

                    if ($newimagename2) {
                        $update['hero_image2'] = $newimagename2;
                    }
                }

                if ($newimg3->getSize() > 0) {
                    $newimagename3 = $this->uploadImage('hero_image3', $olddata->hero_image3);

                    if ($newimagename3) {
                        $update['hero_image3'] = $newimagename3;
                    }
                }

                if ($newimg4->getSize() > 0) {
                    $newimagename4 = $this->uploadImage('hero_image4', $olddata->hero_image4);

                    if ($newimagename4) {
                        $update['hero_image4'] = $newimagename4;
                    }
                }

                if ($newimg5->getSize() > 0) {
                    $newimagename5 = $this->uploadImage('hero_image5', $olddata->hero_image5);

                    if ($newimagename5) {
                        $update['hero_image5'] = $newimagename5;
                    }
                }

                $query = $Howitworks->where('id', $id)->set($update)->update();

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
            $rules = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[howitworks.id]",
                    'errors' => [
                        'is_not_unique' => "Related Blog not found"
                    ],
                ],
            ];
            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $Howitworks = new \App\Models\Howitworks();
                $olddata = $Howitworks->where('id', $id)->first();

                unlink(ROOTPATH . 'public/uploads/howitworks/' . $olddata->hero_image);
                unlink(ROOTPATH . 'public/uploads/howitworks/' . $olddata->hero_image1);
                unlink(ROOTPATH . 'public/uploads/howitworks/' . $olddata->hero_image2);
                unlink(ROOTPATH . 'public/uploads/howitworks/' . $olddata->hero_image3);
                unlink(ROOTPATH . 'public/uploads/howitworks/' . $olddata->hero_image4);
                unlink(ROOTPATH . 'public/uploads/howitworks/' . $olddata->hero_image5);

                $query = $Howitworks->where('id', $id)->delete();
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

        $baseroot = ROOTPATH . 'public/uploads/howitworks/';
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
