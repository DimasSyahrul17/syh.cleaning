<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\ServiceModel;

class Customer extends BaseController
{
    protected $session;
    protected $bookingModel;
    protected $serviceModel;
    
    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->bookingModel = new BookingModel();
        $this->serviceModel = new ServiceModel();
        
        // Check if user is logged in as customer
        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'customer') {
            redirect()->to('/login')->send();
            exit;
        }
    }
    
    public function dashboard()
    {
        $data['title'] = 'Dashboard Customer - SYH Cleaning';
        
        // Get customer data from SESSION
        $userId = $this->session->get('user_id');
        $data['customer'] = [
            'nama' => $this->session->get('nama'),
            'email' => $this->session->get('email'),
            'whatsapp' => $this->session->get('no_hp'),
            'member_since' => date('d F Y', strtotime($this->session->get('created_at') ?? 'now'))
        ];
        
        // Get REAL bookings from database for this customer
        $data['bookings'] = $this->bookingModel
            ->select('bookings.*, services.nama_layanan')
            ->join('services', 'services.id = bookings.service_id')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.updated_at', 'DESC')
            ->findAll();
        
        // Transform data for view
        foreach ($data['bookings'] as &$booking) {
            // Format status color
            switch ($booking['status']) {
                case 'Menunggu Konfirmasi':
                case 'pending':
                    $booking['status_color'] = 'yellow';
                    $booking['status_text'] = 'Menunggu Konfirmasi';
                    break;
                case 'Proses':
                case 'diproses':
                    $booking['status_color'] = 'blue';
                    $booking['status_text'] = 'Proses';
                    break;
                case 'Selesai':
                case 'selesai':
                    $booking['status_color'] = 'green';
                    $booking['status_text'] = 'Selesai';
                    break;
                case 'Ditolak':
                    $booking['status_color'] = 'red';
                    $booking['status_text'] = 'Ditolak';
                    break;
                default:
                    $booking['status_color'] = 'gray';
                    $booking['status_text'] = $booking['status'];
            }
        }
        
        return view('customer/dashboard', $data);
    }

    public function booking()
    {
        $data['title'] = 'Form Booking - SYH Cleaning';
        
        // Get services for dropdown
        $data['services'] = $this->serviceModel->findAll();
        
        return view('customer/booking', $data);
    }
    
    /**
     * API: Create Booking with Photo Upload
     * POST /api/customer/bookings
     */
    public function createBooking()
    {
        try {
            // Debug logging
            log_message('info', '=== CREATE BOOKING START ===');
            log_message('info', 'POST data: ' . json_encode($this->request->getPost()));
            log_message('info', 'FILES: ' . json_encode($_FILES));
            
            // Validate inputs
            $validation = \Config\Services::validation();
            $validation->setRules([
                'service_id' => 'required',
                'jumlah_sepatu' => 'required|integer|greater_than[0]',
                'deadline_hari' => 'required|integer|in_list[1,2,3]',
                'tanggal_masuk' => 'required|valid_date',
                'total_harga' => 'required',
                'foto_sepatu' => 'uploaded[foto_sepatu]|max_size[foto_sepatu,5120]|is_image[foto_sepatu]'
            ]);
            
            if (!$validation->run($this->request->getPost())) {
                log_message('error', 'Validation failed: ' . json_encode($validation->getErrors()));
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validation->getErrors()
                ])->setStatusCode(400);
            }
            
            // Handle file upload
            $foto = $this->request->getFile('foto_sepatu');
            log_message('info', 'Foto object: ' . ($foto ? 'exists' : 'null'));
            
            $fotoName = null;
            
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                log_message('info', 'Foto is valid, moving...');
                // Generate unique filename
                $fotoName = 'sepatu_' . time() . '_' . uniqid() . '.' . $foto->getExtension();
                
                // Move file to writable/uploads/sepatu
                $uploadPath = WRITEPATH . 'uploads/sepatu/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                $foto->move($uploadPath, $fotoName);
                log_message('info', 'Foto moved successfully: ' . $fotoName);
            } else {
                if ($foto) {
                    log_message('error', 'Foto error: ' . $foto->getErrorString());
                }
            }
            
            // Get service ID
            $serviceId = $this->request->getPost('service_id');
            $deadlineHari = (int)$this->request->getPost('deadline_hari');
            $biayaExpress = (int)$this->request->getPost('biaya_express', FILTER_VALIDATE_INT) ?: 0;
            
            // Prepare data
            $bookingData = [
                'user_id' => $this->session->get('user_id'),
                'service_id' => $serviceId,
                'jumlah_sepatu' => $this->request->getPost('jumlah_sepatu'),
                'tanggal_masuk' => $this->request->getPost('tanggal_masuk'),
                'deadline_hari' => $deadlineHari,
                'catatan' => $this->request->getPost('catatan'),
                'foto_sepatu' => $fotoName,
                'total_harga' => $this->request->getPost('total_harga'),
                'biaya_express' => $biayaExpress,
                'status' => 'Menunggu Konfirmasi'
            ];
            
            log_message('info', 'Booking data: ' . json_encode($bookingData));
            
            // Insert booking
            if ($this->bookingModel->insert($bookingData)) {
                $bookingId = $this->bookingModel->getInsertID();
                
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Booking berhasil dibuat',
                    'data' => [
                        'booking_id' => 'BKG' . str_pad($bookingId, 3, '0', STR_PAD_LEFT)
                    ]
                ])->setStatusCode(201);
            }
            
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal membuat booking'
            ])->setStatusCode(500);
            
        } catch (\Exception $e) {
            log_message('error', 'Create booking error: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    
    public function profile()
    {
        $data['title'] = 'Profil Saya - SYH Cleaning';
        
        // Get customer data from SESSION
        $data['customer'] = [
            'nama' => $this->session->get('nama'),
            'email' => $this->session->get('email'),
            'whatsapp' => $this->session->get('no_hp'),
            'member_since' => date('d F Y', strtotime($this->session->get('created_at') ?? 'now'))
        ];
        
        return view('customer/profile', $data);
    }
    
    public function updateProfile()
    {
        try {
            $json = $this->request->getJSON(true);
            if (!$json) {
                $rawInput = file_get_contents('php://input');
                $json = json_decode($rawInput, true);
            }
            
            $userId = $this->session->get('user_id');
            $data = [
                'nama' => $json['nama'] ?? null,
                'email' => $json['email'] ?? null,
                'no_hp' => $json['no_hp'] ?? null
            ];
            
            if (!$data['nama'] || !$data['email'] || !$data['no_hp']) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Semua field harus diisi'
                ])->setStatusCode(400);
            }
            
            $userModel = new \App\Models\UserModel();
            if ($userModel->update($userId, $data)) {
                $this->session->set([
                    'nama' => $data['nama'],
                    'email' => $data['email'],
                    'no_hp' => $data['no_hp']
                ]);
                
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Profil berhasil diupdate'
                ]);
            }
            
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal update profil'
            ])->setStatusCode(500);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    
    public function changePassword()
    {
        try {
            $json = $this->request->getJSON(true);
            if (!$json) {
                $rawInput = file_get_contents('php://input');
                $json = json_decode($rawInput, true);
            }
            
            $userId = $this->session->get('user_id');
            $oldPassword = $json['old_password'] ?? null;
            $newPassword = $json['new_password'] ?? null;
            $confirmPassword = $json['confirm_password'] ?? null;
            
            if (!$oldPassword || !$newPassword || !$confirmPassword) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Semua field harus diisi'
                ])->setStatusCode(400);
            }
            
            if ($newPassword !== $confirmPassword) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Password baru dan konfirmasi tidak cocok'
                ])->setStatusCode(400);
            }
            
            if (strlen($newPassword) < 6) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Password minimal 6 karakter'
                ])->setStatusCode(400);
            }
            
            $userModel = new \App\Models\UserModel();
            $user = $userModel->find($userId);
            
            if (!password_verify($oldPassword, $user['password'])) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Password lama tidak sesuai'
                ])->setStatusCode(400);
            }
            
            if ($userModel->update($userId, ['password' => $newPassword])) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Password berhasil diubah'
                ]);
            }
            
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal ubah password'
            ])->setStatusCode(500);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    /**
     * API: Set Pickup Method (Ambil Sendiri atau Diantar)
     * POST /api/customer/bookings/(:num)/pickup
     */
    public function setPickupMethod($bookingId)
    {
        try {
            $json = $this->request->getJSON(true);
            if (!$json) {
                $rawInput = file_get_contents('php://input');
                $json = json_decode($rawInput, true);
            }
            
            if (!$json) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Data tidak valid'
                ])->setStatusCode(400);
            }

            $userId = $this->session->get('user_id');
            
            // Cek booking ada dan milik user ini
            $booking = $this->bookingModel->find($bookingId);
            
            if (!$booking) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Booking tidak ditemukan'
                ])->setStatusCode(404);
            }
            
            if ($booking['user_id'] != $userId) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Anda tidak memiliki akses ke booking ini'
                ])->setStatusCode(403);
            }
            
            // Cek status harus Selesai
            if ($booking['status'] !== 'Selesai') {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Booking harus berstatus Selesai untuk memilih metode pengambilan'
                ])->setStatusCode(400);
            }
            
            $pickupMethod = $json['pickup_method'] ?? null;
            
            if (!$pickupMethod || !in_array($pickupMethod, ['ambil_sendiri', 'diantar'])) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Metode pengambilan tidak valid. Pilih: ambil_sendiri atau diantar'
                ])->setStatusCode(400);
            }
            
            $updateData = [
                'pickup_method' => $pickupMethod
            ];
            
            // Jika ambil sendiri, validasi tanggal dan jam
            if ($pickupMethod === 'ambil_sendiri') {
                $pickupDate = $json['pickup_date'] ?? null;
                $pickupTime = $json['pickup_time'] ?? null;
                
                if (!$pickupDate || !$pickupTime) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Tanggal dan jam pengambilan harus diisi untuk ambil sendiri'
                    ])->setStatusCode(400);
                }
                
                // Validasi format tanggal
                $date = \DateTime::createFromFormat('Y-m-d', $pickupDate);
                if (!$date || $date->format('Y-m-d') !== $pickupDate) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Format tanggal tidak valid (gunakan: YYYY-MM-DD)'
                    ])->setStatusCode(400);
                }
                
                // Validasi tanggal tidak boleh hari ini atau lampau
                $today = date('Y-m-d');
                if ($pickupDate <= $today) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Tanggal pengambilan harus minimal besok'
                    ])->setStatusCode(400);
                }
                
                // Validasi format jam (HH:MM)
                if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $pickupTime)) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Format jam tidak valid (gunakan: HH:MM, contoh: 14:30)'
                    ])->setStatusCode(400);
                }
                
                $updateData['pickup_date'] = $pickupDate;
                $updateData['pickup_time'] = $pickupTime;
                $updateData['alamat_antar'] = null; // Clear alamat jika ada
                
            } else if ($pickupMethod === 'diantar') {
                // Jika diantar, bisa opsional isi alamat
                $alamatAntar = $json['alamat_antar'] ?? null;
                
                if ($alamatAntar) {
                    $updateData['alamat_antar'] = $alamatAntar;
                }
                
                $updateData['pickup_date'] = null;
                $updateData['pickup_time'] = null;
            }
            
            // Update booking
            if ($this->bookingModel->update($bookingId, $updateData)) {
                
                // Get updated booking
                $updatedBooking = $this->bookingModel->getBookingDetail($bookingId);
                
                log_message('info', "Pickup method set - Booking #{$bookingId}: {$pickupMethod}");
                
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => $pickupMethod === 'ambil_sendiri' 
                        ? "Pilihan berhasil disimpan. Silakan ambil pesanan pada {$pickupDate} pukul {$pickupTime}"
                        : 'Pilihan berhasil disimpan. Pesanan akan segera diantarkan',
                    'data' => [
                        'booking_id' => $bookingId,
                        'pickup_method' => $pickupMethod,
                        'pickup_date' => $updateData['pickup_date'] ?? null,
                        'pickup_time' => $updateData['pickup_time'] ?? null,
                        'alamat_antar' => $updateData['alamat_antar'] ?? null
                    ]
                ]);
            }
            
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Gagal menyimpan pilihan pengambilan'
            ])->setStatusCode(500);
            
        } catch (\Exception $e) {
            log_message('error', 'Set pickup method error: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

}