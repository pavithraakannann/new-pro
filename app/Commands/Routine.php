<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;



use Config\Services;
use Closure;
use Generator;
use App\Models\Routes as RouteTable;
use CodeIgniter\Database\RawSql;
use DateTime;


class Routine extends BaseCommand
{
    protected $group       = 'Jobs';
    protected $name        = 'job:followup';
    protected $description = 'Sends a mail to admin if today is followup date.';

    public function run(array $params)
    {

        $DirectoryMemo = new \App\Models\DirectoryMemo();
        $Model = new \App\Models\Directory();
        $tommorow = new DateTime('tomorrow');
        $memos = $DirectoryMemo->select('dir_id,comment')->where('DATE(remainder_date)', $tommorow->format('Y-m-d'))->get()->getResult();

        if (count($memos) > 0) {
            $setids = array_unique(array_map(fn($set) => $set->dir_id, $memos));
            $setmodal = $Model->select('id,cat_name,company_id,phone_no,email_id,company_name')->whereIn('id', $setids)->get()->getResult();
            $HASHMAP = [];
            foreach ($setmodal as $data) {
                $HASHMAP[$data->id] = $data;
            }

           

            foreach ($memos as $memo) {
                

                if ($dir = ($HASHMAP[$memo->dir_id] ?? false)) {
                    $title = "Directory Follow Up | $dir->company_name | " . $tommorow->format('d-m-Y');

                    $body = "Directory Id :  $dir->id <br>Company Name : $dir->company_name <br>Company Id: $dir->company_id <br>Category: $dir->cat_name <br> Contact : $dir->phone_no <br>Mail: $dir->email_id   <br> Message: $memo->comment";
                  
                    $this->send_mail('sales@thedipaar.com', $title, $body);
                }
            }



            d("[FOLLOW UP] Job Done");
            // dd($set);
        }
    }

    private function send_mail($To, $Subject, $Message)
    {
        try {
            $email = \Config\Services::email();
            $config = [
                'protocol' => 'smtp',
                'charset' => 'utf-8',
                'wordWrap' => false,
                'mailType' => 'html',
                'priority' => 1,
                'SMTPHost' => env('app.smtp.host'),
                'SMTPPort' => (int) env('app.smtp.port'),
                'SMTPUser' => env('app.smtp.user'),
                'SMTPPass' => env('app.smtp.password'),
                'SMTPKeepAlive' => true,
                'validate' => true,
                'SMTPCrypto' => 'ssl',
            ];

            $email->initialize($config);


            $email->setTo($To);
            $email->setFrom(env('app.smtp.user'), 'Thedipaar MAILER');
            $email->setCC(['naveen@insakal.in', 'insakaldev@gmail.com', 'pidugunaveensetty@gmail.com']);



            $email->setSubject($Subject);
            $email->setMessage($Message);


            if ($email->send(false)) {
                
                return true;
               
            } else {
                echo "Something went wrong !";
                d($email);
                dd($email->printDebugger(['headers']));
            }
        } catch (\Throwable $th) {

            return false;
        }
    }
}
