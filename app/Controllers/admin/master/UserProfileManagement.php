<?php

namespace App\Controllers\admin\master;
use App\Controllers\General;
use App\Models\Create_profile;
use App\Models\SubRoles;
use App\Models\UserModel;
use TCPDF;

class UserProfileManagement extends General
{
    // add model property
    protected $userModel;

    public function __construct()
    {
        helper(['form']);
        parent::__construct();

        // instantiate the UserModel so $this->userModel exists
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return $this->dashboard();
    }

    public function dashboard()
    {
        $create_profile = new Create_profile();
        $auth_users = new \App\Models\Authusers();

        // Use create_profile (profiles) joined with auth_users to get profile/user fields including gender
        $Dataset = $create_profile
            ->select('create_profile.*, auth_users.username as user_name, auth_users.email as user_email, create_profile.gender AS profile_gender, auth_users.telephone as user_phone')
            ->join('auth_users', 'auth_users.id = create_profile.user_id', 'left')
            ->orderBy('create_profile.id', 'DESC')
            ->findAll();

        $this->data['title'] = "User Profile Management";
        $this->data['Dataset'] = $Dataset;

        return view('admin/users/userprofile_management', $this->data);
    }
    
  public function profile_management($id)
{
    try {
        $create_profile = new \App\Models\Create_profile();
        $auth_users = new \App\Models\Authusers();
        $bannersModel = new \App\Models\Banners();

        // Find the profile where create_profile.user_id = $id (auth_users.id)
        $profile = $create_profile->where('user_id', $id)->first();
        if (!$profile) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Profile not found.");
        }

        // Get the user details using the $id (auth_users.id)
        $user = $auth_users->find($id);
        
        // Get a random active banner for the PDF
        $banner = $bannersModel->where('visibility', 1)
                              ->orderBy('RAND()')
                              ->first();

        // Debug: Check if we got a banner
        if (!$banner) {
            log_message('debug', 'No active banners found in the database');
        } else {
            // Ensure the hero_image path is correct
            if (!empty($banner->hero_image)) {
                $banner->hero_image = ltrim($banner->hero_image, '/');
                $banner->hero_image = str_replace('\\', '/', $banner->hero_image);
                
                // Check if file exists
                $filePath = FCPATH . $banner->hero_image;
                if (!file_exists($filePath)) {
                    log_message('error', 'Banner image not found: ' . $filePath);
                } else {
                    log_message('debug', 'Banner image found: ' . $filePath);
                }
            }
        }

        $this->data['title'] = "User Profile Management";
        $this->data['profile'] = $profile;
        $this->data['user'] = $user;
        $this->data['banner'] = $banner;

        return view('admin/users/profile_management', $this->data);
    } catch (\Exception $e) {
        log_message('error', 'Error in profile_management: ' . $e->getMessage());
        throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
    }
}

    public function profile($id)
    {
        $userModel = new UserModel();
        $profileModel = new Create_profile();

        // Fetch user and profile as objects
        $data['user'] = $userModel->where('id', $id)->first();
        $data['profile'] = $profileModel->where('user_id', $id)->first();

        // Check if user and profile exist
        if (!$data['user'] || !$data['profile']) {
            return redirect()->to('admin/management/users_profile')->with('error', 'User or Profile not found.');
        }

        return view('admin/users/profile_management', $data);
    }

    public function edit_profile($id)
{
    try {
        $create_profile = new \App\Models\Create_profile();
        $auth_users = new \App\Models\Authusers();

        // Fetch profile by user_id instead of profile id
        $profile = $create_profile->where('user_id', $id)->first();
        if (!$profile) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Profile not found.");
        }

        // Fetch the user directly by the provided user_id
        $user = $auth_users->find($id);

        $this->data['title'] = "Edit Profile";
        $this->data['profile'] = $profile;
        $this->data['user'] = $user;

        return view('admin/users/edit_profile', $this->data);
    } catch (\Exception $e) {
        throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
    }
}

