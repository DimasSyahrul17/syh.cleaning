<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\BookingModel;
use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class Admin extends BaseController
{
    use ResponseTrait;

    protected $serviceModel;
    protected $bookingModel;
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        $this->bookingModel = new BookingModel();
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Cek apakah user adalah admin
     */
    private function checkAdmin()
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Anda harus login terlebih dahulu'
            ], 401);
        }

        if ($this->session->get('role') !== 'admin') {
            return $this->fail([
                'status' => 'error',
                'message' => 'Akses ditolak. Hanya admin yang diizinkan.'
            ], 403);
        }

        return true;
    }

    // ========================================
    // SERVICES MANAGEMENT (CRUD)
    // ========================================

    /**
     * CREATE SERVICE - API
     * Method: POST
     * URL: /api/admin/services
     */
    public function createService()
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        // Get JSON input
        $json = $this->request->getJSON(true);
        
        if (!$json) {
            $rawInput = file_get_contents('php://input');
            $json = json_decode($rawInput, true);
        }
        
        if (!$json) {
            $json = $this->request->getPost();
        }

        $rules = [
            'nama_layanan'  => 'required|min_length[3]',
            'harga'         => 'required|decimal|greater_than[0]',
            'estimasi_hari' => 'required|integer|greater_than[0]'
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        
        if (!$validation->run($json)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validation->getErrors()
            ], 400);
        }

        $data = [
            'nama_layanan'  => $json['nama_layanan'],
            'deskripsi'     => $json['deskripsi'] ?? '',
            'harga'         => $json['harga'],
            'estimasi_hari' => $json['estimasi_hari']
        ];

        if ($this->serviceModel->insert($data)) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Layanan berhasil ditambahkan',
                'data' => $data
            ]);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal menambahkan layanan'
        ], 500);
    }

    /**
     * UPDATE SERVICE - API
     * Method: PUT
     * URL: /api/admin/services/{id}
     */
    public function updateService($id)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $service = $this->serviceModel->find($id);
        if (!$service) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan'
            ]);
        }

        // Get JSON input
        $json = $this->request->getJSON(true);
        
        if (!$json) {
            $rawInput = file_get_contents('php://input');
            $json = json_decode($rawInput, true);
        }
        
        if (!$json) {
            $json = $this->request->getRawInput();
        }

        $data = [
            'nama_layanan'  => $json['nama_layanan'] ?? $service['nama_layanan'],
            'deskripsi'     => $json['deskripsi'] ?? $service['deskripsi'],
            'harga'         => $json['harga'] ?? $service['harga'],
            'estimasi_hari' => $json['estimasi_hari'] ?? $service['estimasi_hari']
        ];

        if ($this->serviceModel->update($id, $data)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Layanan berhasil diupdate',
                'data' => $data
            ], 200);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal mengupdate layanan'
        ], 500);
    }

    /**
     * DELETE SERVICE - API
     * Method: DELETE
     * URL: /api/admin/services/{id}
     */
    public function deleteService($id)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $service = $this->serviceModel->find($id);
        if (!$service) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan'
            ]);
        }

        if ($this->serviceModel->delete($id)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Layanan berhasil dihapus'
            ], 200);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal menghapus layanan'
        ], 500);
    }

    // ========================================
    // BOOKINGS MANAGEMENT
    // ========================================

    /**
     * GET ALL BOOKINGS - API
     * Method: GET
     * URL: /api/admin/bookings
     */
    public function getAllBookings()
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $bookings = $this->bookingModel->getAllBookingsWithDetail();

        return $this->respond([
            'status' => 'success',
            'message' => 'Data booking berhasil diambil',
            'total' => count($bookings),
            'data' => $bookings
        ], 200);
    }

    /**
     * GET BOOKINGS BY STATUS - API
     * Method: GET
     * URL: /api/admin/bookings/status/{status}
     */
    public function getBookingsByStatus($status)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $validStatus = ['Menunggu Konfirmasi', 'Diterima', 'Proses', 'Selesai', 'Diambil', 'Dibatalkan'];
        
        if (!in_array($status, $validStatus)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Status tidak valid'
            ], 400);
        }

        $bookings = $this->bookingModel->getBookingsByStatus($status);

        return $this->respond([
            'status' => 'success',
            'message' => "Data booking dengan status '$status'",
            'total' => count($bookings),
            'data' => $bookings
        ], 200);
    }

    /**
     * UPDATE BOOKING STATUS - API
     * Method: PUT
     * URL: /api/admin/bookings/{id}/status
     */
    public function updateBookingStatus($id)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Booking tidak ditemukan'
            ]);
        }

        // Get JSON input OR file upload
        $json = $this->request->getJSON(true);
        
        if (!$json) {
            $rawInput = file_get_contents('php://input');
            $json = json_decode($rawInput, true);
        }
        
        if (!$json) {
            $json = $this->request->getRawInput();
        }

        // Check if multipart form data (for file upload)
        if (!$json || empty($json)) {
            $json = $this->request->getPost();
        }
        
        log_message('info', 'Update status request: ' . json_encode($json));
        
        $status = $json['status'] ?? null;
        $validStatus = ['Menunggu Konfirmasi', 'Diterima', 'Proses', 'Selesai', 'Diambil', 'Dibatalkan'];

        if (!$status || !in_array($status, $validStatus)) {
            log_message('error', 'Invalid status: ' . $status);
            return $this->fail([
                'status' => 'error',
                'message' => 'Status tidak valid',
                'valid_status' => $validStatus,
                'received' => $status
            ], 400);
        }

        // VALIDASI: Status harus berurutan - tidak boleh melompati
        $currentStatus = $booking['status'];
        $statusFlow = [
            'Menunggu Konfirmasi' => ['Proses'], // Dari Menunggu hanya bisa ke Proses
            'Proses' => ['Selesai'], // Dari Proses hanya bisa ke Selesai
            'Selesai' => [] // Selesai adalah status final
        ];

        // Cek apakah perubahan status diizinkan
        if (isset($statusFlow[$currentStatus])) {
            $allowedNextStatus = $statusFlow[$currentStatus];
            
            // Jika status yang dipilih bukan status yang diizinkan
            if (!in_array($status, $allowedNextStatus) && $status !== $currentStatus) {
                $allowedText = empty($allowedNextStatus) ? 'Status sudah final' : implode(', ', $allowedNextStatus);
                return $this->fail([
                    'status' => 'error',
                    'message' => "Status tidak bisa diubah dari '$currentStatus' ke '$status'. Status harus berurutan!",
                    'current_status' => $currentStatus,
                    'requested_status' => $status,
                    'allowed_next_status' => $allowedText
                ], 400);
            }
        }

        // Prepare update data
        $updateData = ['status' => $status];

        // If status is Selesai and photo is uploaded
        if ($status === 'Selesai') {
            $foto = $this->request->getFile('foto_selesai');
            
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                // Validate file
                $validated = $this->validate([
                    'foto_selesai' => [
                        'uploaded[foto_selesai]',
                        'mime_in[foto_selesai,image/jpg,image/jpeg,image/png]',
                        'max_size[foto_selesai,5120]', // 5MB
                    ],
                ]);

                if (!$validated) {
                    return $this->fail([
                        'status' => 'error',
                        'message' => 'Foto tidak valid',
                        'errors' => $this->validator->getErrors()
                    ], 400);
                }

                // Generate unique filename
                $newName = 'selesai_' . $id . '_' . time() . '.' . $foto->getExtension();
                
                // Move file to uploads/selesai directory
                $uploadPath = WRITEPATH . 'uploads/selesai/';
                
                // Create directory if not exists
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                $foto->move($uploadPath, $newName);
                
                // Add to update data
                $updateData['foto_selesai'] = $newName;
                
                log_message('info', 'Foto selesai uploaded: ' . $newName);
            } else if ($status === 'Selesai' && (!$foto || !$foto->isValid())) {
                // Photo is required when status is Selesai
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Foto bukti selesai wajib diupload ketika mengubah status menjadi Selesai'
                ], 400);
            }
        }

        if ($this->bookingModel->update($id, $updateData)) {
            log_message('info', 'Status updated successfully for booking ' . $id);
            $updatedBooking = $this->bookingModel->getBookingDetail($id);

            return $this->respond([
                'status' => 'success',
                'message' => "Status booking berhasil diubah menjadi '$status'",
                'data' => $updatedBooking
            ], 200);
        }

        log_message('error', 'Failed to update status for booking ' . $id);
        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal mengubah status booking'
        ], 500);
    }

    /**
     * UPDATE BOOKING STATUS WITH PHOTO - API
     * Method: POST (untuk support file upload)
     * URL: /api/admin/bookings/{id}/update-status
     */
    public function updateBookingStatusWithPhoto($id)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Booking tidak ditemukan'
            ]);
        }

        // Get POST data
        $status = $this->request->getPost('status');
        $validStatus = ['Menunggu Konfirmasi', 'Diterima', 'Proses', 'Selesai', 'Diambil', 'Dibatalkan'];

        if (!$status || !in_array($status, $validStatus)) {
            log_message('error', 'Invalid status: ' . $status);
            return $this->fail([
                'status' => 'error',
                'message' => 'Status tidak valid',
                'valid_status' => $validStatus,
                'received' => $status
            ], 400);
        }

        // Prepare update data
        $updateData = ['status' => $status];

        // If status is Selesai, photo is required
        if ($status === 'Selesai') {
            $foto = $this->request->getFile('foto_selesai');
            
            if (!$foto || !$foto->isValid() || $foto->hasMoved()) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Foto bukti selesai wajib diupload ketika mengubah status menjadi Selesai'
                ], 400);
            }

            // Validate file
            $validated = $this->validate([
                'foto_selesai' => [
                    'uploaded[foto_selesai]',
                    'mime_in[foto_selesai,image/jpg,image/jpeg,image/png]',
                    'max_size[foto_selesai,5120]', // 5MB
                ],
            ]);

            if (!$validated) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Foto tidak valid',
                    'errors' => $this->validator->getErrors()
                ], 400);
            }

            // Generate unique filename
            $newName = 'selesai_' . $id . '_' . time() . '.' . $foto->getExtension();
            
            // Move file to uploads/selesai directory
            $uploadPath = WRITEPATH . 'uploads/selesai/';
            
            // Create directory if not exists
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $foto->move($uploadPath, $newName);
            
            // Add to update data
            $updateData['foto_selesai'] = $newName;
            
            log_message('info', 'Foto selesai uploaded: ' . $newName);
        }

        if ($this->bookingModel->update($id, $updateData)) {
            log_message('info', 'Status updated successfully for booking ' . $id);
            $updatedBooking = $this->bookingModel->getBookingDetail($id);

            return $this->respond([
                'status' => 'success',
                'message' => "Status booking berhasil diubah menjadi '$status'",
                'data' => $updatedBooking
            ], 200);
        }

        log_message('error', 'Failed to update status for booking ' . $id);
        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal mengubah status booking'
        ], 500);
    }

    /**
     * REJECT BOOKING WITH REASON - API (BARU)
     * Method: POST
     * URL: /api/admin/bookings/{id}/reject
     */
    public function rejectBooking($id)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Booking tidak ditemukan'
            ]);
        }

        // Hanya booking dengan status "Menunggu Konfirmasi" yang bisa ditolak
        if ($booking['status'] !== 'Menunggu Konfirmasi') {
            return $this->fail([
                'status' => 'error',
                'message' => 'Hanya booking dengan status "Menunggu Konfirmasi" yang dapat ditolak'
            ], 400);
        }

        // Get rejection reason
        $json = $this->request->getJSON(true);
        if (!$json) {
            $json = $this->request->getPost();
        }
        
        $alasanReject = $json['alasan_reject'] ?? '';
        
        if (empty(trim($alasanReject))) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Alasan penolakan harus diisi'
            ], 400);
        }

        // Update status dan alasan reject
        $updateData = [
            'status' => 'Ditolak',
            'alasan_reject' => trim($alasanReject)
        ];

        if ($this->bookingModel->update($id, $updateData)) {
            $updatedBooking = $this->bookingModel->getBookingDetail($id);

            return $this->respond([
                'status' => 'success',
                'message' => 'Booking berhasil ditolak',
                'data' => $updatedBooking
            ], 200);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal menolak booking'
        ], 500);
    }

    /**
     * DELETE BOOKING - API
     * Method: DELETE
     * URL: /api/admin/bookings/{id}
     */
    public function deleteBooking($id)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Booking tidak ditemukan'
            ]);
        }

        if ($this->bookingModel->delete($id)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Booking berhasil dihapus'
            ], 200);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal menghapus booking'
        ], 500);
    }

    /**
     * ADD BIAYA TAMBAHAN & SEND WHATSAPP NOTIFICATION - API
     * Method: POST
     * URL: /api/admin/bookings/{id}/biaya-tambahan
     */
    public function addBiayaTambahan($id = null)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        try {
            $json = $this->request->getJSON(true);
            
            if (!$json) {
                $rawInput = file_get_contents('php://input');
                $json = json_decode($rawInput, true);
            }
            
            if (!$json) {
                $json = $this->request->getPost();
            }

            $booking = $this->bookingModel->find($id);
            if (!$booking) {
                return $this->failNotFound([
                    'status' => 'error',
                    'message' => 'Booking tidak ditemukan'
                ]);
            }

            // Update biaya tambahan
            $updateData = [
                'biaya_tambahan' => $json['biaya_tambahan'],
                'keterangan_biaya' => $json['keterangan_biaya']
            ];

            if ($this->bookingModel->update($id, $updateData)) {
                // Prepare WhatsApp message
                $totalAwal = $booking['total_harga'];
                $biayaTambahan = $json['biaya_tambahan'];
                $totalBaru = $totalAwal + $biayaTambahan;
                $keterangan = $json['keterangan_biaya'];
                $whatsapp = $json['whatsapp'];
                
                // Format WhatsApp message
                $message = "🔔 *Notifikasi Biaya Tambahan*\n\n";
                $message .= "Halo, untuk booking sepatu Anda:\n\n";
                $message .= "📋 *ID Booking:* BKG" . str_pad($id, 3, '0', STR_PAD_LEFT) . "\n";
                $message .= "💰 *Total Awal:* Rp " . number_format($totalAwal, 0, ',', '.') . "\n";
                $message .= "➕ *Biaya Tambahan:* Rp " . number_format($biayaTambahan, 0, ',', '.') . "\n";
                $message .= "💳 *Total Baru:* Rp " . number_format($totalBaru, 0, ',', '.') . "\n\n";
                $message .= "📝 *Alasan:* " . $keterangan . "\n\n";
                $message .= "Terima kasih atas pengertiannya! 🙏";
                
                // URL encode the message for WhatsApp
                $encodedMessage = urlencode($message);
                $waUrl = "https://wa.me/" . $whatsapp . "?text=" . $encodedMessage;

                return $this->respond([
                    'status' => 'success',
                    'message' => 'Biaya tambahan berhasil ditambahkan',
                    'data' => [
                        'whatsapp_url' => $waUrl,
                        'total_baru' => $totalBaru
                    ]
                ], 200);
            }

            return $this->fail([
                'status' => 'error',
                'message' => 'Gagal menambahkan biaya tambahan'
            ], 500);

        } catch (\Exception $e) {
            log_message('error', 'Add biaya tambahan error: ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========================================
    // CUSTOMERS MANAGEMENT
    // ========================================

    /**
     * GET ALL CUSTOMERS - API
     * Method: GET
     * URL: /api/admin/customers
     */
    public function getAllCustomers()
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $customers = $this->userModel->where('role', 'customer')->findAll();

        return $this->respond([
            'status' => 'success',
            'data' => $customers
        ], 200);
    }

    /**
     * CREATE CUSTOMER - API
     * Method: POST
     * URL: /api/admin/customers
     */
    public function createCustomer()
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        // Get JSON input
        $json = $this->request->getJSON(true);
        
        if (!$json) {
            $rawInput = file_get_contents('php://input');
            $json = json_decode($rawInput, true);   
        }
        
        if (!$json) {
            $json = $this->request->getRawInput();
        }

        // Validasi input
        $required = ['nama', 'email', 'no_hp', 'password'];
        foreach ($required as $field) {
            if (empty($json[$field])) {
                return $this->fail([
                    'status' => 'error',
                    'message' => ucfirst($field) . ' harus diisi'
                ], 400);
            }
        }

        // Validasi email format
        if (!filter_var($json['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Format email tidak valid'
            ], 400);
        }

        // Validasi password minimal 6 karakter
        if (strlen($json['password']) < 6) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Password minimal 6 karakter'
            ], 400);
        }

        // Cek email sudah ada atau belum
        $existingUser = $this->userModel->where('email', $json['email'])->first();
        if ($existingUser) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Email sudah terdaftar'
            ], 400);
        }

        $data = [
            'nama'     => $json['nama'],
            'email'    => $json['email'],
            'no_hp'    => $json['no_hp'],
            'password' => password_hash($json['password'], PASSWORD_DEFAULT),
            'role'     => 'customer'
        ];

        if ($this->userModel->insert($data)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Customer berhasil ditambahkan'
            ], 201);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal menambahkan customer'
        ], 500);
    }

    /**
     * UPDATE CUSTOMER - API
     * Method: PUT
     * URL: /api/admin/customers/{id}
     */
    public function updateCustomer($id)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $user = $this->userModel->find($id);
        if (!$user || $user['role'] !== 'customer') {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Customer tidak ditemukan'
            ]);
        }

        // Get JSON input
        $json = $this->request->getJSON(true);
        
        if (!$json) {
            $rawInput = file_get_contents('php://input');
            $json = json_decode($rawInput, true);
        }
        
        if (!$json) {
            $json = $this->request->getRawInput();
        }

        $data = [
            'nama'  => $json['nama'] ?? $user['nama'],
            'email' => $json['email'] ?? $user['email'],
            'no_hp' => $json['no_hp'] ?? $user['no_hp']
        ];

        // Update password jika disediakan
        if (isset($json['password']) && !empty($json['password'])) {
            $data['password'] = password_hash($json['password'], PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $data)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Customer berhasil diupdate'
            ], 200);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal mengupdate customer'
        ], 500);
    }

    /**
     * DELETE CUSTOMER - API
     * Method: DELETE
     * URL: /api/admin/customers/{id}
     */
    public function deleteCustomer($id)
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $user = $this->userModel->find($id);
        if (!$user || $user['role'] !== 'customer') {
            return $this->failNotFound([
                'status' => 'error',
                'message' => 'Customer tidak ditemukan'
            ]);
        }

        // Cek apakah customer punya booking
        $bookings = $this->bookingModel->where('user_id', $id)->findAll();
        if (count($bookings) > 0) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Tidak dapat menghapus customer yang memiliki riwayat booking. Total booking: ' . count($bookings)
            ], 400);
        }

        if ($this->userModel->delete($id)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Customer berhasil dihapus'
            ], 200);
        }

        return $this->fail([
            'status' => 'error',
            'message' => 'Gagal menghapus customer'
        ], 500);
    }

    // ========================================
    // LAPORAN
    // ========================================

    /**
     * GET LAPORAN - API
     * Method: GET
     * URL: /api/admin/laporan
     * Query params: start_date, end_date (optional)
     */
    public function getLaporan()
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;

        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $laporan = $this->bookingModel->getLaporan($startDate, $endDate);

        $response = [
            'status' => 'success',
            'message' => 'Laporan berhasil diambil',
            'periode' => [
                'start_date' => $startDate ?? 'Semua',
                'end_date' => $endDate ?? 'Semua'
            ],
            'data' => [
                'total_booking' => (int)$laporan['total_booking'],
                'total_pendapatan' => 'Rp ' . number_format($laporan['total_pendapatan'], 0, ',', '.'),
                'total_pendapatan_raw' => (float)$laporan['total_pendapatan'],
                'detail_status' => [
                    'selesai' => (int)$laporan['total_selesai'],
                    'proses' => (int)$laporan['total_proses'],
                    'menunggu' => (int)$laporan['total_menunggu']
                ]
            ]
        ];

        return $this->respond($response, 200);
    }

    // ========================================
    // DASHBOARD VIEW (NON-API)
    // ========================================

    public function dashboardView()
    {
        // Cek apakah user sudah login dan merupakan admin
        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai admin');
        }

        // Ambil semua booking dengan detail user dan service dari database
        $allBookings = $this->bookingModel->getAllBookingsWithDetails();
        
        // Hitung statistik
        $totalBookings = count($allBookings);
        $totalProses = 0;
        $totalSelesai = 0;
        $totalMenunggu = 0;
        $totalPendapatan = 0;
        
        foreach ($allBookings as $booking) {
            if ($booking['status'] == 'Proses') {
                $totalProses++;
            } elseif ($booking['status'] == 'Selesai') {
                $totalSelesai++;
                $totalPendapatan += $booking['total_harga'];
            } elseif ($booking['status'] == 'Menunggu Konfirmasi') {
                $totalMenunggu++;
            }
        }
        
        // Format data untuk view
        $formattedBookings = [];
        foreach ($allBookings as $booking) {
            $formattedBookings[] = [
                'id' => 'BKG' . str_pad($booking['id'], 3, '0', STR_PAD_LEFT),
                'booking_id' => $booking['id'], // ID asli untuk API
                'customer' => $booking['nama'],
                'whatsapp' => $booking['no_hp'],
                'tanggal_masuk' => date('d M Y', strtotime($booking['tanggal_masuk'])),
                'layanan' => $booking['nama_layanan'],
                'jumlah' => $booking['jumlah_sepatu'],
                'total' => $booking['total_harga'],
                'status' => $booking['status'],
                'catatan' => $booking['catatan'] ?? ''
            ];
        }
        
        $data = [
            'title' => 'Dashboard Admin - SYH Cleaning',
            'bookings' => $formattedBookings,
            'stats' => [
                'total' => $totalBookings,
                'proses' => $totalProses,
                'selesai' => $totalSelesai,
                'menunggu' => $totalMenunggu,
                'pendapatan' => $totalPendapatan
            ]
        ];
        
        return view('admin/dashboard', $data);
    }

    /**
     * LAYANAN VIEW
     * URL: /admin/layanan
     */
    public function layananView()
    {
        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai admin');
        }

        $allServices = $this->serviceModel->findAll();
        
        $data = [
            'title' => 'Kelola Layanan - SYH Cleaning',
            'services' => $allServices
        ];
        
        return view('admin/layanan', $data);
    }

    /**
     * BOOKING VIEW
     * URL: /admin/booking
     */
    public function bookingView()
    {
        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai admin');
        }

        $allBookings = $this->bookingModel->getAllBookingsWithDetails();
        
        $formattedBookings = [];
        foreach ($allBookings as $booking) {
            $formattedBookings[] = [
                'id' => 'BKG' . str_pad($booking['id'], 3, '0', STR_PAD_LEFT),
                'booking_id' => $booking['id'],
                'customer' => $booking['nama'],
                'whatsapp' => $booking['no_hp'],
                'email' => $booking['email'],
                'tanggal_masuk' => date('d M Y', strtotime($booking['tanggal_masuk'])),
                'layanan' => $booking['nama_layanan'],
                'jumlah' => $booking['jumlah_sepatu'],
                'total' => $booking['total_harga'],
                'status' => $booking['status'],
                'catatan' => $booking['catatan'] ?? '',
                'foto_sepatu' => $booking['foto_sepatu'] ?? null,
                'biaya_tambahan' => $booking['biaya_tambahan'] ?? 0,
                'keterangan_biaya' => $booking['keterangan_biaya'] ?? ''
            ];
        }
        
        $data = [
            'title' => 'Kelola Booking - SYH Cleaning',
            'bookings' => $formattedBookings
        ];
        
        return view('admin/booking', $data);
    }

    /**
     * CUSTOMERS VIEW
     * URL: /admin/customers
     */
    public function customersView()
    {
        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai admin');
        }

        $customers = $this->userModel->where('role', 'customer')->findAll();
        
        // Get booking count for each customer
        foreach ($customers as &$customer) {
            $bookings = $this->bookingModel->where('user_id', $customer['id'])->findAll();
            $customer['total_bookings'] = count($bookings);
            $customer['total_spent'] = array_sum(array_column($bookings, 'total_harga'));
        }
        
        $data = [
            'title' => 'Kelola Customers - SYH Cleaning',
            'customers' => $customers
        ];
        
        return view('admin/customers', $data);
    }

    /**
     * LAPORAN VIEW
     * URL: /admin/laporan
     */
    public function laporanView()
    {
        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai admin');
        }

        // Get laporan data
        $laporan = $this->bookingModel->getLaporan();
        
        // Get all bookings untuk detail
        $allBookings = $this->bookingModel->getAllBookingsWithDetails();
        
        // Get customers
        $customers = $this->userModel->where('role', 'customer')->findAll();
        
        $data = [
            'title' => 'Laporan - SYH Cleaning',
            'laporan' => $laporan,
            'bookings' => $allBookings,
            'total_customers' => count($customers)
        ];
        
        return view('admin/laporan', $data);
    }
    
    public function profileView()
    {
        if (!$this->session->get('isLoggedIn') || $this->session->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Silakan login sebagai admin');
        }
        
        $data = [
            'title' => 'Profil Admin - SYH Cleaning',
            'admin' => [
                'nama' => $this->session->get('nama'),
                'email' => $this->session->get('email'),
                'no_hp' => $this->session->get('no_hp')
            ]
        ];
        
        return view('admin/profile', $data);
    }
    
    public function updateProfile()
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;
        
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
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Semua field harus diisi'
                ], 400);
            }
            
            if ($this->userModel->update($userId, $data)) {
                $this->session->set([
                    'nama' => $data['nama'],
                    'email' => $data['email'],
                    'no_hp' => $data['no_hp']
                ]);
                
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Profil berhasil diupdate'
                ]);
            }
            
            return $this->fail([
                'status' => 'error',
                'message' => 'Gagal update profil'
            ], 500);
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function changePassword()
    {
        $check = $this->checkAdmin();
        if ($check !== true) return $check;
        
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
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Semua field harus diisi'
                ], 400);
            }
            
            if ($newPassword !== $confirmPassword) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Password baru dan konfirmasi tidak cocok'
                ], 400);
            }
            
            if (strlen($newPassword) < 6) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Password minimal 6 karakter'
                ], 400);
            }
            
            $user = $this->userModel->find($userId);
            
            if (!password_verify($oldPassword, $user['password'])) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Password lama tidak sesuai'
                ], 400);
            }
            
            if ($this->userModel->update($userId, ['password' => $newPassword])) {
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Password berhasil diubah'
                ]);
            }
            
            return $this->fail([
                'status' => 'error',
                'message' => 'Gagal ubah password'
            ], 500);
        } catch (\Exception $e) {
            return $this->fail([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
