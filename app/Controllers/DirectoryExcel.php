<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\Directory;
use App\Models\Directory_sub_category;
use App\Models\Directory_listing;
use App\Models\DirectoryAddress;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DirectoryExcel extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect(); 
    }

    public function exportExcel()
    {
        helper('filesystem');
    
        $directoryModel = new \App\Models\Directory();
    
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
    
        $status = $this->request->getVar('status') ?? '';
    
        $results = $directoryModel->getDirectoryWithRelations(null, null, null, $status);
    
        $sheet->setCellValue('A1', 'Status');
        $sheet->setCellValue('B1', 'Company ID');
        $sheet->setCellValue('C1', 'Company Name');
        $sheet->setCellValue('D1', 'Category');
        $sheet->setCellValue('E1', 'Sub Category');
        $sheet->setCellValue('F1', 'Listing Type');
        $sheet->setCellValue('G1', 'Phone Number');
        $sheet->setCellValue('H1', 'Email ID');
        $sheet->setCellValue('I1', 'Contact Person');
        $sheet->setCellValue('J1', 'Address');
    
        $sheet->getStyle('A1:J1')->getFont()->setBold(true);

        $row = 2;
        foreach ($results as $data) {
            $sheet->setCellValue('A' . $row, $data->status == 1 ? 'Active' : 'Inactive');
            $sheet->setCellValue('B' . $row, $data->company_id);
            $sheet->setCellValue('C' . $row, $data->company_name);
            $sheet->setCellValue('D' . $row, $data->cat_name);
            $sheet->setCellValue('E' . $row, $data->sub_category_name);
            $sheet->setCellValue('F' . $row, $data->listing_type_name);
            $sheet->setCellValue('G' . $row, $data->phone_no);
            $sheet->setCellValue('H' . $row, $data->email_id);
            $sheet->setCellValue('I' . $row, $data->contact_person);
            $sheet->setCellValue('J' . $row, $data->address);
            $row++;
        }
    
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'directory_export_'. '.xlsx';
    
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
    
        $writer->save('php://output');
        exit();
    }
    
    
}
