<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'service_id', 'jumlah_sepatu', 'tanggal_masuk', 'deadline_hari', 'catatan', 'foto_sepatu', 'foto_selesai', 'status', 'total_harga', 'biaya_express', 'biaya_tambahan', 'keterangan_biaya', 'alasan_reject', 'pickup_method', 'pickup_date', 'pickup_time', 'alamat_antar'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'user_id'       => 'required|integer',
        'service_id'    => 'required|integer',
        'jumlah_sepatu' => 'required|integer|greater_than[0]',
        'tanggal_masuk' => 'required|valid_date',
        'deadline_hari' => 'required|integer|in_list[1,2,3]',
        'total_harga'   => 'required|decimal|greater_than[0]'
    ];

    protected $validationMessages = [
        'user_id' => [
            'required' => 'User ID harus diisi'
        ],
        'service_id' => [
            'required' => 'Layanan harus dipilih'
        ],
        'jumlah_sepatu' => [
            'required' => 'Jumlah sepatu harus diisi',
            'greater_than' => 'Jumlah sepatu minimal 1'
        ],
        'tanggal_masuk' => [
            'required' => 'Tanggal masuk harus diisi',
            'valid_date' => 'Format tanggal tidak valid'
        ]
    ];

    /**
     * Get booking detail dengan join
     */
    public function getBookingDetail($id)
    {
        return $this->select('bookings.*, users.nama as nama_customer, users.email, users.no_hp, 
                             services.nama_layanan, services.harga as harga_satuan, services.estimasi_hari')
                    ->join('users', 'users.id = bookings.user_id')
                    ->join('services', 'services.id = bookings.service_id')
                    ->where('bookings.id', $id)
                    ->first();
    }

    /**
     * Get all bookings dengan detail (untuk admin dashboard)
     */
    public function getAllBookingsWithDetails()
    {
        return $this->select('bookings.*, 
                             users.nama, users.email, users.no_hp, 
                             services.nama_layanan, services.harga as harga_satuan')
                    ->join('users', 'users.id = bookings.user_id')
                    ->join('services', 'services.id = bookings.service_id')
                    ->orderBy('bookings.created_at', 'DESC')
                    ->findAll();
    }
    
    /**
     * Alias untuk backward compatibility
     */
    public function getAllBookingsWithDetail()
    {
        return $this->getAllBookingsWithDetails();
    }

    /**
     * Get bookings by user ID (untuk customer)
     */
    public function getBookingsByUser($userId)
    {
        return $this->select('bookings.*, services.nama_layanan, services.harga as harga_satuan, services.estimasi_hari')
                    ->join('services', 'services.id = bookings.service_id')
                    ->where('bookings.user_id', $userId)
                    ->orderBy('bookings.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get bookings by status
     */
    public function getBookingsByStatus($status)
    {
        return $this->select('bookings.*, users.nama as nama_customer, users.no_hp, 
                             services.nama_layanan')
                    ->join('users', 'users.id = bookings.user_id')
                    ->join('services', 'services.id = bookings.service_id')
                    ->where('bookings.status', $status)
                    ->orderBy('bookings.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Update status booking
     */
    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }

    /**
     * Get laporan (untuk admin)
     */
    public function getLaporan($startDate = null, $endDate = null)
    {
        $builder = $this->builder();
        $builder->select('
            COUNT(*) as total_booking,
            SUM(total_harga) as total_pendapatan,
            SUM(CASE WHEN status = "Selesai" THEN 1 ELSE 0 END) as total_selesai,
            SUM(CASE WHEN status = "Proses" THEN 1 ELSE 0 END) as total_proses,
            SUM(CASE WHEN status = "Menunggu Konfirmasi" THEN 1 ELSE 0 END) as total_menunggu
        ');

        if ($startDate && $endDate) {
            $builder->where('tanggal_masuk >=', $startDate);
            $builder->where('tanggal_masuk <=', $endDate);
        }

        return $builder->get()->getRowArray();
    }

    /**
     * Calculate total harga
     */
    public function calculateTotal($hargaSatuan, $jumlahSepatu)
    {
        return $hargaSatuan * $jumlahSepatu;
    }
}
