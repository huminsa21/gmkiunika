<?php

namespace App\Filters; // <-- Langsung setelah <?php

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();
        
        if (!$session->get('logged_in')) {
            $session->setFlashdata('pesan', '<div class="alert alert-danger" role="alert">Anda harus login untuk mengakses halaman ini!</div>');
            return redirect()->to('/auth/index');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}