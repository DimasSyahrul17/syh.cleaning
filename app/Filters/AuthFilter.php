<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();

        // Cek apakah user sudah login
        if (!$session->get('isLoggedIn')) {
            // Jika request API, return JSON
            if ($request->isAJAX() || strpos($request->getUri()->getPath(), 'api') !== false) {
                return service('response')->setJSON([
                    'status' => 'error',
                    'message' => 'Anda harus login terlebih dahulu'
                ])->setStatusCode(401);
            }

            // Jika bukan API, redirect ke login
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
