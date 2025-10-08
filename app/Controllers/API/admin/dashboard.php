<?php

namespace App\Controllers\API\admin;


use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;
use DateTime;

class dashboard extends General
{
    use ResponseTrait;

    public function __construct()
    {
        parent::__construct();
    }

    public function news_publish_monthly()
    {
        try {

            $rules  = [

                'date_type' => [
                    'label' => " Date Type",
                    'rules' => "trim",
                ],

            ];
            if ($this->validate($rules)) {

                $column = 'created_date';


                $startDate = new DateTime('first day of 11 months ago');
                $endDate = new DateTime('last day of this month');

                $LastDay = "LAST_DAY(NOW())";



                $DataSet = [];
                $currentDate = clone $startDate;

                $i = 0;
                $set_index = [];
                while ($currentDate <= $endDate) {

                    $data = [
                        'x' => $currentDate->format('M'),
                        'y' => 0
                    ];
                    $DataSet[] = $data;

                    $set_index[$currentDate->format('M Y')] = $i;
                    $currentDate->modify('+1 month');
                    $i++;
                }

                $SQL = "SELECT
                    
                    DATE_FORMAT(created_date,'%b %Y') as month_year,
                    COUNT(id) AS total
                    
                FROM
                    news
                WHERE
                    created_date >= DATE_FORMAT(NOW() - INTERVAL 11 MONTH, '%Y-%m-01') 
                    AND created_date < $LastDay 
                GROUP BY
                    month_year";


                $query = $this->db->query($SQL);
                while ($row = $query->getUnbufferedRow()) {
                    $index = $set_index[$row->month_year];
                    $DataSet[$index]['y'] = (int) $row->total;
                }



                return $this->respond([
                    'status' => "success",
                    'data' => $DataSet,

                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }


    public function category_wise()
    {
        try {
            $rules  = [

                'date_type' => [
                    'label' => " Date Type",
                    'rules' => "trim",
                ],

            ];
            if ($this->validate($rules)) {


                // Pie Chart Data
                $SQL = "SELECT t1.total, t2.name FROM (SELECT cat_id,
                count(*) as total  FROM `news` GROUP BY cat_id) as t1 INNER JOIN news_category as t2 ON t1.cat_id=t2.id ORDER BY t2.name ASC;";
                $query = $this->db->query($SQL);


                foreach ($query->getResult() as $item) {
                    $labels[] = $item->name ?? "Unknown";
                    $dataset[] = (int) $item->total ?? 0;
                }
                return $this->respond([
                    'status' => "success",
                    'data' => [
                        'series' => $dataset,
                        'labels' => $labels,
                    ]

                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }

    public function news_analytics()
    {
        $NewsCategory = new \App\Models\NewsCategory();
        $SQL = "SELECT
                    
                   SUM(visitors) AS total,
                    category 
                FROM
                    news_analytics
                GROUP BY
                    category;  ";


        $query = $this->db->query($SQL);

        $categories_query = $NewsCategory->get();

        $categories = [];
        while ($row = $categories_query->getUnbufferedRow()) {
            $categories[$row->id] = $row->name;
        }


        while ($row = $query->getUnbufferedRow()) {

            $DataSet[] = [
                'x' => $categories[$row->category] ?? "unknown",
                'y' => (int) $row->total,
            ];
        }



        return $this->respond([
            'status' => "success",
            'data' => $DataSet,

        ]);
    }

    public function directory_category_wise()
    {
        try {
            $rules  = [

                'date_type' => [
                    'label' => " Date Type",
                    'rules' => "trim",
                ],

            ];
            if ($this->validate($rules)) {


                // Pie Chart Data
                $SQL = "SELECT count(*) as total,cat_name as name,cat_id FROM `directory` GROUP BY cat_id;";
                $query = $this->db->query($SQL);

                $set = [];
                $categoryModel = new \App\Models\Directory_category();


                $category = [];
                foreach ($categoryModel->select('id,name')->where('status', 1)->find() as $item) {
                    $category[$item->id] = $item->name;
                }




                $unknown = 0;
                foreach ($query->getResult() as $item) {


                    if ($item->total > 0) {

                        if ($cat_name = ($category[$item->cat_id] ?? false)) {
                            $set[] = [
                                'x' => $cat_name,
                                'y' => (int) $item->total ?? 0
                            ];
                        } else {
                            $unknown += (int) $item->total ?? 0;
                        }
                    }
                }

                if ($unknown) {
                    $set[] = [
                        'x' => 'unknown',
                        'y' => $unknown
                    ];
                }

                return $this->respond([
                    'status' => "success",
                    'data' => $set

                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }

    public function directory_publish_monthly()
    {
        try {

            $rules  = [

                'date_type' => [
                    'label' => " Date Type",
                    'rules' => "trim",
                ],

            ];
            if ($this->validate($rules)) {

                $column = 'created_date';


                $startDate = new DateTime('first day of 11 months ago');
                $endDate = new DateTime('last day of this month');

                $LastDay = "LAST_DAY(NOW())";



                $DataSet = [];
                $currentDate = clone $startDate;

                $i = 0;
                $set_index = [];
                while ($currentDate <= $endDate) {

                    $data = [
                        'x' => $currentDate->format('M Y'),
                        'y' => 0
                    ];
                    $DataSet[] = $data;

                    $set_index[$currentDate->format('M Y')] = $i;
                    $currentDate->modify('+1 month');
                    $i++;
                }

                $SQL = "SELECT
                    
                    DATE_FORMAT(posted_date,'%b %Y') as month_year,
                    COUNT(id) AS total
                    
                FROM
                    directory
                WHERE
                    posted_date >= DATE_FORMAT(NOW() - INTERVAL 11 MONTH, '%Y-%m-01') 
                    AND posted_date < $LastDay 
                GROUP BY
                    month_year";


                $query = $this->db->query($SQL);
                while ($row = $query->getUnbufferedRow()) {
                    $index = $set_index[$row->month_year];
                    $DataSet[$index]['y'] = (int) $row->total;
                }



                return $this->respond([
                    'status' => "success",
                    'data' => $DataSet,

                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
        }
    }
    public function directory_publish_year()
    {
        try {

            $rules  = [

                'date_type' => [
                    'label' => " Date Type",
                    'rules' => "trim",
                ],

            ];
            if ($this->validate($rules)) {

                $column = 'created_date';


                $startDate = new DateTime('first day of 8 years ago');
                $endDate = new DateTime('last day of this year');





                $DataSet = [];
                $currentDate = clone $startDate;

                $i = 0;
                $set_index = [];
                while ($currentDate <= $endDate) {

                    $data = [
                        'x' => $currentDate->format('Y'),
                        'y' => 0
                    ];
                    $DataSet[] = $data;

                    $set_index[$currentDate->format('Y')] = $i;
                    $currentDate->modify('+1 year');
                    $i++;
                }


                $SQL = "SELECT 
                        DATE_FORMAT(posted_date,'%Y') as month_year,
                        COUNT(id) AS total
                        FROM `directory`  
                        GROUP BY month_year";


                $query = $this->db->query($SQL);
                while ($row = $query->getUnbufferedRow()) {
                    $index = $set_index[$row->month_year];
                    $DataSet[$index]['y'] = (int) $row->total;
                }



                return $this->respond([
                    'status' => "success",
                    'data' => $DataSet,

                ]);
            } else {
                throw new \Exception("Invalid data");
            }
        } catch (\Exception $e) {
            return $this->handle_exception($e);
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
}