public function update_profile()
{
    try {
        $create_profile = new \App\Models\Create_profile();
        $auth_users = new \App\Models\Authusers();

        $id = $this->request->getPost('id');
        $user_id = $this->request->getPost('user_id');

        $profile_data = [
            'matrimony_id' => $this->request->getPost('matrimony_id'),
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'fathername' => $this->request->getPost('fathername'),
            'mothername' => $this->request->getPost('mothername'),
            'email' => $this->request->getPost('email'),
            'mobileno' => $this->request->getPost('mobileno'),
            'religion' => $this->request->getPost('religion'),
            'materialstatus' => $this->request->getPost('materialstatus'),
            'dob' => $this->request->getPost('dob'),
            'age' => $this->request->getPost('age'),
            'familytype' => $this->request->getPost('familytype'),
            'cast' => $this->request->getPost('cast'),
            'sub_caste' => $this->request->getPost('sub_caste'),
            'gowthram' => $this->request->getPost('gowthram'),
            'nachatiram' => $this->request->getPost('nachatiram'),
            'rasi' => $this->request->getPost('rasi'),
            'church_attendance' => $this->request->getPost('church_attendance'),
            'namaz_frequency' => $this->request->getPost('namaz_frequency'),
            'education' => $this->request->getPost('education'),
            'education_detail' => $this->request->getPost('education_detail'),
            'employed_in' => $this->request->getPost('employed_in'),
            'occupation' => $this->request->getPost('occupation'),
            'company_business' => $this->request->getPost('company_business'),
            'annual_income' => $this->request->getPost('annual_income'),
            'fatheroccupation' => $this->request->getPost('fatheroccupation'),
            'motheroccupation' => $this->request->getPost('motheroccupation'),
            'number_of_brothers' => $this->request->getPost('number_of_brothers'),
            'number_of_sisters' => $this->request->getPost('number_of_sisters'),
            'address' => $this->request->getPost('address'),
            'city' => $this->request->getPost('city'),
            'state' => $this->request->getPost('state'),
            'country' => $this->request->getPost('country'),
            'citizenship' => $this->request->getPost('citizenship'),
        ];

        $user_data = [
            'email' => $this->request->getPost('email'),
            'telephone' => $this->request->getPost('mobileno'),
            'religion' => $this->request->getPost('religion'),
            'dob' => $this->request->getPost('dob'),
        ];

        $img = $this->request->getFile('image');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move(FCPATH . 'uploads/profiles', $newName);
            $profile_data['image'] = $newName;
        }

        $jadhagam = $this->request->getFile('upload_jadhagam');
        if ($jadhagam && $jadhagam->isValid() && !$jadhagam->hasMoved()) {
            $newName = $jadhagam->getRandomName();
            $jadhagam->move(FCPATH . 'uploads/jadhagam', $newName);
            $profile_data['upload_jadhagam'] = $newName;
        }

        $navamsam = $this->request->getFile('upload_navamsam_kattam');
        if ($navamsam && $navamsam->isValid() && !$navamsam->hasMoved()) {
            $newName = $navamsam->getRandomName();
            $navamsam->move(FCPATH . 'uploads/navamsam', $newName);
            $profile_data['upload_navamsam_kattam'] = $newName;
        }

        $create_profile->update($id, $profile_data);
        $auth_users->update($user_id, $user_data);

        // Redirect to profile by user_id for consistency
        return redirect()->to(base_url('admin/management/profile/' . $user_id))->with('success', 'Profile updated successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}


    public function download_pdf($id)
    {
        $userModel = new UserModel();
        $profileModel = new Create_profile();

        $data['user'] = $userModel->find($id);
        $data['profile'] = $profileModel->where('user_id', $id)->first();

        if ($data['user'] && $data['profile']) {
            $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

            // set document information
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('Your Application Name');
            $pdf->SetTitle('User Profile - ' . $data['profile']->first_name);
            $pdf->SetSubject('User Profile PDF');

            // remove default header/footer
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            // set auto page breaks
            $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

            // set image scale factor
            $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

            // add a page
            $pdf->AddPage();

            $html = view('admin/users/profile_pdf', $data);

            // output the HTML content
            $pdf->writeHTML($html, true, false, true, false, '');

            // close and output PDF document
            $this->response->setContentType('application/pdf');
            $pdf->Output('profile_' . $id . '.pdf', 'I');

        } else {
            return redirect()->to('admin/management/profile')->with('error', 'User not found.');
        }
    }

    public function update_status()
    {
        $create_profile = new Create_profile();
        $id = $this->request->getPost('id');
        $user_id = $this->request->getPost('user_id');
        $visibility = $this->request->getPost('visibility');

        try {
            $profile = $create_profile->where('id', $id)->where('user_id', $user_id)->first();

            if (!$profile) {
                $this->session->setFlashdata('error', 'Profile not found.');
                return redirect()->back();
            }
            $create_profile->update($id, ['visibility' => $visibility]);
            $this->session->setFlashdata('success', 'Profile visibility updated successfully.');
            return redirect()->to('admin/management/users_profile');
        } catch (\Exception $e) {
            $this->session->setFlashdata('error', $e->getMessage());
            return redirect()->back();
        }
    }

    public function request_list()
    {
        $create_profile = new Create_profile();
        $id = $this->request->getPost('id');
        $user_id = $this->request->getPost('user_id');
        $visibility = $this->request->getPost('visibility');

        try {
            $profile = $create_profile->where('id', $id)->where('user_id', $user_id)->first();

            if (!$profile) {
                $this->session->setFlashdata('error', 'Profile not found.');
                return redirect()->back();
            }
            $create_profile->update($id, ['visibility' => $visibility]);
            $this->session->setFlashdata('success', 'Profile visibility updated successfully.');
            return redirect()->to('admin/management/request_list');
        } catch (\Exception $e) {
            $this->session->setFlashdata('error', $e->getMessage());
            return redirect()->back();
        }
    }

    private function generate_subroles()
    {
        $SubRoles = new SubRoles();
        $arrayOfObjects = $SubRoles->select('id,name')->get()->getResult();
        $associativeArray = [];
        foreach ($arrayOfObjects as $object) {
            $associativeArray[$object->id] = $object->name;
        }
        return $associativeArray;
    }

}