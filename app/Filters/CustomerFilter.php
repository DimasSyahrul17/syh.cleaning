<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CustomerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();

        // Cek apakah user sudah login
        if (!$session->get('isLoggedIn')) {
            if ($request->isAJAX() || strpos($request->getUri()->getPath(), 'api') !== false) {
                return service('response')->setJSON([
                    'status' => 'error',
                    'message' => 'Anda harus login terlebih dahulu'
                ])->setStatusCode(401);
            }
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Cek apakah user adalah customer
        if ($session->get('role') !== 'customer') {
            if ($request->isAJAX() || strpos($request->getUri()->getPath(), 'api') !== false) {
                return service('response')->setJSON([
                    'status' => 'error',
                    'message' => 'Akses ditolak. Hanya customer yang diizinkan.'
                ])->setStatusCode(403);
            }
            return redirect()->to('/')->with('error', 'Akses ditolak. Hanya customer yang diizinkan.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
