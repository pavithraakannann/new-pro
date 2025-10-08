<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Debugging: Log the session status
        log_message('debug', 'Session Login Value: ' . json_encode(session()->get('login')));

        // Exclude login page from redirection loop
       if (!session()->has('login') || !session()->login) {
    if ($request->getUri()->getPath() !== 'auth/login') {
        return redirect()->to('auth/login');
    }
}

    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No changes needed here
    }
}
