<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\Request;
use App\Models\Directory;
use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Common\EccLevel;

use chillerlan\QRCode\Output\QROutputInterface;

class DirectoryHome extends BaseController
{
    public $session;
    public $data;
    public $usermodel;
    public function __construct()
    {
        helper('cookie');
        $this->session = session();
        $this->usermodel = new UserModel();
        $this->data['session'] = $this->session;
    }

    public function generateQrCode($id)
    {
        $Directory = new Directory();
        $directory = $Directory->where('id', $id)->first();
        if (!$directory) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Directory not found");
        }

        $options = new QROptions([
            'version'      => 7,
            'eccLevel'     => EccLevel::H,
            'outputType'   => QROutputInterface::GDIMAGE_PNG,
            'addLogoSpace' => true,
            'logoSpaceWidth' => 9,
            'logoSpaceHeight' => 9,
            // 'outputBase64' => false,
            'scale'        => 10, // Adjust the size of the QR code
        ]);

        $data = "https://thedipaar.ca/directory/$id";
        $this->response->setHeader('Content-type', 'image/png');

        // Generate the QR code
        $qrCodeBase64 = (new QRCode($options))->render($data);

        $qrCodeData = base64_decode(str_replace('data:image/png;base64,', '', $qrCodeBase64));
        $qrImage = imagecreatefromstring($qrCodeData);



        $logoPath = ROOTPATH . 'public/frontend/assets/images/qrlogo.png'; // Update this path to your logo image
        $logo = imagecreatefrompng($logoPath);



        // Get the dimensions of the QR code and logo images
        $qrWidth = imagesx($qrImage);
        $qrHeight = imagesy($qrImage);
        $logoWidth = imagesx($logo);
        $logoHeight = imagesy($logo);

        // Calculate the position to place the logo at the center of the QR code
        $logoX = ($qrWidth / 2) - ($logoWidth / 2);
        $logoY = ($qrHeight / 2) - ($logoHeight / 2);

        // Merge the logo into the QR code image
        imagecopy($qrImage, $logo, $logoX, $logoY, 0, 0, $logoWidth, $logoHeight);

        // Output the image
        ob_start();
        imagepng($qrImage);
        $imageData = ob_get_clean();

        imagedestroy($qrImage);
        imagedestroy($logo);

        return $this->response->setBody($imageData);
    }
}
