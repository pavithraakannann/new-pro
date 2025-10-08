<?php

namespace App\Exceptions;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Exceptions\ExceptionHandler;

class CustomExceptionHandler extends ExceptionHandler
{
    public function handle(Throwable $exception, ResponseInterface $response = null)
    {
        if ($exception instanceof \CodeIgniter\Router\Exceptions\PageNotFoundException) {
            // Custom 404 view
            return view('errors/custom_404', [], ['reason' => 'Page not found']);
        }

        return parent::handle($exception, $response);
    }
}
