<?php
namespace App\Controllers\Admin\Users;

use App\Controllers\BaseController;
use Dompdf\Dompdf;
use Dompdf\Options;

class ProfilePdf extends BaseController
{
    public function download($userId)
    {
        // Fetch user data from your model (replace with your actual model and logic)
        $userModel = new \App\Models\Authusers();
        $user = $userModel->find($userId);

        // Prepare data for the view
        $data = [
            'user' => $user
        ];

        // Render HTML view for PDF
        $html = view('admin/users/pdf_template', $data);

        // Dompdf options
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Output PDF for download
        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="profile_'.$userId.'.pdf"')
            ->setBody($dompdf->output());
    }
}
