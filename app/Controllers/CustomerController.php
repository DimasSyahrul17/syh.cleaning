<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\BookingModel;
use CodeIgniter\API\ResponseTrait;

class CustomerController extends BaseController
{
    use ResponseTrait;

    protected $serviceModel;
    protected $bookingModel;
    protected $session;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        $this->bookingModel = new BookingModel();
        $this->session = \Config\Services::session();
    }

    /**
     * GET ALL SERVICES - API
     * Method: GET
     * URL: /api/services
     * Public endpoint - tidak perlu login
     */
    public function getServices()
    {
        $services = $this->serviceModel->getAllServices();

        if (empty($services)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Belum ada layanan tersedia',
                'data' => []
            ], 200);
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'Data layanan berhasil diambil',
            'data' => $services
        ], 200);
    }

    /**
     * GET SERVICE BY ID - API
     * Method: GET
     * URL: /api/services/{id}
     */
    public function getServiceById($id)
    {
        $service = $this->serviceModel->getServiceById($id);

        if (!$service) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan'
            ]);
        }

        return $this->respond([
            'status' => 'success',
            'data' => $service
        ], 200);
    }

    /**
     * CREATE BOOKING - API
     * Method: POST
     * URL: /api/bookings
     * Harus login sebagai customer
     */
    public function createBooking()
    {
        // Cek login
        if (!$this->session->get('isLoggedIn')) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Anda harus login terlebih dahulu'
            ], 401);
        }

        // Cek role customer
        if ($this->session->get('role') !== 'customer') {
            return $this->fail([
                'status' => 'error',
                'message' => 'Hanya customer yang dapat melakukan booking'
            ], 403);
        }

        // Validasi input
        $rules = [
            'service_id'    => 'required|integer',
            'jumlah_sepatu' => 'required|integer|greater_than[0]',
            'deadline_hari' => 'required|integer|in_list[1,2,3]',
            'tanggal_masuk' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ], 400);
        }

        $serviceId = $this->request->getPost('service_id');
        $jumlahSepatu = $this->request->getPost('jumlah_sepatu');
        $deadlineHari = $this->request->getPost('deadline_hari');

        // Cek layanan exists
        $service = $this->serviceModel->getServiceById($serviceId);
        if (!$service) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan'
            ]);
        }

        // Hitung total harga
        $totalHarga = $service['harga'] * $jumlahSepatu;
        
        // Hitung biaya express (jika 1 hari)
        $biayaExpress = 0;
        if ($deadlineHari == 1) {
            $biayaExpress = 5000 * $jumlahSepatu;
            $totalHarga += $biayaExpress;
        }

        // Handle foto sepatu upload
        $fotoSepatu = $this->request->getFile('foto_sepatu');
        $fotoSepatuName = null;
        
        if ($fotoSepatu && $fotoSepatu->isValid() && !$fotoSepatu->hasMoved()) {
            // Validate file
            if (!in_array($fotoSepatu->getMimeType(), ['image/jpeg', 'image/jpg', 'image/png'])) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Format foto harus JPG, JPEG, atau PNG'
                ], 400);
            }
            
            // Check file size (max 5MB)
            if ($fotoSepatu->getSize() > 5 * 1024 * 1024) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Ukuran foto maksimal 5MB'
                ], 400);
            }
            
            // Generate unique filename
            $fotoSepatuName = 'sepatu_' . time() . '_' . uniqid() . '.' . $fotoSepatu->getExtension();
            
            // Move to writable/uploads/sepatu/
            $uploadPath = WRITEPATH . 'uploads/sepatu/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            
            $fotoSepatu->move($uploadPath, $fotoSepatuName);
        } else {
            return $this->fail([
                'status' => 'error',
                'message' => 'Foto sepatu wajib diupload'
            ], 400);
        }

        // Insert booking
        $data = [
            'user_id'       => $this->session->get('user_id'),
            'service_id'    => $serviceId,
            'jumlah_sepatu' => $jumlahSepatu,
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
            'deadline_hari' => $deadlineHari,
            'catatan'       => $this->request->getPost('catatan'),
            'foto_sepatu'   => $fotoSepatuName,
            'status'        => 'Menunggu Konfirmasi',
            'total_harga'   => $totalHarga,
            'biaya_express' => $biayaExpress
        ];

        if ($this->bookingModel->insert($data)) {
            $bookingId = $this->bookingModel->getInsertID();
            $booking = $this->bookingModel->getBookingDetail($bookingId);

            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Booking berhasil dibuat. Menunggu konfirmasi admin.',
                'data' => $booking
            ]);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Booking gagal. Silakan coba lagi.'
        ], 500);
    }

    /**
     * GET CUSTOMER'S BOOKINGS - API
     * Method: GET
     * URL: /api/customer/bookings
     * Harus login sebagai customer
     */
    public function getMyBookings()
    {
        // Cek login
        if (!$this->session->get('isLoggedIn')) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Anda harus login terlebih dahulu'
            ], 401);
        }

        $userId = $this->session->get('user_id');
        $bookings = $this->bookingModel->getBookingsByUser($userId);

        return $this->respond([
            'status' => 'success',
            'message' => 'Data booking berhasil diambil',
            'data' => $bookings
        ], 200);
    }

    /**
     * GET BOOKING DETAIL - API
     * Method: GET
     * URL: /api/customer/bookings/{id}
     * Hanya bisa melihat booking milik sendiri
     */
    public function getBookingDetail($id)
    {
        // Cek login
        if (!$this->session->get('isLoggedIn')) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Anda harus login terlebih dahulu'
            ], 401);
        }

        $booking = $this->bookingModel->getBookingDetail($id);

        if (!$booking) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Booking tidak ditemukan'
            ]);
        }

        // Cek kepemilikan booking (customer hanya bisa lihat milik sendiri)
        if ($this->session->get('role') === 'customer') {
            if ($booking['user_id'] != $this->session->get('user_id')) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Anda tidak memiliki akses ke booking ini'
                ], 403);
            }
        }

        return $this->respond([
            'status' => 'success',
            'data' => $booking
        ], 200);
    }
}
