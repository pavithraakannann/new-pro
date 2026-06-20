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
    ->select('create_profile.*, auth_users.id as user_id, auth_users.username as user_name, auth_users.email as user_email, create_profile.gender AS profile_gender, auth_users.telephone as user_phone')
    ->join('auth_users', 'auth_users.id = create_profile.user_id', 'right')
    ->orderBy('CASE WHEN create_profile.id IS NULL THEN 1 ELSE 0 END', 'ASC', false)  // Put users without profiles last
    ->orderBy('create_profile.id', 'DESC')  // Then sort by profile ID
    ->orderBy('auth_users.username', 'ASC')  // Finally sort by username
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


  public function download_pdf($id = null)
  {
      try {
          // Check if ID is provided
          if (empty($id)) {
              throw new \Exception('User ID is required');
          }
          
          $userModel = new UserModel();
          $profileModel = new Create_profile();

          // Get user data
          $user = $userModel->find($id);
          if (!$user) {
              return redirect()->back()->with('error', 'User not found.')->withInput();
          }
          
          // Get profile data with relaxed conditions
          $profile = $profileModel->where('user_id', $id)->first();
          
          // If no profile exists, create a minimal one with available user data
          if (!$profile) {
              $profile = (object)[
                  'first_name' => $user->username ?? 'User',
                  'last_name' => '',
                  'matrimony_id' => 'N/A',
                  'gender' => $user->gender ?? 'Not specified',
                  'email' => $user->email ?? 'N/A',
                  'telephone' => $user->telephone ?? 'N/A',
                  'address' => 'Not specified',
                  'city' => 'Not specified',
                  'state' => 'Not specified',
                  'country' => 'Not specified',
                  'religion' => 'Not specified',
                  'cast' => 'Not specified',
                  'sub_caste' => 'Not specified',
                  'education' => 'Not specified',
                  'occupation' => 'Not specified',
                  'employed_in' => 'Not specified',
                  'annual_income' => 'Not specified',
                  'dob' => $user->dob ?? 'N/A',
                  'age' => $user->age ?? 'N/A'
              ];
          }

          // Create new PDF document
          $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

          // Set document information
          $pdf->SetCreator(PDF_CREATOR);
          $pdf->SetAuthor('SKY THIRUMANAM');
          $pdf->SetTitle('Profile - ' . ($profile->first_name ?? '') . ' ' . ($profile->last_name ?? ''));
          $pdf->SetSubject('Profile Information');
          $pdf->SetKeywords('Profile, Matrimony, SKY THIRUMANAM');

          // Set default header data
          $pdf->SetHeaderData('', 0, 'SKY THIRUMANAM', 'Profile Information');

          // Set header and footer fonts
          $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
          $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

          // Set default monospaced font
          $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

          // Set margins
          $pdf->SetMargins(15, 15, 15);
          $pdf->SetHeaderMargin(5);
          $pdf->SetFooterMargin(10);

          // Set auto page breaks
          $pdf->SetAutoPageBreak(TRUE, 15);

          // Set image scale factor
          $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

          // Add a page
          $pdf->AddPage();

          // Set font
          $pdf->SetFont('helvetica', '', 10);

          // Add profile image if exists
          $imagePath = '';
          if (!empty($profile->image) && file_exists(FCPATH . 'uploads/profiles/' . $profile->image)) {
              $imagePath = FCPATH . 'uploads/profiles/' . $profile->image;
          } elseif (!empty($user->image) && file_exists(FCPATH . 'uploads/profiles/' . $user->image)) {
              $imagePath = FCPATH . 'uploads/profiles/' . $user->image;
          }
          
          if ($imagePath && file_exists($imagePath)) {
              $pdf->Image($imagePath, 15, 25, 40, 0, '', '', 'T', false, 300, '', false, false, 0, false, false, false);
          }

          // Profile Information
          $html = '<h1 style="text-align:center;font-size:18px;margin-bottom:20px;">Profile Information</h1>';
          $html .= '<table border="0.5" cellspacing="0" cellpadding="5" style="width:100%;font-size:10px;">';
          
          // Basic Information
          $html .= '<tr><td colspan="2" style="background-color:#f2f2f2;font-weight:bold;"><strong>Basic Information</strong></td></tr>';
          $html .= '<tr><td width="30%"><strong>Matrimony ID:</strong></td><td>' . ($profile->matrimony_id ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Name:</strong></td><td>' . ($profile->first_name ?? '') . ' ' . ($profile->last_name ?? '') . '</td></tr>';
          $html .= '<tr><td><strong>Gender:</strong></td><td>' . ($profile->gender ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Date of Birth:</strong></td><td>' . ($profile->dob ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Age:</strong></td><td>' . ($profile->age ?? 'N/A') . '</td></tr>';
          
          // Contact Information
          $html .= '<tr><td colspan="2" style="background-color:#f2f2f2;font-weight:bold;"><strong>Contact Information</strong></td></tr>';
          $html .= '<tr><td><strong>Email:</strong></td><td>' . ($user->email ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Phone:</strong></td><td>' . ($user->telephone ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Address:</strong></td><td>' . ($profile->address ?? 'N/A') . ', ' . ($profile->city ?? '') . ', ' . ($profile->state ?? '') . ', ' . ($profile->country ?? '') . '</td></tr>';
          
          // Religion Details
          $html .= '<tr><td colspan="2" style="background-color:#f2f2f2;font-weight:bold;"><strong>Religion Details</strong></td></tr>';
          $html .= '<tr><td><strong>Religion:</strong></td><td>' . ($profile->religion ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Caste:</strong></td><td>' . ($profile->cast ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Sub Caste:</strong></td><td>' . ($profile->sub_caste ?? 'N/A') . '</td></tr>';
          
          // Education & Career
          $html .= '<tr><td colspan="2" style="background-color:#f2f2f2;font-weight:bold;"><strong>Education & Career</strong></td></tr>';
          $html .= '<tr><td><strong>Education:</strong></td><td>' . ($profile->education ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Occupation:</strong></td><td>' . ($profile->occupation ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Employed In:</strong></td><td>' . ($profile->employed_in ?? 'N/A') . '</td></tr>';
          $html .= '<tr><td><strong>Annual Income:</strong></td><td>' . ($profile->annual_income ?? 'N/A') . '</td></tr>';
          
          $html .= '</table>';

          // Add content to PDF
          $pdf->writeHTML($html, true, false, true, false, '');
          
          // Add watermark
          $pdf->SetFont('helvetica', 'B', 50);
          $pdf->SetTextColor(230, 230, 230);
          $pdf->SetXY(0, 0);
          $pdf->Cell(0, $pdf->getPageHeight() / 2, 'SKY THIRUMANAM', 0, 1, 'C', 0, '', 0, false, 'T', 'M');
          
          // Reset font and color
          $pdf->SetFont('helvetica', '', 10);
          $pdf->SetTextColor(0, 0, 0);

          // Add footer
          $pdf->SetY(-15);
          $pdf->SetFont('helvetica', 'I', 8);
          $pdf->Cell(0, 10, 'Generated on ' . date('Y-m-d H:i:s') . ' | SKY THIRUMANAM', 0, false, 'C', 0, '', 0, false, 'T', 'M');

          // Generate a safe filename
          $filename = 'profile_' . 
                     (!empty($profile->matrimony_id) ? $profile->matrimony_id : 
                     (!empty($user->id) ? $user->id : 'user')) . '.pdf';
          
          // Generate a safe filename
          $filename = 'profile_' . 
                     (!empty($profile->matrimony_id) ? $profile->matrimony_id : 
                     (!empty($user->id) ? $user->id : 'user')) . '.pdf';
          
          // Clear any previous output
          if (ob_get_level()) {
              ob_end_clean();
          }
          
          // Set headers for PDF download
          header('Content-Type: application/pdf');
          header('Content-Disposition: attachment; filename="' . $filename . '"');
          header('Content-Transfer-Encoding: binary');
          header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
          header('Pragma: public');
          
          // Output PDF for download
          $pdf->Output($filename, 'D');
          exit();

      } catch (\Exception $e) {
          log_message('error', 'PDF Generation Error: ' . $e->getMessage() . ' - ' . $e->getTraceAsString());
          

          if (headers_sent($headerFile, $headerLine)) {
              log_message('error', "Headers already sent in $headerFile on line $headerLine");
              die("Error: Headers already sent in $headerFile on line $headerLine");
          }
          
          // If it's an AJAX request, return JSON response
          if ($this->request->isAJAX()) {
              return $this->response->setJSON([
                  'status' => 'error',
                  'message' => 'Failed to generate PDF: ' . $e->getMessage()
              ]);
          }
          
          // Otherwise, redirect back with error message
          return redirect()->back()->with('error', 'Failed to generate PDF: ' . $e->getMessage())->withInput();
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