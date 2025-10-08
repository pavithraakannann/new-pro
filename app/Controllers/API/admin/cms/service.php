<?php

namespace App\Controllers\API\admin\cms;


use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use DateTime;

class Project extends General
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
                    'rules' => "trim|alpha_dash|is_unique[projects.slug]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'banner_sub_heading' => [
                    'label' => 'Banner Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'intro_sub_heading' => [
                    'label' => 'Intro Sub Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],

                'intro_heading' => [
                    'label' => 'Intro Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'intro_description' => [
                    'label' => 'Intro Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'gallery_heading' => [
                    'label' => 'Gallery Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'gallery_sub_heading' => [
                    'label' => 'Gallery Sub Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading' => [
                    'label' => 'Banner Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_content' => [
                    'label' => 'Content',
                    'rules' => "trim|required",
                ],
                'hero_image' => [
                    'label' => "Display Image",
                    'rules' => "uploaded[hero_image]|max_size[hero_image,1048]|is_image[hero_image]",
                ],
                'banner_image' => [
                    'label' => "Banner Image",
                    'rules' => "uploaded[banner_image]|max_size[banner_image,1048]|is_image[banner_image]",
                ],
                'video' => [
                    'label' => "Display Video",
                    'rules' => "trim|required|min_length[3]",
                ],
                'visibility' => [
                    'label' => " Status",
                    'rules' => "required|in_list[Public,Private]",
                ]
            ];

            if ($this->validate($rules)) {
                $CmsPages = new \App\Models\CmsPages();
                $Projects = new \App\Models\Projects();

                $imagename = $this->uploadImage('hero_image', 'banner_image');
                if (!$imagename) {
                    throw new \Exception("Upload Image failed to save");
                }




                $data = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'intro_description' => $this->request->getPost('intro_description'),
                    'heading' => $this->request->getPost('cms_heading'),
                    'banner_sub_heading' => $this->request->getPost('banner_sub_heading'),
                    'intro_sub_heading' => $this->request->getPost('intro_sub_heading'),
                    'intro_heading' => $this->request->getPost('intro_heading'),
                    'gallery_heading' => $this->request->getPost('gallery_heading'),
                    'gallery_sub_heading' => $this->request->getPost('gallery_sub_heading'),
                    'content' => $this->request->getPost('cms_content'),
                    'visibility' => $this->request->getPost("visibility"),
                    'hero_image' => $imagename,
                    'banner_image' => $imagename,
                    'video' => $this->request->getPost('video'),

                ];

                $query = $Projects->insert($data);

                $this->session->setFlashdata('success', 'Created a Project successfully');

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



    public function view()
    {
        try {

            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[projects.id]",
                    'errors' => [
                        'is_not_unique' => "Related Project not founded"
                    ],
                ],
                'meta_title' => [
                    'label' => 'Meta Title',
                    'rules' => "trim|required|min_length[3]|max_length[100]",
                ],
                'slug' => [
                    'label' => 'Slug',
                    'rules' => "trim|alpha_dash|is_unique[projects.slug,id,{id}]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'banner_sub_heading' => [
                    'label' => 'Banner Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'intro_sub_heading' => [
                    'label' => 'Intro Sub Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'intro_heading' => [
                    'label' => 'Intro Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'intro_description' => [
                    'label' => 'Intro Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'gallery_heading' => [
                    'label' => 'Gallery Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'gallery_sub_heading' => [
                    'label' => 'Gallery Sub Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading' => [
                    'label' => 'Banner Heading',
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
                $Projects = new \App\Models\Projects();
                $id = $this->request->getPost("id");

                $update = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'intro_description' => $this->request->getPost('intro_description'),
                    'heading' => $this->request->getPost('cms_heading'),
                    'banner_sub_heading' => $this->request->getPost('banner_sub_heading'),
                    'intro_sub_heading' => $this->request->getPost('intro_sub_heading'),
                    'intro_heading' => $this->request->getPost('intro_heading'),
                    'gallery_heading' => $this->request->getPost('gallery_heading'),
                    'gallery_sub_heading' => $this->request->getPost('gallery_sub_heading'),
                    'content' => $this->request->getPost('cms_content'),
                    'visibility' => $this->request->getPost("visibility"),
                    'video' => $this->request->getPost('video'),
                ];

                // Hero Image
                $olddata = $Projects->select('hero_image')->where('id', $id)->first();
                $newimg = $this->request->getFile('hero_image');



                if ($newimg->getSize() > 0) {
                    $newimagename = $this->uploadImage('hero_image', $olddata->hero_image);

                    if ($newimagename) {
                        $update['hero_image'] = $newimagename;
                    }
                }

                // Banner Image
                $olddata = $Projects->select('banner_image')->where('id', $id)->first();
                $newimg = $this->request->getFile('banner_image');



                if ($newimg->getSize() > 0) {
                    $newimagename = $this->uploadImage('banner_image', $olddata->banner_image);

                    if ($newimagename) {
                        $update['banner_image'] = $newimagename;
                    }
                }

                $olddata = $Projects->select('video')->where('id', $id)->first();
                $newvid = $this->request->getFile('video');

                if ($newvid->getSize() > 0) {
                    $newvideoname = $this->uploadVideo('video', $olddata->video);

                    if ($newvideoname) {
                        $update['video'] = $newvideoname;
                    }
                }

                $query = $Projects->where('id', $id)->set($update)->update();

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
    public function update()
    {
        try {

            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[projects.id]",
                    'errors' => [
                        'is_not_unique' => "Related Project not founded"
                    ],
                ],
                'meta_title' => [
                    'label' => 'Meta Title',
                    'rules' => "trim|required|min_length[3]|max_length[100]",
                ],
                'slug' => [
                    'label' => 'Slug',
                    'rules' => "trim|alpha_dash|is_unique[projects.slug,id,{id}]",
                ],
                'meta_description' => [
                    'label' => 'Meta Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'banner_sub_heading' => [
                    'label' => 'Banner Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'intro_sub_heading' => [
                    'label' => 'intro Sub Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'intro_heading' => [
                    'label' => 'Intro Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'intro_description' => [
                    'label' => 'Intro Description',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'gallery_heading' => [
                    'label' => 'Gallery Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'gallery_sub_heading' => [
                    'label' => 'Gallery Sub Heading',
                    'rules' => "trim|required|min_length[3]|max_length[500]",
                ],
                'cms_heading' => [
                    'label' => 'Banner Heading',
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
                $Projects = new \App\Models\Projects();
                $id = $this->request->getPost("id");

                $update = [
                    'type' => 'doctor',
                    'slug' => $this->request->getPost('slug'),
                    'meta_title' => $this->request->getPost('meta_title'),
                    'meta_description' => $this->request->getPost('meta_description'),
                    'intro_description' => $this->request->getPost('intro_description'),
                    'heading' => $this->request->getPost('cms_heading'),
                    'banner_sub_heading' => $this->request->getPost('banner_sub_heading'),
                    'intro_sub_heading' => $this->request->getPost('intro_sub_heading'),
                    'intro_heading' => $this->request->getPost('intro_heading'),
                    'gallery_heading' => $this->request->getPost('gallery_heading'),
                    'gallery_sub_heading' => $this->request->getPost('gallery_sub_heading'),
                    'content' => $this->request->getPost('cms_content'),
                    'visibility' => $this->request->getPost("visibility"),
                    'video' => $this->request->getPost('video'),
                ];

                // Hero Image
                $olddata = $Projects->select('hero_image')->where('id', $id)->first();
                $newimg = $this->request->getFile('hero_image');



                if ($newimg->getSize() > 0) {
                    $newimagename = $this->uploadImage('hero_image', $olddata->hero_image);

                    if ($newimagename) {
                        $update['hero_image'] = $newimagename;
                    }
                }

                // Banner Image
                $olddata = $Projects->select('banner_image')->where('id', $id)->first();
                $newimg = $this->request->getFile('banner_image');



                if ($newimg->getSize() > 0) {
                    $newimagename = $this->uploadImage('banner_image', $olddata->banner_image);

                    if ($newimagename) {
                        $update['banner_image'] = $newimagename;
                    }
                }



                $query = $Projects->where('id', $id)->set($update)->update();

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
                    'rules' => "trim|required|is_natural|is_not_unique[projects.id]",
                    'errors' => [
                        'is_not_unique' => "Related Project not founded"
                    ],
                ],
            ];
            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $Projects = new \App\Models\Projects();
                $olddata = $Projects->where('id', $id)->first();
                unlink(ROOTPATH . 'public/uploads/projects/' . $olddata->hero_image);
                $query = $Projects->where('id', $id)->delete();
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
    private function uploadImage($imageName, $bannerimageName, $oldfilename = false)
    {

        $IMAGE = $this->request->getFile($imageName);
        $BANNERIMAGE = $this->request->getFile($bannerimageName);

        $baseroot = ROOTPATH . 'public/uploads/projects/';
        $SAVEDPATH = $baseroot . $IMAGE->getRandomName();

        $image = \Config\Services::image()
            ->withFile($IMAGE)
            ->fit(899, 500, 'center')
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
