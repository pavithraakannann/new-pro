<?php

namespace App\Controllers\admin;

use App\Controllers\General;
use CodeIgniter\API\ResponseTrait;

class bulk_messenger extends General
{
    use ResponseTrait;

    public function __construct()
    {
        parent::__construct();
        helper(['form']);
    }

    public function index()
    {
        return $this->bulk_mail();
    }

    public function bulk_mail()
    {
        $this->data['title'] = "Bulk Mailer";
        return view('admin/messenger/bulk_mail', $this->data);
    }

    public function send_bulk_mail()
    {
        try {
            $rules = [
                'subject' => [
                    'label' => 'subject',
                    'rules' => "trim|required|min_length[3]|max_length[300]",
                ],
                'body' => [
                    'label' => 'page',
                    'rules' => "trim|required",
                ],
            ];

            if (!$this->validate($rules)) {
                throw new \Exception("Invalid data");
            }

            $subject = $this->request->getPost('subject');
            $body = $this->request->getPost('body');
            $emails = $this->request->getPost('to');
            $loss = 0;

            foreach ($emails as $i => &$email) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $loss += 1;
                    unset($emails[$i]);
                }
            }
            $csv = implode(',', $emails);

            $email = \Config\Services::email();
            $config = [
                'protocol' => 'smtp',
                'charset' => 'utf-8',
                'wordWrap' => true,
                'mailType' => 'html',
                'priority' => 3,
                'SMTPHost' => env('app.smtp.host'),
                'SMTPPort' => (int) env('app.smtp.port'),
                'SMTPUser' => env('app.smtp.user'),
                'SMTPPass' => env('app.smtp.password'),
                'SMTPKeepAlive' => true,
                'validate' => true,
                'SMTPCrypto' => 'ssl',
            ];

            $email->initialize($config);

            $email->setBCC($csv, 500);
            $email->setFrom(env('app.smtp.user'), env('app.name'));
            $email->setSubject($subject);
            $email->setMessage($body);


            if ($email->send(false)) {
                return $this->respond([
                    'status' => "success",
                    'loss' => $loss,
                    'msg' => "Message has sent successfully",
                ]);
            } else {
                return $this->respond([
                    'status' => "success",
                    'loss' => count($emails),
                ]);
            }
        } catch (\Exception $th) {
            $this->handle_exception($th);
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
