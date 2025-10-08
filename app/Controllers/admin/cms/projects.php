<?php

namespace App\Controllers\admin\cms;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;

class projects extends General
{
    use ResponseTrait;
    // public readonly string $GALLERY_PATH;

    public function __construct()
    {
        helper(['form']);
        parent::__construct();

        $this->GALLERY_PATH = ROOTPATH . 'public/uploads/project-gallery/';
    }

    public function index()
    {

        $this->data['title'] = "Service";
        $Projects = new \App\Models\Projects();
        $this->data['Dataset'] = $Projects
            ->select()
            ->orderBy('id', 'DESC')->findAll();

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private',
            ],
        ];
        return view('admin/cms/project/index', $this->data);
    }
    public function create()
    {

        $this->data['title'] = "Project";

        $this->data['Options'] = [
            'visibility' => [
                '' => 'visibility',
                'Public' => 'Public',
                'Private' => 'Private',
            ],
        ];

        return view('admin/cms/project/create', $this->data);
    }

    public function view($id)
    {

        try {
            $Projects = new \App\Models\Projects();

            if (!$Project = $Projects->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "Project CMS";
            $this->data['project'] = $Project;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private',
                ],
            ];
            return view('admin/cms/project/view', $this->data);
        } catch (\Exception $e) {
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }
    public function update($id)
    {

        try {
            $Projects = new \App\Models\Projects();

            if (!$Project = $Projects->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "Project CMS";
            $this->data['project'] = $Project;

            $this->data['Options'] = [
                'visibility' => [
                    '' => 'visibility',
                    'Public' => 'Public',
                    'Private' => 'Private',
                ],
            ];
            return view('admin/cms/project/update', $this->data);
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
            $Projects = new \App\Models\Projects();
            $ProjectGallery = new \App\Models\ProjectGallery();

            if (!$Blog = $Projects->select('*')->find($id)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = "Project Gallery";
            $this->data['id'] = $Blog->id;
            $this->data['Dataset'] = $ProjectGallery->where('project_id', $Blog->id)->get()->getResult();

            return view('admin/cms/project/gallery', $this->data);
        } catch (\Exception $e) {
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }

    public function create_gallery()
    {
        try {

            $rules = [
                'image' => [
                    'label' => "Project Image",
                    'rules' => "uploaded[image]",
                ],
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[projects.id]",
                    'errors' => [
                        'is_not_unique' => "Related Project not founded",
                    ],
                ],
            ];
            if ($this->validate($rules)) {

                $id = $this->request->getPost('id');
                $Mimes = new \Config\Mimes();

                if ($image = $this->request->getFiles()) {
                    foreach ($image['image'] as $img) {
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

                        $ProjectGallery = new \App\Models\ProjectGallery();

                        $query = $ProjectGallery->insert([
                            'project_id' => $id,
                            'image' => $newName,
                        ]);

                        if (!$query) {
                            throw new \Exception("Failed to store image");
                        }
                    }
                }

                return $this->respond([
                    'status' => "success",
                    'msg' => "Stored data successfully.",
                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }

    public function update_gallery($id)
    {
        try {
            $ProjectGallery = new \App\Models\ProjectGallery();

            $currentImage = $ProjectGallery->find($id);

            if (!$currentImage) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Image not found");
            }

            $validation = \Config\Services::validation();
            $validation->setRules([
                'image' => 'uploaded[image]|max_size[image,1024]|is_image[image]',
            ]);

            if ($this->validate($validation->getRules()) === false) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }

            $image = $this->request->getFile('image');
            $newName = $image->getRandomName();

            if (!$image->hasMoved()) {
                $image->move($this->GALLERY_PATH, $newName);
            } else {
                throw new \RuntimeException("Image upload failed.");
            }

            if (is_file($this->GALLERY_PATH . $currentImage->image)) {
                unlink($this->GALLERY_PATH . $currentImage->image);
            }

            $data = [
                'image' => $newName,
            ];

            $updateSuccess = $ProjectGallery->update($id, $data);

            if ($updateSuccess) {
                return redirect()->back()->with('success', 'Gallery image updated successfully.');
            } else {
                throw new \RuntimeException("Failed to update the gallery image.");
            }
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    public function delete_gallery()
    {
        try {

            $rules = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[project_gallery.id]",
                    'errors' => [
                        'is_not_unique' => "Related Gallery Image not founded",
                    ],
                ],
            ];

            if ($this->validate($rules)) {
                $id = $this->request->getPost("id");
                $ProjectGallery = new \App\Models\ProjectGallery();

                $oldimage = $ProjectGallery->where('id', $id)->first()->image;
                $imagePATH = $this->GALLERY_PATH . $oldimage;

                $oldfile = new \CodeIgniter\Files\File($imagePATH);
                if ($oldfile->isFile()) {
                    unlink($imagePATH);
                }

                $query = $ProjectGallery->where('id', $id)->delete();
                if ($query) {
                    return $this->respond([
                        'status' => "success",
                        'msg' => "Data Deleted successfully.",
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
