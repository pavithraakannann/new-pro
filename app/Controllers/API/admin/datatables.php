<?php

namespace App\Controllers\API\admin;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;

use CodeIgniter\Database\RawSql;
use DateTime;

class datatables extends General
{
    use ResponseTrait;
    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        return $this->dashboard();
    }
    public function dashboard()
    {
        $this->data['title'] = "Dashboard";
        return view('admin/dashboard', $this->data);
    }



    /**
     * Datatables
     */
    public function news_datatable()
    {
        try {
            // sleep(10);
            $ordercol = ['id', 'id', 'cat_name', 'created_by', 'title'];
            $News = new \App\Models\News();
            $sql = $News->select();

            $recordsTotal = $sql->countAllResults(false);

            $PostData = [
                'datetype' => $this->request->getVar('datetype'),
                'from_date' =>  $this->request->getVar('from_date'),
                'to_date' => $this->request->getVar('to_date'),
            ];
            $rules  = [
                'datetype' => 'in_list[BOOKING,ENTRY]',
                'from_date' => 'required|valid_date[Y-m-d]',
                'to_date' => 'required|valid_date[Y-m-d]',
            ];

            if ($this->validateData($PostData, $rules)) {
                $datetype = $this->request->getVar('datetype');
                $from_date = $this->request->getVar('from_date');
                $to_date = $this->request->getVar('to_date');
                $category = (int) $this->request->getVar('category');
                $posted_by = (int) $this->request->getVar('posted_by');

                switch ($datetype) {
                    case 'ENTRY':
                        $sql = $sql->where('DATE(created_date) >=', $from_date)->where('DATE(created_date) <=', $to_date);
                        break;
                        // case 'BOOKING':
                        //     $sql = $sql->where('booking_date >=', $from_date)->where('booking_date <=', $to_date);
                        //     break;

                    default:

                        break;
                }
                if ($category != 0) {
                    $sql->where('cat_id', $category);
                }

                if ($posted_by != 0) {
                    $sql->where('created_by', $posted_by);
                }
            }
            //dd($recordsTotal = $sql->countAllResults(false));

            if ($this->request->getVar('search[value]')) {
                $filterval = $this->request->getPost('search[value]');
                $sql =  $sql->groupStart()
                    ->like('id', $filterval)
                    ->orLike('title', $filterval)
                    ->orLike('cat_name', $filterval)
                    ->groupEnd();
            }

            if ($this->request->getVar('order')) {
                $colorder = $this->request->getPost('order[0][column]');
                $coldir = $this->request->getPost('order[0][dir]');
                $columnname = $ordercol[$colorder] ??   'id';

                $sql = $sql->orderBy($columnname, $coldir);
                //$sql = $sql->orderBy('id', "DESC");
            } else {
                //default
                $sql = $sql->orderBy('id', "DESC");
            }
            $recordsFiltered = $sql->countAllResults(false);
            if ($this->request->getPost('length') != -1) {
                $sql = $sql->limit($this->request->getPost('length'), $this->request->getPost('start'));
            }




            $query = $sql->get();
            $data = [];

            $Categories = $this->generate_category();
            $PostedBy = $this->generate_users();
            foreach ($query->getResult() as $row) {
                $subarray = [];
                $subarray[] =  $row->id;
                $subarray[] = $row->thumbnail ? base_url("/uploads/news-thumbnails/$row->thumbnail") : base_url("/uploads/news/$row->img");
                $subarray[] = $Categories[$row->cat_id] ?? $row->cat_name;
                $subarray[] = $PostedBy[$row->created_by] ?? "Unknown";
                $subarray[] = $row->title;


                $data[] = $subarray;
            }
            $output = [
                "draw"                 => $this->request->getPost('draw'),
                "recordsTotal"         => $recordsTotal,
                "recordsFiltered"    => $recordsFiltered,
                "data"                 => $data,
            ];
            return $this->respond($output);
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }


    private function generate_directory_category()
    {
        $modals = new \App\Models\Directory_category();

        $arrayOfObjects = $modals->select('id,name')->where('status', '1')->get()->getResult();
        $associativeArray = [];
        foreach ($arrayOfObjects as $object) {
            $associativeArray[$object->id] = $object->name;
        }
        return $associativeArray;
    }

    public function directory_datatable()
    {
        try {
            $ordercol = ['id', 'company_name', 'listing_type', 'id'];
            $Model = new \App\Models\Directory();

            $sql = $Model->select();
            $recordsTotal = $sql->countAllResults(false);

            $category = (int) $this->request->getVar('category');
            $sub_category = (int) $this->request->getVar('sub_category');
            $listing_id = (int) $this->request->getVar('listing_id');
            $status = (int) $this->request->getVar('status');
            $load = $this->request->getVar('load');

            if ($load == 'FOLLOW_UP_TODAY') {
                $DirectoryMemo = new \App\Models\DirectoryMemo();
                $dir_id_list = $DirectoryMemo->select('dir_id')->where('DATE(remainder_date)', (new DateTime())->format('Y-m-d'))->get()->getResult();
                if ($dir_id_list > 0) {
                    $setids = array_unique(array_map(fn($set) => $set->dir_id, $dir_id_list));
                    $sql->whereIn('id', $setids);
                }
            } elseif ($load == 'FOLLOW_UP_TOMMORROW') {
                $DirectoryMemo = new \App\Models\DirectoryMemo();
                $dir_id_list = $DirectoryMemo->select('dir_id')->where('DATE(remainder_date)', (new DateTime('tomorrow'))->format('Y-m-d'))->get()->getResult();
                if ($dir_id_list > 0) {
                    $setids = array_unique(array_map(fn($set) => $set->dir_id, $dir_id_list));
                    $sql->whereIn('id', $setids);
                }
            } elseif ($load == 'INVOICE') {
                $DirectoryInvoices = new \App\Models\DirectoryInvoices();
                $dir_id_list = $DirectoryInvoices->select('dir_id')->get()->getResult();
                if ($dir_id_list > 0) {
                    $setids = array_unique(array_map(fn($set) => $set->dir_id, $dir_id_list));
                    $sql->whereIn('id', $setids);
                }
            }

            if ($category != 0) {
                $sql->Where('cat_id', $category);
            }
            if ($sub_category != 0) {
                $sql->where('sub_cat_id', $sub_category);
            }
            if ($listing_id != 0) {
                $sql->where('listing_type_id', $listing_id);
            }
            if ($status != 0) {
                $sql->where('status', $status);
            }

            if ($this->request->getVar('search')) {
                $filterval = $this->request->getPost('search');
                $sql = $sql->groupStart()
                    ->like('id', $filterval)
                    ->orLike('company_name', $filterval)
                    ->orLike('address', $filterval)
                    ->orLike('listing_type', $filterval)
                    ->orLike('cat_name', $filterval)
                    // ->orLike('sub_cat_name', $filterval)
                    ->orLike('phone_no', $filterval)
                    ->orLike('email_id', $filterval)
                    ->orLike('contact_person', $filterval)
                    ->orLike('company_id', $filterval)
                    ->groupEnd();
            }
            $sql = $sql->orderBy('status', "ASC");

            // if ($this->request->getVar('order')) {
            //     $colorder = $this->request->getPost('order[0][column]');
            //     $coldir = $this->request->getPost('order[0][dir]');
            //     $columnname = $ordercol[$colorder] ?? 'id';
            //     $sql = $sql->orderBy($columnname, $coldir);
            // } else {
            //     $sql = $sql->orderBy('id', "DESC");
            // }

            $recordsFiltered = $sql->countAllResults(false);

            if ($this->request->getPost('length') != -1) {
                $sql = $sql->limit($this->request->getPost('length'), $this->request->getPost('start'));
            }
            // dd($sql->builder()->getCompiledSelect());
            $query = $sql->get();

            $data = [];
            $categorySet = $this->generate_directory_category();
            foreach ($query->getResult() as &$row) {
                $subarray = [];
                $subarray[] = [
                    'view' => base_url("admin/all-master/directory/view/$row->id"),
                    'edit' => base_url("admin/all-master/directory/edit/$row->id"),
                    'delete' => base_url("admin/all-master/directory/delete/$row->id"),
                ];
                $subarray[] = empty($row->company_id) ? $row->id : $row->company_id;
                $subarray[] = $row->phone_no;
                $subarray[] = $row->company_name;
                $subarray[] = $categorySet[$row->cat_id] ?? '';

                if ($row->status == 1) {
                    $subarray[] = '
                        <div class="flex items-center text-xs text-xs text-[#4AA785] py-3" style="color: #4AA785;">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 8C11 9.65685 9.65685 11 8 11C6.34315 11 5 9.65685 5 8C5 6.34315 6.34315 5 8 5C9.65685 5 11 6.34315 11 8Z" fill="currentcolor"></path>
                            </svg>
                            <p>Active</p>
                        </div>';
                } else {
                    $subarray[] = '
                        <div class="flex items-center text-xs text-xs text-[#e52c32] py-3" style="color: #e7484e;">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 8C11 9.65685 9.65685 11 8 11C6.34315 11 5 9.65685 5 8C5 6.34315 6.34315 5 8 5C9.65685 5 11 6.34315 11 8Z" fill="currentcolor"></path>
                            </svg>
                            <p>Inactive</p>
                        </div>';
                }

                $subarray[] = $row->contact_person;
                $subarray[] = '';

                $subarray['id'] = $row->id;
                $subarray['is_new'] = $row->phoneno_status ?? false;

                $data[] = $subarray;
            }

            $output = [
                "draw" => $this->request->getPost('draw'),
                "recordsTotal" => $recordsTotal,
                "recordsFiltered" => $recordsFiltered,
                "data" => $data,
            ];
            return $this->respond($output);
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }
    public function directory_datatable_search()
    {
        try {
            $ordercol = ['id', 'company_name', 'listing_type', 'id'];
            $Model = new \App\Models\Directory();

            $sql = $Model->select();
            $recordsTotal = $sql->countAllResults(false);





            if ($this->request->getVar('search')) {
                $filterval = $this->request->getPost('search');
                $sql = $sql->groupStart()
                    ->like('id', $filterval)
                    ->orLike('company_name', $filterval)
                    ->orLike('address', $filterval)
                    ->orLike('listing_type', $filterval)
                    ->orLike('cat_name', $filterval)
                    // ->orLike('sub_cat_name', $filterval)
                    ->orLike('phone_no', $filterval)
                    ->orLike('email_id', $filterval)
                    ->orLike('contact_person', $filterval)
                    ->orLike('company_id', $filterval)
                    ->groupEnd();
            } else {
                $sql->where('id', 0);
            }
            $sql = $sql->orderBy('status', "ASC");


            $recordsFiltered = $sql->countAllResults(false);

            if ($this->request->getPost('length') != -1) {
                $sql = $sql->limit($this->request->getPost('length'), $this->request->getPost('start'));
            }

            $query = $sql->get();

            $data = [];
            $categorySet = $this->generate_directory_category();
            foreach ($query->getResult() as &$row) {
                $subarray = [];
                $subarray[] = [
                    'view' => base_url("admin/all-master/directory/view/$row->id"),
                    'edit' => base_url("admin/all-master/directory/edit/$row->id"),
                    'delete' => base_url("admin/all-master/directory/delete/$row->id"),
                ];
                $subarray[] = $row->phone_no;
                $subarray[] = $row->company_name;
                $subarray[] = $categorySet[$row->cat_id] ?? '';

                if ($row->status == 1) {
                    $subarray[] = '
                        <div class="flex items-center text-xs text-xs text-[#4AA785] py-3" style="color: #4AA785;">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 8C11 9.65685 9.65685 11 8 11C6.34315 11 5 9.65685 5 8C5 6.34315 6.34315 5 8 5C9.65685 5 11 6.34315 11 8Z" fill="currentcolor"></path>
                            </svg>
                            <p>Active</p>
                        </div>';
                } else {
                    $subarray[] = '
                        <div class="flex items-center text-xs text-xs text-[#e52c32] py-3" style="color: #e7484e;">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11 8C11 9.65685 9.65685 11 8 11C6.34315 11 5 9.65685 5 8C5 6.34315 6.34315 5 8 5C9.65685 5 11 6.34315 11 8Z" fill="currentcolor"></path>
                            </svg>
                            <p>Inactive</p>
                        </div>';
                }

                $subarray[] = $row->contact_person;
                $subarray[] = '';

                $subarray['id'] = $row->id;
                $subarray['is_new'] = $row->phoneno_status ?? false;

                $data[] = $subarray;
            }

            $output = [
                "draw" => $this->request->getPost('draw'),
                "recordsTotal" => $recordsTotal,
                "recordsFiltered" => $recordsFiltered,
                "data" => $data,
            ];
            return $this->respond($output);
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }

    public function recent_directory_datatable()
    {
        try {

            $ordercol = ['id', 'company_name', 'listing_type', 'id'];
            $Model = new \App\Models\Directory();
            $sql = $Model->select()->where(new RawSql('phoneno_status IS NULL'));

            $recordsTotal = $sql->countAllResults(false);

            $category = (int) $this->request->getVar('category');
            $sub_category = (int) $this->request->getVar('sub_category');
            $listing_id = (int) $this->request->getVar('listing_id');


            if ($category != 0) {
                $sql->where('cat_id', $category);
            }
            if ($sub_category != 0) {
                $sql->where('sub_cat_id', $sub_category);
            }
            if ($listing_id != 0) {
                $sql->where('listing_type_id', $listing_id);
            }


            if ($this->request->getVar('search[value]')) {
                $filterval = $this->request->getPost('search[value]');
                $sql =  $sql->groupStart()
                    ->like('id', $filterval)
                    ->orLike('company_name', $filterval)
                    ->orLike('listing_type', $filterval)
                    ->orLike('cat_name', $filterval)
                    ->orLike('sub_cat_name', $filterval)
                    ->orLike('phone_no', $filterval)
                    ->orLike('email_id', $filterval)
                    ->orLike('contact_person', $filterval)
                    ->groupEnd();
            }

            if ($this->request->getVar('order')) {
                $colorder = $this->request->getPost('order[0][column]');
                $coldir = $this->request->getPost('order[0][dir]');
                $columnname = $ordercol[$colorder] ??   'id';

                $sql = $sql->orderBy($columnname, $coldir);
            } else {
                //default
                $sql = $sql->orderBy('id', "DESC");
            }
            $recordsFiltered = $sql->countAllResults(false);
            if ($this->request->getPost('length') != -1) {
                $sql = $sql->limit($this->request->getPost('length'), $this->request->getPost('start'));
            }


            $query = $sql->get();
            $data = [];


            foreach ($query->getResult() as &$row) {
                $subarray = [];
                $subarray[] =  $row->company_id;
                $subarray[] = $row->company_name;
                $subarray[] = $row->cat_name;
                $subarray[] = $row->sub_cat_name;
                $subarray[] = $row->contact_person;
                $subarray[] = [
                    'view' => base_url("admin/all-master/directory/view/$row->id"),
                    'edit' => base_url("admin/all-master/directory/edit/$row->id"),
                    'delete' => base_url("admin/all-master/directory/delete/$row->id"),
                ];

                $subarray['id'] = $row->id;
                $subarray['is_new'] = $row->phoneno_status ?? false;


                $data[] = $subarray;
            }
            $output = [
                "draw"                 => $this->request->getPost('draw'),
                "recordsTotal"         => $recordsTotal,
                "recordsFiltered"    => $recordsFiltered,
                "data"                 => $data,
            ];
            return $this->respond($output);
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }

    public function directory_category_datatable()
    {
        try {
            // sleep(10);
            $ordercol = ['id', 'name', 'description', 'id'];
            $Model = new \App\Models\Directory_category();
            $sql = $Model->select();

            $recordsTotal = $sql->countAllResults(false);




            if ($this->request->getVar('search[value]')) {
                $filterval = $this->request->getPost('search[value]');
                $sql =  $sql->groupStart()
                    ->like('id', $filterval)
                    ->orLike('name', $filterval)
                    ->orLike('description', $filterval)
                    ->orLike('meta_keywords', $filterval)
                    ->groupEnd();
            }

            // if ($this->request->getVar('order')) {
            //     $colorder = $this->request->getPost('order[0][column]');
            //     $coldir = $this->request->getPost('order[0][dir]');
            //     $columnname = $ordercol[$colorder] ??   'id';

            //     $sql = $sql->orderBy($columnname, $coldir);
            // } else {
            //     //default
            //     $sql = $sql->orderBy('name', "ASC");
            // }
            $sql = $sql->orderBy('name', "ASC");
            $recordsFiltered = $sql->countAllResults(false);
            if ($this->request->getPost('length') != -1) {
                $sql = $sql->limit($this->request->getPost('length'), $this->request->getPost('start'));
            }


            $query = $sql->get();
            $data = [];


            foreach ($query->getResult() as &$row) {
                $subarray = [];
                $subarray[] =  $row->id;
                $subarray[] = $row->name;
                $subarray[] = $row->description;
                $subarray[] = NoobDate($row->created_date);
                $subarray[] = [
                    'view' => base_url("admin/all-master/directory-category/view/$row->id"),
                    'edit' => base_url("admin/all-master/directory-category/edit/$row->id"),
                    'delete' => base_url("admin/all-master/directory-category/delete/$row->id"),
                ];
                $subarray['id'] = $row->id;
                $subarray['name'] = $row->name;
                $subarray['description'] = $row->description;
                $subarray['keywords'] = $row->meta_keywords;
                $subarray['status'] = $row->status ?? 1;

                $data[] = $subarray;
            }
            $output = [
                "draw"                 => $this->request->getPost('draw'),
                "recordsTotal"         => $recordsTotal,
                "recordsFiltered"    => $recordsFiltered,
                "data"                 => $data,
            ];
            return $this->respond($output);
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }
    public function directory_sub_category_datatable()
    {
        try {

            $ordercol = ['id', 'name', 'description', 'id'];
            $Model = new \App\Models\Directory_sub_category();
            $sql = $Model->select();

            $recordsTotal = $sql->countAllResults(false);




            if ($this->request->getVar('search[value]')) {
                $filterval = $this->request->getPost('search[value]');
                $sql =  $sql->groupStart()
                    ->like('id', $filterval)
                    ->orLike('name', $filterval)
                    ->orLike('description', $filterval)
                    ->groupEnd();
            }

            if ($this->request->getVar('order')) {
                $colorder = $this->request->getPost('order[0][column]');
                $coldir = $this->request->getPost('order[0][dir]');
                $columnname = $ordercol[$colorder] ??   'id';

                $sql = $sql->orderBy($columnname, $coldir);
            } else {
                //default
                $sql = $sql->orderBy('id', "DESC");
            }
            $recordsFiltered = $sql->countAllResults(false);
            if ($this->request->getPost('length') != -1) {
                $sql = $sql->limit($this->request->getPost('length'), $this->request->getPost('start'));
            }


            $query = $sql->get();
            $data = [];


            foreach ($query->getResult() as &$row) {
                $subarray = [];
                $subarray[] =  $row->id;
                $subarray[] = $row->name;
                $subarray[] = $row->description;
                $subarray[] = NoobDate($row->created_date);
                $subarray[] = [
                    'view' => base_url("admin/all-master/directory-category/view/$row->id"),
                    'edit' => base_url("admin/all-master/directory-category/edit/$row->id"),
                    'delete' => base_url("admin/all-master/directory-category/delete/$row->id"),
                ];
                $subarray['id'] = $row->id;
                $subarray['name'] = $row->name;
                $subarray['description'] = $row->description;
                $subarray['cat_id'] = $row->cat_id;
                $subarray['status'] = $row->status ?? 1;

                $data[] = $subarray;
            }
            $output = [
                "draw"                 => $this->request->getPost('draw'),
                "recordsTotal"         => $recordsTotal,
                "recordsFiltered"    => $recordsFiltered,
                "data"                 => $data,
            ];
            return $this->respond($output);
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }

    public function directory_designerlogs()
    {


        try {
            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[directory.id]",
                    'errors' => [
                        'is_not_unique' => "Related Directory id not founded"
                    ],
                ],



            ];
            if ($this->validate($rules)) {

                $DirectoryMemo = new \App\Models\DirectoryDesignerCC();

                $id = $this->request->getPost('id');
                $orderdir = $this->request->getPost('orderdir');
                $dataset = $DirectoryMemo->select('dir_id,id,comments,created_on,designer')->where('dir_id', $id);
                if ($orderdir == 'desc') {
                    $dataset->orderBy('id', 'desc');
                }
                $dataset = $dataset->get()->getResult();


                foreach ($dataset as &$data) {
                    $data->created_at = BeautifyDateTime($data->created_on);
                }

                return $this->respond([
                    'status' => "success",
                    'data' => $dataset
                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {

            return $this->handle_exception($e);
        }
        return $this->respond([
            'status' => 'success',
            'data' => []
        ]);
    }
    public function directory_paymentlogs()
    {


        try {
            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[directory.id]",
                    'errors' => [
                        'is_not_unique' => "Related Directory id not founded"
                    ],
                ],



            ];
            if ($this->validate($rules)) {

                $PaymentComments = new \App\Models\PaymentComments();

                $id = $this->request->getPost('id');
                $orderdir = $this->request->getPost('orderdir');
                $dataset = $PaymentComments->select('dir_id,id,comments,created_on,posted_by')->where('dir_id', $id);
                if ($orderdir == 'desc') {
                    $dataset->orderBy('id', 'desc');
                }
                $dataset = $dataset->get()->getResult();


                foreach ($dataset as &$data) {
                    $data->created_at = BeautifyDateTime($data->created_on);
                }

                return $this->respond([
                    'status' => "success",
                    'data' => $dataset
                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {

            return $this->handle_exception($e);
        }
        return $this->respond([
            'status' => 'success',
            'data' => []
        ]);
    }
    public function directory_viewlogs()
    {


        try {
            $rules  = [
                'id' => [
                    'label' => 'ID',
                    'rules' => "trim|required|is_natural|is_not_unique[directory.id]",
                    'errors' => [
                        'is_not_unique' => "Related Directory id not founded"
                    ],
                ],



            ];
            if ($this->validate($rules)) {

                $DirectoryMemo = new \App\Models\DirectoryMemo();

                $OldCustomerFollowup = new \App\Models\Old_Customer_Followup();





                $id = $this->request->getPost('id');
                $orderdir = $this->request->getPost('orderdir');

                $Directory = (new \App\Models\Directory())->find($id);


                $dataset = $DirectoryMemo->select('postedby,reason,comment,created_at,remainder_date')->where('dir_id', $id);

                if ($this->request->getPost('followup') == 'true') {
                    $dataset->where(new RawSql('remainder_date IS NOT NULL'));
                } else {

                    $dataset->where(new RawSql('remainder_date IS NULL'));
                }

                if ($orderdir == 'desc') {
                    $dataset->orderBy('id', 'desc');
                }
                $dataset = $dataset->get()->getResult();


                foreach ($dataset as &$data) {
                    $data->created_at = BeautifyDateTime($data->created_at);
                    $data->remainder_date = $data->remainder_date ? BeautifyDateTime($data->remainder_date) : "";
                }
                // echo $Directory->company_id;
                // die;



                if ($this->request->getPost('followup') != 'true' && (int)$Directory->company_id > 0) {
                    $oldComments = $OldCustomerFollowup
                        ->where('customer_id', $Directory->company_id)
                        ->orderBy('date', 'DESC')
                        ->findAll();
                    foreach ($oldComments as &$comment) {
                        $dataset[] = [
                            'customer_id' => $comment->customer_id,
                            'postedby' => $comment->updated_by,
                            'reason' => '',
                            'created_at' => BeautifyDateTime($comment->date),
                            'comment' => esc($comment->comments),
                            'remainder_date' => ''
                        ];
                    }
                }

                return $this->respond([
                    'status' => "success",
                    'data' => $dataset
                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {

            return $this->handle_exception($e);
        }
        return $this->respond([
            'status' => 'success',
            'data' => []
        ]);
    }

    private function handle_exception(\Exception $e)
    {


        $data = ['status' => 'bad'];
        $data['message'] = $e->getMessage();

        $data['errors'] = $e->getMessage();

        return $this->respond($data);
    }

    private function generate_category()
    {
        $NewsCategory = new \App\Models\NewsCategory();

        $arrayOfObjects = $NewsCategory->select('id,name')->get()->getResult();
        $associativeArray = [];

        foreach ($arrayOfObjects as $object) {
            $associativeArray[$object->id] = $object->name;
        }


        return $associativeArray;
    }
    private function generate_users()
    {
        $UserModel = new \App\Models\UserModel();

        $arrayOfObjects = $UserModel->select('id,username')->get()->getResult();
        $associativeArray = [];

        foreach ($arrayOfObjects as $object) {
            $associativeArray[$object->id] = $object->username;
        }






        return $associativeArray;
    }
}
