<?php

namespace App\Controllers;

use \App\Models\Authusers;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Message;
use Exception;

class Home extends BaseController
{
    public $session;
    public $db;
    public $usermodel;
    public $data;
    public $date;

    public function __construct()
    {
        $this->session = session();
        $this->usermodel = new Authusers();
        $this->data['session'] = $this->session;
        $this->data['uri'] = service('uri');
        helper(['url', 'session', 'custom', 'number', 'form']);
        $this->data['title'] = "";
        $this->date = date("Y-m-d h:i:s");
        $this->db = db_connect();
    }
    public function index()
    {
        helper('url');
        helper('form');
        $perPage = 9;
        $current_page = (int) ($this->request->getGet('page') ?? 1);

        $Testimonial = new \App\Models\Testimonial();
        $Banners = new \App\Models\Banners();
        $Howitworks = new \App\Models\Howitworks();
        $Highlights = new \App\Models\Highlights();
        $Recentcouples = new \App\Models\Recentcouples();
        $Blogs = new \App\Models\Blogs();
        $profileModel = new \App\Models\Create_profile();

        $listings = $Highlights->select('*')->where('visibility', 'Public')->orderBy('id', 'DESC');
        $howitworks = $Howitworks->select('*')->where('visibility', 'Public')->orderBy('id', 'DESC');
        $banners = $Banners->select('*')->where('visibility', 'Public')->orderBy('id', 'DESC');
        $recentcouples = $Recentcouples->select('*')->where('visibility', 'Public')->orderBy('id', 'DESC');
        $testimonial = $Testimonial->select('*')->where('visibility', 'Public')->orderBy('id', 'DESC');
        $blogs = $Blogs->select('*')->where('visibility', 'Public')->orderBy('id', 'DESC');

        $this->data['blogs'] = $blogs->paginate($perPage);
        $this->data['testimonial'] = $testimonial->paginate($perPage);
        $this->data['howitworks'] = $howitworks->paginate($perPage);
        $this->data['listings'] = $listings->paginate($perPage);
        $this->data['recentcouples'] = $recentcouples->paginate($perPage);
        $this->data['banners'] = $banners->paginate($perPage);
        // Fetch a limited set of admin-accepted profiles for the homepage slider (no pagination needed here)
        $this->data['profile'] = $profileModel
            ->orderBy('id', 'DESC')
            ->whereIn('visibility', ['Accepted', 'Accepted '])
            ->findAll(12);

        // Check if the user is logged in
        $this->data['is_logged_in'] = session()->has('user_id'); // Assuming 'user_id' is set when the user logs in

        $pager = $listings->pager;
        $total = $pager->getTotal('default');
        $this->data['total_result'] = $total;
        $this->data['pager_links'] = $pager->makeLinks($current_page, $perPage, $total, 'custom_view');

        return view('frontend/index', $this->data);
    }
    public function single_blog($slug)
    {
        try {
            $Blogs = new \App\Models\Blogs();

            if (!$Blog = $Blogs->where('slug', $slug)->where('visibility', 'Public')->first()) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }

            $this->data['title'] = $Blog->meta_title;
            $this->data['description'] = $Blog->meta_description;
            $this->data['blog'] = $Blog;

            // Fetch recent blogs
            $this->data['recent_blogs'] = $Blogs->where('visibility', 'Public')
                ->orderBy('created_on', 'DESC')
                ->findAll(6);

            // Fetch related blogs based on meta_title similarity
            $this->data['related_blogs'] = $Blogs->where('visibility', 'Public')
                ->where('slug !=', $slug) // Exclude the current blog
                ->like('meta_title', $Blog->meta_title) // Match similar meta_title
                ->orderBy('created_on', 'DESC')
                ->findAll(6); // Limit results

            return view('frontend/blog/single-blog', $this->data);
        } catch (\Exception $e) {
            throw new \RuntimeException($e->getMessage(), $e->getCode(), $e);
        }
    }
    public function blogs()
    {
        helper('form');
        $perPage = 9;
        $current_page = (int) ($this->request->getGet('page') ?? 1);
        $this->data['title'] = "Empire Construction Blog | Answers to Your Construction Questions";
        $this->data['description'] = "Stop stressing about your construction project! Empire Construction Blog provides clear answers & expert advice on all things construction. Find solutions now!";


        $Blogs = new \App\Models\Blogs();

        $listings = $Blogs
            ->select('*')
            ->where('visibility', 'Public')->orderBy('id', 'DESC');


        $this->data['listings'] = $listings->paginate($perPage);
        $pager = $listings->pager;


        $total = $pager->getTotal('default');
        $this->data['total_result'] = $total;

        $this->data['pager_links'] = $pager->makeLinks($current_page, $perPage, $total, 'custom_view');



        return view('frontend/blog/blogs', $this->data);
    }
    public function coming_soon()
    {
        return view('frontend/coming-soon', $this->data);
    }
    public function about()
    {
        helper('form');
        $perPage = 9;
        $current_page = (int) ($this->request->getGet('page') ?? 1);
        $About = new \App\Models\About();
        $Testimonial = new \App\Models\Testimonial();
        $listings = $About
            ->select('*')
            ->where('visibility', 'Public')->orderBy('id', 'DESC');

        $testimonial = $Testimonial
            ->select('*')
            ->where('visibility', 'Public')->orderBy('id', 'DESC');

        $this->data['testimonial'] = $testimonial->paginate($perPage);
        $this->data['listings'] = $listings->paginate($perPage);
        $pager = $listings->pager;
        $total = $pager->getTotal('default');
        $this->data['total_result'] = $total;
        $this->data['pager_links'] = $pager->makeLinks($current_page, $perPage, $total, 'custom_view');
        return view('frontend/about', $this->data);
    }
    public function contact()
    {
        return view('frontend/contact', $this->data);
    }
    public function post_contactus()
    {
        try {
            // Define validation rules
            $rules = [
                'name' => [
                    'label' => 'Name',
                    'rules' => "trim|required|alpha_space|min_length[2]",
                    'errors' => [
                        'required' => 'The {field} field is required.',
                        'alpha_space' => 'The {field} can only contain letters and spaces.',
                        'min_length' => 'The {field} must be at least 2 characters long.',
                    ],
                ],
                'telephone' => [
                    'label' => 'Phone Number',
                    'rules' => "trim|required|numeric|exact_length[10]",
                    'errors' => [
                        'required' => 'The {field} field is required.',
                        'numeric' => 'The {field} must contain only numbers.',
                        'exact_length' => 'The {field} must be exactly 10 digits.',
                    ],
                ],
                'email' => [
                    'label' => 'Email',
                    'rules' => "trim|required|valid_email|max_length[50]",
                    'errors' => [
                        'required' => 'The {field} field is required.',
                        'valid_email' => 'Please enter a valid {field} address.',
                        'max_length' => 'The {field} cannot exceed 50 characters.',
                    ],
                ],
                'message' => [
                    'label' => 'Message',
                    'rules' => "trim|required",
                    'errors' => [
                        'required' => 'The {field} field is required.',
                    ],
                ]
            ];

            // Validate form fields
            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // Save the data if validation passes
            $contact_us = new \App\Models\Contact_enquiries();
            $query = $contact_us->insert([
                'name' => $this->request->getPost("name"),
                'telephone' => $this->request->getPost("telephone"),
                'email' => $this->request->getPost("email"),
                'comments' => $this->request->getPost("message"),
            ]);

            if ($query) {
                return redirect()->back()->with('success', 'Form submitted successfully 💫');
            }

            // If data insertion fails
            throw new \Exception("Unable to store data");
        } catch (\Throwable $th) {
            return redirect()->back()->withInput()->with('error', $th->getMessage());
        }
    }
    public function post_enquiry()
    {
        try {
            $rules = [
                'name' => [
                    'label' => 'Name',
                    'rules' => "trim|required|alpha_space|min_length[2]",
                    'errors' => [
                        'required' => 'The {field} field is required.',
                        'alpha_space' => 'The {field} should contain only alphabets and spaces.',
                        'min_length' => 'The {field} must be at least 2 characters long.',
                    ]
                ],
                'telephone' => [
                    'label' => 'Phone Number',
                    'rules' => "trim|required|numeric|exact_length[10]",
                    'errors' => [
                        'required' => 'The {field} field is required.',
                        'numeric' => 'The {field} should contain only numbers.',
                        'exact_length' => 'The {field} must be exactly 10 digits.',
                    ]
                ],
                'email' => [
                    'label' => 'Email',
                    'rules' => "trim|required|valid_email|max_length[50]",
                    'errors' => [
                        'required' => 'The {field} field is required.',
                        'valid_email' => 'Enter a valid {field} address.',
                        'max_length' => 'The {field} cannot exceed 50 characters.',
                    ]
                ],
                'service' => [
                    'label' => 'Service',
                    'rules' => "trim|required|max_length[50]",
                    'errors' => [
                        'required' => 'Please select a {field}.',
                        'max_length' => 'The {field} cannot exceed 50 characters.',
                    ]
                ],
                'comments' => [
                    'label' => 'Comments',
                    'rules' => "trim|required|min_length[5]",
                    'errors' => [
                        'required' => 'The {field} field is required.',
                        'min_length' => 'The {field} must be at least 5 characters long.',
                    ]
                ],
                // CAPTCHA validation removed
            ];

            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors' => $this->validator->getErrors()
                ]);
            }

            // Store data
            $enquiryModel = new \App\Models\Enquiries();
            $query = $enquiryModel->insert([
                'name' => $this->request->getPost("name"),
                'telephone' => $this->request->getPost("telephone"),
                'email' => $this->request->getPost("email"),
                'service' => $this->request->getPost("service"),
                'comments' => $this->request->getPost("comments"),
            ]);

            if ($query) {
                return $this->response->setJSON(['success' => true]);
            }

            throw new \Exception("Unable to store data.");
        } catch (\Throwable $th) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => ['general' => 'An error occurred: ' . $th->getMessage()]
            ]);
        }
    }
    public function service()
    {
        helper('form');
        $perPage = 9;
        $current_page = (int) ($this->request->getGet('page') ?? 1);
        $Projects = new \App\Models\Projects();
        $Blogs = new \App\Models\Blogs();
        $listings = $Projects
            ->select('*')
            ->where('visibility', 'Public')->orderBy('id', 'DESC');

        $blogs = $Blogs
            ->select('*')
            ->where('visibility', 'Public')->orderBy('id', 'DESC');

        $this->data['listings'] = $listings->paginate($perPage);
        $this->data['blogs'] = $blogs->paginate($perPage);
        $pager = $listings->pager;
        $total = $pager->getTotal('default');
        $this->data['total_result'] = $total;
        $this->data['pager_links'] = $pager->makeLinks($current_page, $perPage, $total, 'custom_view');
        return view('frontend/service', $this->data);
    }
    public function register()
    {
        return view('frontend/auth/sign-up', $this->data);
    }
    public function settings()
    {
        $userId = session()->get('user_id');

        if ($userId) {
            $user = $this->usermodel->find($userId);
            $profileModel = new \App\Models\Create_profile();
            $userProfile = $profileModel->where('user_id', $userId)->first();
            $data['user'] = $user;
            $data['profileImage'] = $userProfile->image; // Pass profile image

            return view('frontend/settings', $data);
        } else {
            return redirect()->to(base_url('/login'));
        }
    }
    public function reset_password()
    {
        return view('frontend/auth/reset-password', $this->data);
    }
    public function thanks_register()
    {
        return view('frontend/thanks-register', $this->data);
    }
    public function thanks_profile()
    {
        return view('frontend/thanks-profile', $this->data);
    }
    public function interest_send()
    {
        return view('frontend/interest-send', $this->data);
    }
    public function interest()
    {
        $session = session();
        $userId = $session->get('user_id');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $profileModel = new \App\Models\Create_profile();
        $requestModel = new \App\Models\UserRequest();

        // Fetch the logged-in user's profile
        $userProfile = $profileModel->where('user_id', $userId)->first();

        // Pass the profile image to the data array
        $this->data['profileImage'] = $userProfile->image;

        $userRequestsTo = $requestModel
            ->where('user_id', $userId)
            ->findAll();

        $userRequestsFrom = $requestModel
            ->where('profile_user_id', $userId)
            ->where('status', 'Accepted')
            ->findAll();

        $requestedToProfiles = [];
        foreach ($userRequestsTo as $request) {
            $profile = $profileModel->where('user_id', $request->profile_user_id)->first();
            $requestedToProfiles[] = [
                'profile' => $profile,
                'request' => $request
            ];
        }

        $requestedFromProfiles = [];
        foreach ($userRequestsFrom as $request) {
            $profile = $profileModel->where('user_id', $request->user_id)->first();
            $requestedFromProfiles[] = [
                'profile' => $profile,
                'request' => $request
            ];
        }

        $this->data['title'] = "Your Interests";
        $this->data['requestedToProfiles'] = $requestedToProfiles;
        $this->data['requestedFromProfiles'] = $requestedFromProfiles;

        return view('frontend/interest', $this->data);
    }
    public function update_password()
    {
        return view('frontend/auth/password-updated', $this->data);
    }
    public function login()
    {
        $this->data = [
            'islogged' => session()->get('login'),
            'username' => session()->get('username'),
            'email' => session()->get('email'),
            'token' => session()->get('token'),
            'user_id' => session()->get('user_id'),
        ];

        return view('frontend/auth/login', $this->data);
    }
    private function setProfileData()
    {
        $hours = [];
        for ($i = 0; $i < 24; $i++) {
            $hours[$i] = str_pad($i, 2, "0", STR_PAD_LEFT);
        }

        $mintues = [];
        for ($i = 0; $i < 60; $i++) {
            $mintues[$i] = str_pad($i, 2, "0", STR_PAD_LEFT);
        }

        $inches = [];
        for ($i = 0; $i <= 99; $i++) {
            $inches[$i] = $i . " inches";
        }

        $cms = [];
        for ($i = 0; $i <= 250; $i++) {
            $cms[$i] = $i . " cm";
        }

        $this->data['Options'] = [
            'shift' => [
                'AM' => 'AM',
                'PM' => "PM",
            ],
            'rasi' => [
                '' => 'Select',
                'Mesham (Aries)' => 'Mesham (Aries)',
                'Rishabam (Taurus)' => 'Rishabam (Taurus)',
                'Mithunam (Gemini)' => 'Mithunam (Gemini)',
                'Kadakam (Cancer)' => 'Kadakam (Cancer)',
                'Simham (Leo)' => 'Simham (Leo)',
                'Kanni (Virgo)' => 'Kanni (Virgo)',
                'Thulam (Libra)' => 'Thulam (Libra)',
                'Viruchikam (Scorpio)' => 'Viruchikam (Scorpio)',
                'Thanu (Sagittarius)' => 'Thanu (Sagittarius)',
                'Makaram (Capricorn)' => 'Makaram (Capricorn)',
                'Kumbam (Aquarius)' => 'Kumbam (Aquarius)',
                'Meenam (Pisces)' => 'Meenam (Pisces)',
            ],
            'religion' => [
                '' => 'Select',
                'Hindu' => 'Hindu',
                'Christian' => 'Christian',
                'Muslim' => 'Muslim',
                'Other' => 'Other',
            ],
            'gender' => [
                '' => 'Select',
                'Male' => 'Male',
                'Female' => 'Female',
            ],
            'employed_in' => [
                '' => 'Select',
                'Government' => 'Government',
                'Private' => 'Private',
                'Business' => 'Business',
                'Not Working' => 'Not Working',
            ],
            'country' => [
                '' => 'Select',
                'Afghanistan' => 'Afghanistan',
                'Albania' => 'Albania',
                'Algeria' => 'Algeria',
                'Andorra' => 'Andorra',
                'Angola' => 'Angola',
                'Antigua and Barbuda' => 'Antigua and Barbuda',
                'Argentina' => 'Argentina',
                'Armenia' => 'Armenia',
                'Australia' => 'Australia',
                'Austria' => 'Austria',
                'Azerbaijan' => 'Azerbaijan',
                'Bahamas' => 'Bahamas',
                'Bahrain' => 'Bahrain',
                'Bangladesh' => 'Bangladesh',
                'Barbados' => 'Barbados',
                'Belarus' => 'Belarus',
                'Belgium' => 'Belgium',
                'Belize' => 'Belize',
                'Benin' => 'Benin',
                'Bhutan' => 'Bhutan',
                'Bolivia' => 'Bolivia',
                'Bosnia and Herzegovina' => 'Bosnia and Herzegovina',
                'Botswana' => 'Botswana',
                'Brazil' => 'Brazil',
                'Brunei' => 'Brunei',
                'Bulgaria' => 'Bulgaria',
                'Burkina Faso' => 'Burkina Faso',
                'Burundi' => 'Burundi',
                'Cabo Verde' => 'Cabo Verde',
                'Cambodia' => 'Cambodia',
                'Cameroon' => 'Cameroon',
                'Canada' => 'Canada',
                'Central African Republic' => 'Central African Republic',
                'Chad' => 'Chad',
                'Chile' => 'Chile',
                'China' => 'China',
                'Colombia' => 'Colombia',
                'Comoros' => 'Comoros',
                'Congo (Congo-Brazzaville)' => 'Congo (Congo-Brazzaville)',
                'Costa Rica' => 'Costa Rica',
                'Croatia' => 'Croatia',
                'Cuba' => 'Cuba',
                'Cyprus' => 'Cyprus',
                'Czechia (Czech Republic)' => 'Czechia (Czech Republic)',
                'Denmark' => 'Denmark',
                'Djibouti' => 'Djibouti',
                'Dominica' => 'Dominica',
                'Dominican Republic' => 'Dominican Republic',
                'Ecuador' => 'Ecuador',
                'Egypt' => 'Egypt',
                'El Salvador' => 'El Salvador',
                'Equatorial Guinea' => 'Equatorial Guinea',
                'Eritrea' => 'Eritrea',
                'Estonia' => 'Estonia',
                'Eswatini' => 'Eswatini',
                'Ethiopia' => 'Ethiopia',
                'Fiji' => 'Fiji',
                'Finland' => 'Finland',
                'France' => 'France',
                'Gabon' => 'Gabon',
                'Gambia' => 'Gambia',
                'Georgia' => 'Georgia',
                'Germany' => 'Germany',
                'Ghana' => 'Ghana',
                'Greece' => 'Greece',
                'Grenada' => 'Grenada',
                'Guatemala' => 'Guatemala',
                'Guinea' => 'Guinea',
                'Guinea-Bissau' => 'Guinea-Bissau',
                'Guyana' => 'Guyana',
                'Haiti' => 'Haiti',
                'Honduras' => 'Honduras',
                'Hungary' => 'Hungary',
                'Iceland' => 'Iceland',
                'India' => 'India',
                'Indonesia' => 'Indonesia',
                'Iran' => 'Iran',
                'Iraq' => 'Iraq',
                'Ireland' => 'Ireland',
                'Israel' => 'Israel',
                'Italy' => 'Italy',
                'Jamaica' => 'Jamaica',
                'Japan' => 'Japan',
                'Jordan' => 'Jordan',
                'Kazakhstan' => 'Kazakhstan',
                'Kenya' => 'Kenya',
                'Kiribati' => 'Kiribati',
                'Kuwait' => 'Kuwait',
                'Kyrgyzstan' => 'Kyrgyzstan',
                'Laos' => 'Laos',
                'Latvia' => 'Latvia',
                'Lebanon' => 'Lebanon',
                'Lesotho' => 'Lesotho',
                'Liberia' => 'Liberia',
                'Libya' => 'Libya',
                'Liechtenstein' => 'Liechtenstein',
                'Lithuania' => 'Lithuania',
                'Luxembourg' => 'Luxembourg',
                'Madagascar' => 'Madagascar',
                'Malawi' => 'Malawi',
                'Malaysia' => 'Malaysia',
                'Maldives' => 'Maldives',
                'Mali' => 'Mali',
                'Malta' => 'Malta',
                'Marshall Islands' => 'Marshall Islands',
                'Mauritania' => 'Mauritania',
                'Mauritius' => 'Mauritius',
                'Mexico' => 'Mexico',
                'Micronesia' => 'Micronesia',
                'Moldova' => 'Moldova',
                'Monaco' => 'Monaco',
                'Mongolia' => 'Mongolia',
                'Montenegro' => 'Montenegro',
                'Morocco' => 'Morocco',
                'Mozambique' => 'Mozambique',
                'Myanmar (Burma)' => 'Myanmar (Burma)',
                'Namibia' => 'Namibia',
                'Nauru' => 'Nauru',
                'Nepal' => 'Nepal',
                'Netherlands' => 'Netherlands',
                'New Zealand' => 'New Zealand',
                'Nicaragua' => 'Nicaragua',
                'Niger' => 'Niger',
                'Nigeria' => 'Nigeria',
                'North Korea' => 'North Korea',
                'North Macedonia' => 'North Macedonia',
                'Norway' => 'Norway',
                'Oman' => 'Oman',
                'Pakistan' => 'Pakistan',
                'Palau' => 'Palau',
                'Palestine State' => 'Palestine State',
                'Panama' => 'Panama',
                'Papua New Guinea' => 'Papua New Guinea',
                'Paraguay' => 'Paraguay',
                'Peru' => 'Peru',
                'Philippines' => 'Philippines',
                'Poland' => 'Poland',
                'Portugal' => 'Portugal',
                'Qatar' => 'Qatar',
                'Romania' => 'Romania',
                'Russia' => 'Russia',
                'Rwanda' => 'Rwanda',
                'Saint Kitts and Nevis' => 'Saint Kitts and Nevis',
                'Saint Lucia' => 'Saint Lucia',
                'Saint Vincent and the Grenadines' => 'Saint Vincent and the Grenadines',
                'Samoa' => 'Samoa',
                'San Marino' => 'San Marino',
                'Sao Tome and Principe' => 'Sao Tome and Principe',
                'Saudi Arabia' => 'Saudi Arabia',
                'Senegal' => 'Senegal',
                'Serbia' => 'Serbia',
                'Seychelles' => 'Seychelles',
                'Sierra Leone' => 'Sierra Leone',
                'Singapore' => 'Singapore',
                'Slovakia' => 'Slovakia',
                'Slovenia' => 'Slovenia',
                'Solomon Islands' => 'Solomon Islands',
                'Somalia' => 'Somalia',
                'South Africa' => 'South Africa',
                'South Korea' => 'South Korea',
                'South Sudan' => 'South Sudan',
                'Spain' => 'Spain',
                'Sri Lanka' => 'Sri Lanka',
                'Sudan' => 'Sudan',
                'Suriname' => 'Suriname',
                'Sweden' => 'Sweden',
                'Switzerland' => 'Switzerland',
                'Syria' => 'Syria',
                'Tajikistan' => 'Tajikistan',
                'Tanzania' => 'Tanzania',
                'Thailand' => 'Thailand',
                'Timor-Leste' => 'Timor-Leste',
                'Togo' => 'Togo',
                'Tonga' => 'Tonga',
                'Trinidad and Tobago' => 'Trinidad and Tobago',
                'Tunisia' => 'Tunisia',
                'Turkey' => 'Turkey',
                'Turkmenistan' => 'Turkmenistan',
                'Tuvalu' => 'Tuvalu',
                'Uganda' => 'Uganda',
                'Ukraine' => 'Ukraine',
                'United Arab Emirates' => 'United Arab Emirates',
                'United Kingdom' => 'United Kingdom',
                'United States' => 'United States',
                'Uruguay' => 'Uruguay',
                'Uzbekistan' => 'Uzbekistan',
                'Vanuatu' => 'Vanuatu',
                'Vatican City' => 'Vatican City',
                'Venezuela' => 'Venezuela',
                'Vietnam' => 'Vietnam',
                'Yemen' => 'Yemen',
                'Zambia' => 'Zambia',
                'Zimbabwe' => 'Zimbabwe'
            ],
            'physcial_status' => [
                '' => 'Select',
                'Normal ' => 'Normal ',
                'Physically Challenged' => 'Physically Challenged',
            ],
            'education' => [
                '' => 'Select',
                '10th' => '10th',
                '12th' => '12th',
                'Diploma' => 'Diploma',
                'Bachelor Degree' => 'Bachelor Degree',
                'Master Degree' => 'Master Degree',
            ],
            'community' => [
                '' => 'Select',
                'OC' => 'OC',
                'BC' => 'BC',
                'BCM' => 'BCM',
                'MBC' => 'MBC',
                'DNC' => 'DNC',
                'SC' => 'SC ',
                'SCA' => 'SC(A))',
                'ST' => 'ST',
                'Others' => 'Others / Not Specified'
            ],

            'cast' => [
                '' => 'Select',
                'Other' => 'Other',
                'Don\'t wish to specify' => 'Don\'t wish to specify',

                // Castes (Alphabetical Order)
                'Achari / Asari' => 'Achari / Asari',
                'Adi Dravidar' => 'Adi Dravidar',
                'Agamudaiyar' => 'Agamudaiyar',
                'Agamudayar / Arcot / Thuluva Vellalar' => 'Agamudayar / Arcot / Thuluva Vellalar',
                'Ahamudayar' => 'Ahamudayar',
                'Ambalakarar' => 'Ambalakarar',
                'Arunthathiyar' => 'Arunthathiyar',
                'Brahmin – Iyer' => 'Brahmin – Iyer',
                'Brahmin – Iyengar' => 'Brahmin – Iyengar',
                'Brahmin – Others' => 'Brahmin – Others',
                'Chettiar' => 'Chettiar',
                'Devandra Kula Vellalar' => 'Devandra Kula Vellalar',
                'Devar / Mukkulathor' => 'Devar / Mukkulathor',
                'Elur Chetty' => 'Elur Chetty',
                'Gavara' => 'Gavara',
                'Gounder' => 'Gounder',
                'Irula' => 'Irula',
                'Isai Vellalar' => 'Isai Vellalar',
                'Kallar' => 'Kallar',
                'Kamma' => 'Kamma',
                'Kapu' => 'Kapu',
                'Komutti' => 'Komutti',
                'Kongu Vellalar' => 'Kongu Vellalar',
                'Kulalar' => 'Kulalar',
                'Kurumba / Kuruba' => 'Kurumba / Kuruba',
                'Malaiyali' => 'Malaiyali',
                'Maravar' => 'Maravar',
                'Mudaliyar' => 'Mudaliyar',
                'Mudugar' => 'Mudugar',
                'Mukkulathor' => 'Mukkulathor',
                'Mutharaiyar/Muthuraja' => 'Mutharaiyar/Muthuraja',
                'Nadar' => 'Nadar',
                'Naidu' => 'Naidu',
                'Nanjil Nattu Vellalar' => 'Nanjil Nattu Vellalar',
                'Nayakkar' => 'Nayakkar',
                'Pallar / Devendra Kula Vellalar' => 'Pallar / Devendra Kula Vellalar',
                'Pandaram' => 'Pandaram',
                'Paraiyar' => 'Paraiyar',
                'Parkavakulam / Udayar' => 'Parkavakulam / Udayar',
                'Pillai' => 'Pillai',
                'Reddy' => 'Reddy',
                'Saiva Vellalar' => 'Saiva Vellalar',
                'Scheduled Caste (SC)' => 'Scheduled Caste (SC)',
                'Scheduled Tribe (ST)' => 'Scheduled Tribe (ST)',
                'Sengunthar / Kaikolar' => 'Sengunthar / Kaikolar',
                'Sozhiya Vellalar' => 'Sozhiya Vellalar',
                'Sourashtra' => 'Sourashtra',
                'Thevar' => 'Thevar',
                'Thottia Naicker' => 'Thottia Naicker',
                'Thuluva Vellalar' => 'Thuluva Vellalar',
                'Udaiyar' => 'Udaiyar',
                'Vanniyar' => 'Vanniyar',
                'Vellalar' => 'Vellalar',
                'Vishwakarma (Carpenter, Goldsmith, Blacksmith, Sculptor, Stone Mason)' => 'Vishwakarma (Carpenter, Goldsmith, Blacksmith, Sculptor, Stone Mason)',
                'Yadava' => 'Yadava',
                'Yanadi' => 'Yanadi',
                'Others (Tamil Nadu)' => 'Others (Tamil Nadu)',
            ],
            'asset' => [
                '' => 'Select',
                'None' => "None",
                'Own House' => "Own House",
                'Own Land' => "Own Land",
                'Own Bike' => "Own Bike",
                'Own Car & Bike' => "Own Car & Bike",
                'Own Business' => "Own Business",
                'Gold' => "Gold",
                'Stocks & Investments' => "Stocks & Investments",
                'Extra Property' => "Extra Property",
            ],
            'familytype' => [
                '' => 'Select',
                'Joint Family' => "Joint Family",
                'Nuclear Family' => "Nuclear Family",
                'Extended Family' => "Extended Family",
                'Other' => "Other",
            ],
            'materialstatus' => [
                '' => 'Select',
                'Married' => "Married",
                'Unmarried' => "Unmarried",
            ],
            'skincolor' => [
                '' => 'Select',
                'Fair' => 'Fair',
                'Black' => 'Black',
                'Very Fair / Medium' => 'Very Fair / Medium',
            ],
            'willing' => [
                '' => 'Select',
                'Yes' => 'Yes',
                'No' => "No",
            ],
            'gstfilling' => [
                '' => 'Select',
                'Yes' => 'Yes',
                'No' => "No",
            ],
            'gender' => [
                '' => 'Select',
                'Male' => 'Male',
                'Female' => "Female",
            ],
            'salaryper' => [
                '' => 'Select',
                '/-Month' => '/-Month',
                '/-Year' => "/-Year",
            ],
            'jobform' => [
                '' => 'Select',
                'MNC' => 'MNC',
                'IT' => "IT",
                'Pvt.Ltd' => "Pvt.Ltd",
                'StartUp Company' => "StartUp Company",
            ],
            'hours' => $hours,
            'mintues' => $mintues,
            'feet' => $inches,
            'cm' => $cms,
        ];
    }
    public function create_profile()
    {
        $this->setProfileData();
        $this->data['title'] = "Create Profile";
        return view('frontend/profile/create-profile', $this->data);
    }
    public function edit_profile()
    {
        $user_id = session()->get('user_id');
        if (!$user_id) {
            return redirect()->to('login')->with('error', 'Please login first.');
        }

        $Create_profile = new \App\Models\Create_profile();
        $profileData = $Create_profile->where('user_id', $user_id)->first();

        if (!$profileData) {
            return redirect()->to('profile/create-profile')->with('error', 'No profile found. Please create one first.');
        }

        $this->setProfileData();
        $this->data['profileData'] = $profileData;
        $this->data['title'] = "Edit Profile";

        return view('frontend/profile/edit-profile', $this->data);
    }
    public function handle_profile()
    {
        try {
            // Retrieve user ID from session
            $user_id = session()->get('user_id');
            if (!$user_id) {
                return redirect()->to('login')->with('error', 'Please login first.');
            }

            // Initialize Create_profile model
            $Create_profile = new \App\Models\Create_profile();

            // Check if image is uploaded
            if ($imagefile = $this->request->getFile('image')) {
                if ($imagefile->isValid() && !$imagefile->hasMoved()) {
                    // Validate the size of the image (3MB limit)
                    if ($imagefile->getSize() > 3 * 1024 * 1024) { // 3MB in bytes
                        return redirect()->back()->withInput()->with('error_image', 'Image size exceeds the 3MB limit.');
                    }
                    // Process the image upload if validation passes
                    $imagename = $this->uploadImage('image');
                } else {
                    return redirect()->back()->withInput()->with('error_image', 'Invalid image file.');
                }
            } else {
                return redirect()->back()->withInput()->with('error_image', 'Please upload a valid image.');
            }
            $dob = $this->request->getPost('dob');
            $age = null;

            if (!empty($dob)) {
                $dobDate = new \DateTime($dob);
                $today = new \DateTime();
                $age = $today->diff($dobDate)->y;
            }
            $upload_jadhagam = null;
            if ($jadhagamFile = $this->request->getFile('upload_jadhagam')) {
                if ($jadhagamFile->isValid() && !$jadhagamFile->hasMoved()) {
                    if ($jadhagamFile->getSize() > 3 * 1024 * 1024) { // 3MB
                        return redirect()->back()->withInput()->with('error_jadhagam', 'Jadhagam file size exceeds the 3MB limit.');
                    }
                    $upload_jadhagam = $jadhagamFile->getRandomName();
                    $jadhagamFile->move(FCPATH . 'uploads/jadhagam', $upload_jadhagam);
                }
            }
            $upload_secimage = null;
            if ($secimageFile = $this->request->getFile('upload_secimage')) {
                if ($secimageFile->isValid() && !$secimageFile->hasMoved()) {
                    if ($secimageFile->getSize() > 3 * 1024 * 1024) { // 3MB
                        return redirect()->back()->withInput()->with('error_secimage', 'secimage file size exceeds the 3MB limit.');
                    }
                    $upload_secimage = $secimageFile->getRandomName();
                    $secimageFile->move(FCPATH . 'uploads/secimage', $upload_secimage);
                }
            }
            $upload_thirdimage = null;
            if ($thirdimageFile = $this->request->getFile('upload_thirdimage')) {
                if ($thirdimageFile->isValid() && !$thirdimageFile->hasMoved()) {
                    if ($thirdimageFile->getSize() > 3 * 1024 * 1024) { // 3MB
                        return redirect()->back()->withInput()->with('error_thirdimage', 'thirdimage file size exceeds the 3MB limit.');
                    }
                    $upload_thirdimage = $thirdimageFile->getRandomName();
                    $thirdimageFile->move(FCPATH . 'uploads/thirdimage', $upload_thirdimage);
                }
            }
            $upload_navamsam_kattam = null;
            if ($navamsamFile = $this->request->getFile('upload_navamsam_kattam')) {
                if ($navamsamFile->isValid() && !$navamsamFile->hasMoved()) {
                    if ($navamsamFile->getSize() > 3 * 1024 * 1024) { // 3MB
                        return redirect()->back()->withInput()->with('error_navamsam', 'Navamsam file size exceeds the 3MB limit.');
                    }
                    $upload_navamsam_kattam = $navamsamFile->getRandomName();
                    $navamsamFile->move(FCPATH . 'uploads/navamsam', $upload_navamsam_kattam);
                }
            }
            $cast = $this->request->getPost('cast');
            $cast_custom = $this->request->getPost('cast_custom');

            if ($cast === 'Other' && !empty($cast_custom)) {
                $final_cast = $cast_custom;
            } else {
                $final_cast = $cast;
            }


            // Prepare data for profile creation
            $data = [
                'user_id' => $user_id,
                'first_name' => $this->request->getPost('first_name'),
                'last_name' => $this->request->getPost('last_name'),
                'fathername' => $this->request->getPost('fathername'),
                'mothername' => $this->request->getPost('mothername'),
                'email' => $this->request->getPost('email'),
                'mobileno' => $this->request->getPost('mobileno'),
                'gender' => $this->request->getPost('gender'),
                'country' => $this->request->getPost('country'),
                'state' => $this->request->getPost('state'),
                'city' => $this->request->getPost('city'), // override or use city_permanent if you renamed earlier
                'citizenship' => $this->request->getPost('citizenship'),
                'physcial_status' => $this->request->getPost('physcial_status'),
                'dob' => $dob,
                'age' => $age,
                'education' => $this->request->getPost('education'),
                'address' => $this->request->getPost('address'),
                'asset' => $this->request->getPost('asset'),
                'assetdetail' => $this->request->getPost('assetdetail'),
                'image' => $imagename,
                'upload_secimage' => $upload_secimage,
                'upload_thirdimage' => $upload_thirdimage,
                'rasi' => $this->request->getPost('rasi'),
                'nachatiram' => $this->request->getPost('nachatiram') ?? '',
                'cast' => $final_cast,
                'education_detail' => $this->request->getPost('education_detail'),
                'employed_in' => $this->request->getPost('employed_in'),
                'number_of_brothers' => $this->request->getPost('number_of_brothers'),
                'number_of_sisters_married' => $this->request->getPost('number_of_sisters_married'),
                'number_of_brothers_married' => $this->request->getPost('number_of_brothers_married'), 
                'number_of_sisters' => $this->request->getPost('number_of_sisters'),
                'occupation' => $this->request->getPost('occupation'),
                'skincolor' => $this->request->getPost('skincolor'),
                'company_business' => $this->request->getPost('company_business'),
                'annual_income' => $this->request->getPost('annual_income'),
                'namaz_frequency' => $this->request->getPost('namaz_frequency'),
                'church_attendance' => $this->request->getPost('church_attendance'),
                'upload_jadhagam' => $upload_jadhagam,
                'upload_navamsam_kattam' => $upload_navamsam_kattam,
                'gowthram' => $this->request->getPost('gowthram'),
                'feet' => $this->request->getPost('feet'),
                'cm' => $this->request->getPost('cm'),
                'weight' => $this->request->getPost('weight'),
                'bloodgroup' => $this->request->getPost('bloodgroup'),
                'religion' => $this->request->getPost('religion'),
                'community' => $this->request->getPost('community'),
                'mothertongue' => $this->request->getPost('mothertongue'),
                'materialstatus' => $this->request->getPost('materialstatus'),
                // 'willing' => $this->request->getPost('willing'),
                // 'languagespeak' => $this->request->getPost('languagespeak'),
                // 'languagewrite' => $this->request->getPost('languagewrite'),
                'fatheroccupation' => $this->request->getPost('fatheroccupation'),
                'motheroccupation' => $this->request->getPost('motheroccupation'),
                'sub_caste' => $this->request->getPost('sub_caste'),
                'familytype' => $this->request->getPost('familytype'),
                'visibility' => 'Public',
            ];

            $existingProfile = $Create_profile->where('user_id', $user_id)->first();

            if ($existingProfile) {
                // Update existing profile
                $Create_profile->update($existingProfile->id, $data);
                $actionMessage = 'Profile updated successfully!';
            } else {
                // Insert new profile
                $newProfileId = $Create_profile->insert($data, true);

                if ($newProfileId) {
                    // Generate matrimony_id in format "DIJS: <id>"
                    $matrimony_id = 'SKY000' . $newProfileId;
                    $Create_profile->update($newProfileId, ['matrimony_id' => $matrimony_id]);
                    $actionMessage = 'Profile created successfully!';
                } else {
                    return redirect()->back()->with('error', 'Failed to create profile.');
                }
            }

            return redirect()->to(base_url('/thanks-profile'))->with('success', $actionMessage);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong! Please try again.');
        }
    }
    public function handle_edit_profile()
    {
        try {
            $user_id = session()->get('user_id');
            if (!$user_id) {
                return redirect()->to('login')->with('error', 'Please login first.');
            }

            $Create_profile = new \App\Models\Create_profile();
            $existingProfile = $Create_profile->where('user_id', $user_id)->first();
            if (!$existingProfile) {
                return redirect()->back()->with('error', 'No profile found. Please create one first.');
            }
            $dob = $this->request->getPost('dob');
            $age = null;

            if (!empty($dob)) {
                try {
                    $dobDate = new \DateTime($dob);
                    $today = new \DateTime();
                    $age = $today->diff($dobDate)->y;
                } catch (\Exception $e) {
                    $age = null;
                }
            }

            // Check if an image is uploaded
            $imageFile = $this->request->getFile('image');
            if ($imageFile && $imageFile->isValid()) {
                $maxSize = 3 * 1024 * 1024; // 3MB limit

                // Check for image size limit
                if ($imageFile->getSize() > $maxSize) {
                    return redirect()->back()->with('error', 'Image size exceeds the 3MB limit.');
                }

                // Upload the image and keep the existing one if no new image is uploaded
                $imagename = $this->uploadImage('image', $existingProfile->image);
            } else {
                $imagename = $existingProfile->image; // Keep the old image
            }

            $jadhagamFile = $this->request->getFile('upload_jadhagam');
            if ($jadhagamFile && $jadhagamFile->isValid()) {
                if ($jadhagamFile->getSize() > 3 * 1024 * 1024) { // 3MB
                    return redirect()->back()->with('error', 'Jadhagam file size exceeds the 3MB limit.');
                }
                $upload_jadhagam = $jadhagamFile->getRandomName();
                $jadhagamFile->move(FCPATH . 'uploads/jadhagam', $upload_jadhagam);
            } else {
                $upload_jadhagam = $existingProfile->upload_jadhagam; // Keep old
            }

            $secimageFile = $this->request->getFile('upload_secimage');
            if ($secimageFile && $secimageFile->isValid()) {
                if ($secimageFile->getSize() > 3 * 1024 * 1024) { // 3MB
                    return redirect()->back()->with('error', 'Secimage file size exceeds the 3MB limit.');
                }
                $upload_secimage = $secimageFile->getRandomName();
                $secimageFile->move(FCPATH . 'uploads/secimage', $upload_secimage);
            } else {
                $upload_secimage = $existingProfile->upload_secimage; // Keep old
            }

            $thirdimageFile = $this->request->getFile('upload_thirdimage');
            if ($thirdimageFile && $thirdimageFile->isValid()) {
                if ($thirdimageFile->getSize() > 3 * 1024 * 1024) { // 3MB
                    return redirect()->back()->with('error', 'Secimage file size exceeds the 3MB limit.');
                }
                $upload_thirdimage = $thirdimageFile->getRandomName();
                $thirdimageFile->move(FCPATH . 'uploads/thirdimage', $upload_thirdimage);
            } else {
                $upload_thirdimage = $existingProfile->upload_thirdimage; // Keep old
            }


            // =========================
            // Handle Navamsam Kattam Upload
            // =========================
            $navamsamFile = $this->request->getFile('upload_navamsam_kattam');
            if ($navamsamFile && $navamsamFile->isValid()) {
                if ($navamsamFile->getSize() > 3 * 1024 * 1024) { // 3MB
                    return redirect()->back()->with('error', 'Navamsam kattam file size exceeds the 3MB limit.');
                }
                $upload_navamsam_kattam = $navamsamFile->getRandomName();
                $navamsamFile->move(FCPATH . 'uploads/navamsam', $upload_navamsam_kattam);
            } else {
                $upload_navamsam_kattam = $existingProfile->upload_navamsam_kattam; // Keep old
            }

            $data = [
                'first_name' => $this->request->getPost('first_name'),
                'last_name' => $this->request->getPost('last_name'),
                'fathername' => $this->request->getPost('fathername'),
                'mothername' => $this->request->getPost('mothername'),
                'email' => $this->request->getPost('email'),
                'mobileno' => $this->request->getPost('mobileno'),
                'gender' => $this->request->getPost('gender'),
                'country' => $this->request->getPost('country'),
                'state' => $this->request->getPost('state'),
                'city' => $this->request->getPost('city'), // override or use city_permanent if you renamed earlier
                'citizenship' => $this->request->getPost('citizenship'),
                'physcial_status' => $this->request->getPost('physcial_status'),
                'dob' => $dob,
                'age' => $age,
                'education_detail' => $this->request->getPost('education_detail'),
                'skincolor' => $this->request->getPost('skincolor'),
                'employed_in' => $this->request->getPost('employed_in'),
                'number_of_brothers' => $this->request->getPost('number_of_brothers'),
                'number_of_sisters_married' => $this->request->getPost('number_of_sisters_married'),
                'number_of_brothers_married' => $this->request->getPost('number_of_brothers_married'), 
                'number_of_sisters' => $this->request->getPost('number_of_sisters'),
                'occupation' => $this->request->getPost('occupation'),
                'company_business' => $this->request->getPost('company_business'),
                'annual_income' => $this->request->getPost('annual_income'),
                'namaz_frequency' => $this->request->getPost('namaz_frequency'),
                'church_attendance' => $this->request->getPost('church_attendance'),
                'upload_jadhagam' => $upload_jadhagam,
                'upload_navamsam_kattam' => $upload_navamsam_kattam,
                'upload_secimage' => $upload_secimage,
                'upload_thirdimage' => $upload_thirdimage,
                'education' => $this->request->getPost('education'),
                'address' => $this->request->getPost('address'),
                'hours' => (int) ($this->request->getPost('hours') ?? 0),
                'age' => $this->request->getPost('age'),
                'rasi' => $this->request->getPost('rasi'),
                'nachatiram' => $this->request->getPost('nachatiram') ?? '',
                'asset' => $this->request->getPost('asset'),
                'assetdetail' => $this->request->getPost('assetdetail'),
                'cast' => $this->request->getPost('cast'),
                'gowthram' => $this->request->getPost('gowthram'),
                'feet' => $this->request->getPost('feet'),
                'cm' => $this->request->getPost('cm'),
                'weight' => $this->request->getPost('weight'),
                'bloodgroup' => $this->request->getPost('bloodgroup'),
                'religion' => $this->request->getPost('religion'),
                'community' => $this->request->getPost('community'),
                'mothertongue' => $this->request->getPost('mothertongue'),
                'materialstatus' => $this->request->getPost('materialstatus'),
                // 'willing' => $this->request->getPost('willing'),
                // 'languagespeak' => $this->request->getPost('languagespeak'),
                // 'languagewrite' => $this->request->getPost('languagewrite'),
                'image' => $imagename,
                'fatheroccupation' => $this->request->getPost('fatheroccupation'),
                'motheroccupation' => $this->request->getPost('motheroccupation'),
                'sub_caste' => $this->request->getPost('sub_caste'),
                'familytype' => $this->request->getPost('familytype'),
            ];


            if ($Create_profile->update($existingProfile->id, $data)) {
                return redirect()->to('profile/my-profile')->with('success', 'Profile updated successfully!');
            } else {
                return redirect()->back()->withInput()->with('error', 'Failed to update profile. Please try again.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
    private function uploadImage($imageName, $oldfilename = false)
    {
        $IMAGE = $this->request->getFile($imageName);

        if ($IMAGE && $IMAGE->isValid() && !$IMAGE->hasMoved()) {
            $uploadPath = ROOTPATH . 'public/uploads/profiles/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $newName = $IMAGE->getRandomName();

            $IMAGE->move($uploadPath, $newName);

            if ($oldfilename) {
                $oldFilePath = $uploadPath . $oldfilename;
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            return $newName;
        }

        return $oldfilename;
    }
    public function view_profile($id)
    {
        try {
            log_message('debug', 'view_profile called with ID: ' . $id);

            if ($id === null) {
                throw new \Exception("Profile ID is required.");
            }

            $profileModel = new \App\Models\Create_profile();
            $profile = $profileModel->find($id);

            if (!$profile) {
                throw new \Exception("Profile not found for ID: " . $id);
            }

            $session = session();
            log_message('debug', 'Session data: ' . print_r($session->get(), true));

            $this->data['user_id'] = $session->get('user_id');
            $this->data['username'] = $session->get('username');
            $this->data['profile'] = $profile;
            $this->data['title'] = 'View Profile';

            // Fetch the logged-in user's profile
            if ($this->data['user_id']) {
                $userProfile = $profileModel->where('user_id', $this->data['user_id'])->first();
                $this->data['userProfileId'] = $userProfile ? $userProfile->id : null;
                $this->data['hasProfile'] = !empty($userProfile);
            } else {
                $this->data['userProfileId'] = null;
                $this->data['hasProfile'] = false;
            }

            log_message('debug', 'View data: ' . print_r($this->data, true));

            // Load the view with all the data
            return view('frontend/view_profile', $this->data);
        } catch (\Exception $e) {
            log_message('error', 'Error in view_profile: ' . $e->getMessage() . '\n' . $e->getTraceAsString());
            return redirect()->to('/dashboard')->with('error', $e->getMessage());
        }
    }
    public function view_detail($id)
    {
        try {
            if ($id === null) {
                throw new \Exception("Profile ID is required.");
            }

            $profileModel = new \App\Models\Create_profile();
            $profile = $profileModel->find($id);

            if (!$profile) {
                throw new \Exception("Profile not found.");
            }

            $this->setProfileData();

            $session = session();
            $this->data['user_id'] = $session->get('user_id');
            $this->data['username'] = $session->get('username');
            $this->data['profile'] = $profile;
            $this->data['title'] = 'View Profile';

            return view('frontend/view_detail', [
                'user_id' => $this->data['user_id'],
                'username' => $this->data['username'],
                'profile' => $profile,
                'title' => $this->data['title'],
            ]);
        } catch (\Exception $e) {
            return redirect()->to('/dashboard')->with('error', $e->getMessage());
        }
    }
    public function my_profile()
    {
        try {
            // Make sure the user is logged in
            if (!session()->has('user_id')) {
                return redirect()->to('/login')->with('error', 'Please login to view your profile.');
            }

            // Get session user_id
            $user_id = (int) session()->get('user_id');

            // Load the profile model
            $profileModel = new \App\Models\Create_profile();

            // Try to get the profile by user_id
            $profile = $profileModel->where('user_id', $user_id)->first();

            // Debug if needed
            // dd($user_id, $profile);

            if ($profile !== null) {
                // Show the profile view
                return view('frontend/profile/myprofile', ['profile' => $profile]);
            } else {
                // No profile found for this user_id
                return redirect()->to('profile/create-profile')
                    ->with('error', 'Profile not found. Please create your profile.');
            }
        } catch (\Exception $e) {
            return redirect()->to('profile/create-profile')->with('error', $e->getMessage());
        }
    }
    public function dashboard()
    {
        try {
            $session = session();
            $user_id = $session->get('user_id'); // Get logged-in user ID

            if (!$user_id) {
                return redirect()->to('/login');
            }

            $profileModel = new \App\Models\Create_profile();
            $requestModel = new \App\Models\UserRequest();

            // Get the logged-in user's profile
            $userProfile = $profileModel->where('user_id', $user_id)->first();

            if (!$userProfile) {
                return redirect()->to('/profile/create-profile')->with('error', 'No profile found. Please create one first.');
            }

            // Determine opposite gender
            $oppositeGender = ($userProfile->gender == 'Male') ? 'Female' : 'Male';

            // Get all profiles that have mutually accepted interest with current user
            $mutualConnections = [];

            // Get all accepted requests where current user is either sender or receiver
            $acceptedRequests = $requestModel
                ->select('user_id, profile_user_id')
                ->where('status', 'Accepted')
                ->groupStart()
                ->where('user_id', $user_id)      // Requests sent by current user
                ->orWhere('profile_user_id', $user_id) // Requests received by current user
                ->groupEnd()
                ->findAll();

            // Collect all user IDs that have mutual acceptance with current user
            $mutualUserIds = [];
            foreach ($acceptedRequests as $request) {
                // Get the other user's ID from the request
                $otherUserId = ($request->user_id == $user_id) ? $request->profile_user_id : $request->user_id;
                $mutualUserIds[] = $otherUserId;
            }
            $mutualUserIds = array_unique($mutualUserIds);

            // Debug log
            log_message('debug', 'Mutual connections for user ' . $user_id . ': ' . print_r($mutualUserIds, true));

            // Get all profiles the user has shown interest in (regardless of status)
            $sentRequests = $requestModel
                ->where('user_id', $user_id)
                ->findAll();
            $interestedProfileIds = array_column($sentRequests, 'profile_user_id');

            // Combine all profiles to exclude (mutual connections + already interested profiles + self)
            $excludedProfileIds = array_merge($mutualUserIds, $interestedProfileIds, [$user_id]);
            $excludedProfileIds = array_unique($excludedProfileIds);

            // Debug log
            log_message('debug', 'Excluding profiles: ' . print_r($excludedProfileIds, true));

            // Get total count of available profiles for debugging
            $totalProfiles = $profileModel
                ->where('visibility', 'Accepted')
                ->where('gender', $oppositeGender)
                ->countAllResults();

            log_message('debug', 'Total available profiles before filtering: ' . $totalProfiles);

            // Build the query for fetching profiles with religious preference matching
            $profileQuery = $profileModel
                ->where('visibility', 'Accepted')
                ->where('gender', $oppositeGender)
                ->whereNotIn('user_id', $excludedProfileIds);

            // Add religious preference filters if they exist in the user's profile
            $religiousFilters = [];
            
            if (!empty($userProfile->namaz_frequency)) {
                $religiousFilters[] = ['namaz_frequency' => $userProfile->namaz_frequency];
            }
            if (!empty($userProfile->church_attendance)) {
                $religiousFilters[] = ['church_attendance' => $userProfile->church_attendance];
            }
            if (!empty($userProfile->sub_caste)) {
                $religiousFilters[] = ['sub_caste' => $userProfile->sub_caste];
            }
            if (!empty($userProfile->cast)) {
                $religiousFilters[] = ['cast' => $userProfile->cast];
            }
            if (!empty($userProfile->community)) {
                $religiousFilters[] = ['community' => $userProfile->community];
            }

            // Apply the religious filters if any exist
            if (!empty($religiousFilters)) {
                $profileQuery->groupStart();
                foreach ($religiousFilters as $filter) {
                    $profileQuery->orWhere($filter);
                }
                $profileQuery->groupEnd();
                
                // Debug log
                log_message('debug', 'Applied religious filters: ' . print_r($religiousFilters, true));
            }

            // Execute the query to get profiles
            $profiles = $profileQuery->findAll();

                

            // Debug log
            log_message('debug', 'Showing ' . count($profiles) . ' profiles after filtering');

            // Get user requests sent by the logged-in user
            $userRequestsTo = $requestModel
                ->where('user_id', $user_id)
                ->findAll();

            // Get user requests received by the logged-in user with 'Accepted' status
            $userRequestsFrom = $requestModel
                ->where('profile_user_id', $user_id)
                ->where('status', 'Accepted')
                ->findAll();

            // Fetch requested profiles
            $requestedToProfiles = [];
            foreach ($userRequestsTo as $request) {
                $profile = $profileModel->where('user_id', $request->profile_user_id)->first();
                if ($profile) {
                    $requestedToProfiles[] = [
                        'profile' => $profile,
                        'request' => $request
                    ];
                }
            }

            // Fetch profiles of users who sent requests to the logged-in user
            $requestedFromProfiles = [];
            foreach ($userRequestsFrom as $request) {
                $profile = $profileModel->where('user_id', $request->user_id)->first();
                if ($profile) {
                    $requestedFromProfiles[] = [
                        'profile' => $profile,
                        'request' => $request
                    ];
                }
            }

            // Set profile data
            $this->setProfileData();

            // Pass the user's profile image to the view
            $this->data['profile'] = $profiles;
            $this->data['requestedToProfiles'] = $requestedToProfiles;
            $this->data['requestedFromProfiles'] = $requestedFromProfiles;
            $this->data['title'] = 'Dashboard';
            $this->data['userProfileImage'] = $userProfile->image;  // Pass profile image

            // Return the view for the dashboard with all required data
            return view('frontend/dashboard', $this->data);
        } catch (\Exception $e) {
            return redirect()->to('/dashboard')->with('error', $e->getMessage());
        }
    }
    public function logout()
    {
        $update = ['is_logged' => 0, 'token' => ''];
        if (session()->get('user_id')) {
            $this->usermodel->where('id', session()->get('user_id'))->set($update)->update();
        }
        session()->destroy();
        session()->setFlashdata('success', 'Logout successful ✌️');
        return redirect()->to('/');
    }
    public function bride_groom()
    {
        return view('frontend/bride_groom', $this->data);
    }
    public function search_profile()
    {
        try {
            $user_id = session()->get('user_id');
            $profileModel = new \App\Models\Create_profile();
            $requestModel = new \App\Models\UserRequest();

            // Get current user's profile
            $currentUser = $profileModel->where('user_id', $user_id)->first();
            if (!$currentUser) {
                return redirect()->to('/dashboard')->with('error', 'User profile not found.');
            }

            // Determine opposite gender
            $oppositeGender = ($currentUser->gender === 'Male') ? 'Female' : 'Male';

            // ---- Get Mutually Accepted Requests ----
            $acceptedRequests = $requestModel
                ->select('user_id, profile_user_id')
                ->where('status', 'Accepted')
                ->groupStart()
                ->where('user_id', $user_id)
                ->orWhere('profile_user_id', $user_id)
                ->groupEnd()
                ->findAll();

            $mutualUserIds = [];
            foreach ($acceptedRequests as $request) {
                $otherUserId = ($request->user_id == $user_id) ? $request->profile_user_id : $request->user_id;
                $mutualUserIds[] = $otherUserId;
            }

            // ---- Get Sent Requests (Pending / Accepted) ----
            $sentRequests = $requestModel
                ->select('profile_user_id')
                ->where('user_id', $user_id)
                ->whereIn('status', ['Pending', 'Accepted'])
                ->findAll();

            // ---- Get Received Requests (Pending / Accepted) ----
            $receivedRequests = $requestModel
                ->select('user_id')
                ->where('profile_user_id', $user_id)
                ->whereIn('status', ['Pending', 'Accepted'])
                ->findAll();

            // Merge all excluded IDs
            $excludeUserIds = array_merge(
                array_column($sentRequests, 'profile_user_id'),
                array_column($receivedRequests, 'user_id'),
                $mutualUserIds,
                [$user_id] // own profile
            );
            $excludeUserIds = array_unique($excludeUserIds);

            // ---- Build the Search Query ----
            $builder = $profileModel->builder();
            $builder->where('visibility', 'Accepted')
                ->where('gender', $oppositeGender)
                ->groupStart()
                    ->orWhere('cast', $currentUser->cast)
                    ->orWhere('sub_caste', $currentUser->sub_caste)
                    ->orWhere('namaz_frequency', $currentUser->namaz_frequency)
                    ->orWhere('church_attendance', $currentUser->church_attendance)
                    ->orWhere('community', $currentUser->community)
                    ->orWhere('religion', $currentUser->religion)
                ->groupEnd();

            // Exclude all unwanted profiles
            if (!empty($excludeUserIds)) {
                $builder->whereNotIn('user_id', $excludeUserIds);
            }

            // ---- Apply Filters ----
            $filters = [
                'age',
                'religion',
                'rasi',
                'cast',
                'weight',
                'cm',
                'bloodgroup',
            ];

            foreach ($filters as $filter) {
                $value = $this->request->getGet($filter);
                if ($value) {
                    if ($filter === 'age') {
                        $ageRange = explode('-', $value);
                        if (count($ageRange) == 2) {
                            $builder->where('age >=', $ageRange[0]);
                            $builder->where('age <=', $ageRange[1]);
                        }
                    } else {
                        $builder->where($filter, $value);
                    }
                }
            }

            // ---- Search by Name or Rasi ----
            $searchQuery = $this->request->getGet('search');
            if ($searchQuery) {
                $builder->groupStart()
                    ->like('name', $searchQuery)
                    ->orLike('rasi', $searchQuery)
                    ->groupEnd();
            }

            // Execute query
            $profiles = $builder->get()->getResult();

            // Pass to view
            $this->setProfileData();
            $this->data['profile'] = $profiles;
            $this->data['title'] = 'Search Profiles';

            return view('frontend/search_profile', $this->data);
        } catch (\Exception $e) {
            return redirect()->to('/dashboard')->with('error', $e->getMessage());
        }
    }
    public function privacy()
    {
        try {
            $this->data['title'] = "Doctors";
            return view('frontend/privacy-policy');
        } catch (\Exception $e) {
            throw $e;
        }
    }
    public function user_register()
    {
        try {
            $rules = [
                'fname' => 'required|alpha_space',
                'telephone' => 'required|numeric|exact_length[10]|is_unique[auth_users.telephone]',
                'email' => 'required|valid_email|is_unique[auth_users.email]',
                'password' => 'required|min_length[6]|max_length[50]',
                'confirmpassword' => 'required|matches[password]',
                'agree' => 'required',
            ];

            $errors = [
                'fname' => ['required' => "Full Name is required."],
                'telephone' => [
                    'numeric' => "Please enter a valid phone number.",
                    'exact_length' => "Phone number must be 10 digits.",
                    'is_unique' => "Phone number is already registered."
                ],
                'email' => [
                    'valid_email' => "Please enter a valid email address.",
                    'is_unique' => "Email is already registered."
                ],
                'password' => [
                    'required' => "Password is required.",
                    'min_length' => "Password must have at least 6 characters."
                ],
                'confirmpassword' => ['matches' => "Passwords do not match."],
                'agree' => ['required' => "You must agree to the terms of service."]
            ];

            if (!$this->validate($rules, $errors)) {
                return redirect()->back()->withInput()->with('validation', $this->validator);
            }

            $postData = $this->request->getPost();

            $data = [
                'username' => $postData['fname'],
                'fname' => $postData['fname'],
                'telephone' => $postData['telephone'],
                'email' => $postData['email'],
                'password' => password_hash($postData['password'], PASSWORD_DEFAULT),
                'in_active' => 1
            ];

            $query = $this->usermodel->insert($data);

            if ($query) {
                $message = view('layout/templates/email_register', [
                    'id' => $query,
                    'name' => $postData['fname'],
                    'email' => $postData['email'],
                    'password' => $postData['password'],
                ]);

                $toEmail = 'manojkrishnasamy2002@gmail.com';
                $subject = 'Registration Successful';

                $emailSent = $this->send_mail($toEmail, $subject, $message);

                if ($emailSent) {
                    session()->setFlashdata('success', 'Registration completed. Notification sent to Admin.');
                } else {
                    session()->setFlashdata('warn', 'Registered successfully, but email notification failed.');
                }

                return redirect()->to(base_url('/thanks-register'));
            }


            throw new Exception("Unable to store user data");
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
    public function termsandcondition()
    {
        return view('frontend/termsandcondition', $this->data);
    }
    public function privacypolicy()
    {
        return view('frontend/privacypolicy', $this->data);
    }
    public function user_login()
    {
        $rules = [
            'email_or_phone' => 'required',
            'password' => 'required|min_length[5]|max_length[225]'
        ];

        $errors = [
            'email_or_phone' => [
                'required' => "Email or Telephone is required.",
            ],
            'password' => [
                'required' => "Password is required.",
                'min_length' => "Password must be at least 5 characters."
            ]
        ];

        if (!$this->validate($rules, $errors)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $input = $this->request->getPost('email_or_phone');
        $password = $this->request->getPost('password');

        // Search user by email or telephone
        $user = $this->usermodel
            ->groupStart()
            ->where('email', $input)
            ->orWhere('telephone', $input)
            ->groupEnd()
            ->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('custom_errors', ['email_or_phone' => 'Invalid email or telephone number.']);
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('custom_errors', ['password' => 'Incorrect password.']);
        }

        $this->set_userdata($user);

        $profileModel = new \App\Models\Create_profile();
        $profile = $profileModel->where('user_id', $user['id'])->first();

        if ($profile) {
            return redirect()->to(base_url('dashboard'));
        } else {
            return redirect()->to(base_url('profile/create-profile'));
        }
    }
    public function reset()
    {
        try {
            $email = $this->request->getPost('email');
            $new_password = $this->request->getPost('new_password');
            $confirmpassword = $this->request->getPost('confirmpassword');

            // Check if fields are empty
            if (!$email || !$new_password || !$confirmpassword) {
                return redirect()->back()->withInput()->with('warn', 'All fields are required.');
            }

            // Get user by email
            $user = $this->usermodel->where('email', $email)->first();
            if (!$user) {
                return redirect()->back()->withInput()->with('email_error', 'Invalid email address.');
            }

            // Check password confirmation
            if ($new_password !== $confirmpassword) {
                return redirect()->back()->withInput()->with('password_error', 'Passwords do not match.');
            }

            // Hash the new password before storing
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the password in the database
            $this->usermodel->update($user['id'], ['password' => $hashed_password]);

            // Send email notification (without using a view file)
            $subject = 'Password Reset Successful';
            $message = "
            <p>Dear {$user['fname']},</p>
            <p>Your password has been successfully reset.</p>
            <p>If you did not request this change, please contact support immediately.</p>
            <p>Thank you,<br>Matrimonial Team</p>
        ";

            $this->send_mail($user['email'], $subject, $message);

            // Success message
            session()->setFlashdata('success', 'Your password has been reset successfully. Please check your email for confirmation.');
            return redirect()->to(base_url('/update-password')); // Redirect to login page
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
    private function set_userdata($data)
    {
        $usertoken = md5(uniqid("auth", true));
        $update = ['is_logged' => 1, 'token' => $usertoken];
        $this->usermodel->where('id', $data['id'])->set($update)->update();

        $userdata = [
            'username' => $data['fname'],
            'fname' => $data['fname'],
            'email' => $data['email'],
            'user_id' => $data['id'],
            'login' => true,
            'token' => $usertoken,
        ];
        $this->session->set($userdata);
    }
    public function send_interest()
    {
        $requestingProfileId = $this->request->getPost('requesting_profile_id');
        $targetProfileId = $this->request->getPost('target_profile_id');

        // Validate input
        if (!$requestingProfileId || !$targetProfileId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Profile IDs are required.'
            ]);
        }

        // Fetch profile details
        $profileModel = new \App\Models\Create_profile();

        $requestingProfile = $profileModel->find($requestingProfileId);
        $targetProfile = $profileModel->find($targetProfileId);

        if (!$requestingProfile || !$targetProfile) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid profile details.'
            ]);
        }

        // Prepare email content
        $message = "
            <h3>New Interest Sent</h3>
            <p><strong>From:</strong> {$requestingProfile['name']} (Profile ID: {$requestingProfile['id']})</p>
            <p><strong>To:</strong> {$targetProfile['name']} (Profile ID: {$targetProfile['id']})</p>
            <p><strong>Contact Details:</strong></p>
            <ul>
                <li>Email: {$requestingProfile['email']}</li>
                <li>Phone: {$requestingProfile['phone']}</li>
            </ul>
        ";

        // Send email to admin
        $adminEmail = 'admin@example.com'; // Replace with the actual admin email
        $subject = 'New Interest Sent on Matrimonial Platform';

        if ($this->send_mail($adminEmail, $subject, $message)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Interest sent successfully!'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to send email. Please try again.'
            ]);
        }
    }
    public function user_profile()
    {
        $userrole = $this->session->user_role;

        if ($userrole == 1) {
            return redirect()->to('admin/dashboard');
        }

        // No else condition defined
    }
    private function send_mail($To, $Subject, $Message)
    {
        try {
            $email = \Config\Services::email();
            $config = [
                'protocol' => 'smtp',
                'SMTPHost' => 'smtp.gmail.com',
                'SMTPPort' => 587,
                'SMTPUser' => 'manojkrishnasamy2002@gmail.com',
                'SMTPPass' => 'hedl ljuk ytrp trzn',
                'SMTPCrypto' => 'tls', // Ensure it matches .env
                'mailType' => 'html',
                'charset' => 'utf-8',
                'wordWrap' => true,
                'newline' => "\r\n",
            ];

            $email->initialize($config);

            $email->setTo('rxaji59@gmail.com');
            $email->setFrom('manojkrishnasamy2002@gmail.com', 'Matrimonial');
            $email->setCC('manojkrishnasamy2002@gmail.com');
            $email->setBCC('manoj.k@insakal.in');

            $email->setSubject($Subject);
            $email->setMessage($Message);

            if ($email->send(false)) {
                return true;
            } else {
                log_message('error', 'Email error: ' . print_r($email->printDebugger(['headers']), true));
                return false;
            }
        } catch (\Throwable $th) {
            log_message('error', $th->getMessage());
            return false;
        }
    }
    public function edit_signup()
    {
        $userId = session()->get('user_id');

        if ($userId) {
            // Fetch the logged-in user's profile
            $user = $this->usermodel->find($userId);
            $profileModel = new \App\Models\Create_profile();
            $userProfile = $profileModel->where('user_id', $userId)->first();

            // Pass profile image to the view
            $data['user'] = $user;
            $data['profileImage'] = $userProfile->image; // Pass profile image

            return view('frontend/auth/edit-signup', $data);
        } else {
            return redirect()->to(base_url('/login'));
        }
    }
    public function updateProfile()
    {
        $userId = session()->get('user_id');

        if (!$userId) {
            return redirect()->to(base_url('/login'));
        }

        // Get the current user data
        $currentUser = $this->usermodel->find($userId);

        // Validation rules
        $rules = [
            'fname' => 'required|alpha_space',
            'telephone' => "required|numeric|exact_length[10]",
            'email' => "required|valid_email",
        ];

        // Add `is_unique` rule only if the user changes their email or phone
        $postData = $this->request->getPost();

        if ($postData['email'] !== $currentUser['email']) {
            $rules['email'] .= "|is_unique[auth_users.email]";
        }

        if ($postData['telephone'] !== $currentUser['telephone']) {
            $rules['telephone'] .= "|is_unique[auth_users.telephone]";
        }

        // Validate input
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // Prepare data for update
        $data = [
            'fname' => $postData['fname'],
            'telephone' => $postData['telephone'],
            'email' => $postData['email'],
        ];

        // Update user details in the database
        $this->usermodel->update($userId, $data);

        return redirect()->to(base_url('/settings'))->with('success', 'Profile updated successfully.');
    }
    public function test_mail()
    {
        $this->send_mail('gurusurya4518@gmail.com', 'test', "test");
    }
    public function sendRequest()
    {
        // Get JSON data from the request
        $requestData = $this->request->getJSON(true);
        $session = session();
        $userId = $session->get('user_id');

        // Validate required data
        if (!$userId || empty($requestData['profile_id']) || empty($requestData['user_name']) || empty($requestData['profile_name'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid data received.',
            ], 400);
        }

        // Fetch the profile being viewed (ensure it's not the logged-in user's profile)
        $profileModel = new \App\Models\Create_profile();
        $profile = $profileModel->find($requestData['profile_id']);

        if (!$profile) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Profile not found.',
            ], 404);
        }

        $profileUserId = $profile->user_id;

        $userRequestModel = new \App\Models\UserRequest();
        $existingRequest = $userRequestModel->where('user_id', $userId)
            ->where('profile_id', $requestData['profile_id'])
            ->first();

        if ($existingRequest) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'You have already sent a request to this profile.',
            ]);
        }

        $data = [
            'user_id' => $userId,
            'user_name' => $requestData['user_name'],
            'profile_id' => $requestData['profile_id'],
            'profile_name' => $requestData['profile_name'],
            'profile_user_id' => $profileUserId, // Correct profile_user_id from the viewed profile
            'status' => 'pending' // Set status as pending by default
        ];
        $userRequestModel->insert($data);
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Request sent successfully.',
        ], 200);
    }
}
