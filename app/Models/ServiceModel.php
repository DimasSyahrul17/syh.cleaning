<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table            = 'services';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_layanan', 'deskripsi', 'harga', 'estimasi_hari'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama_layanan'  => 'required|min_length[3]|max_length[100]',
        'harga'         => 'required|decimal|greater_than[0]',
        'estimasi_hari' => 'required|integer|greater_than[0]'
    ];

    protected $validationMessages = [
        'nama_layanan' => [
            'required' => 'Nama layanan harus diisi',
            'min_length' => 'Nama layanan minimal 3 karakter'
        ],
        'harga' => [
            'required' => 'Harga harus diisi',
            'decimal' => 'Harga harus berupa angka',
            'greater_than' => 'Harga harus lebih dari 0'
        ],
        'estimasi_hari' => [
            'required' => 'Estimasi hari harus diisi',
            'integer' => 'Estimasi hari harus berupa angka',
            'greater_than' => 'Estimasi minimal 1 hari'
        ]
    ];

    /**
     * Get all active services
     */
    public function getAllServices()
    {
        return $this->orderBy('nama_layanan', 'ASC')->findAll();
    }

    /**
     * Get service by ID
     */
    public function getServiceById($id)
    {
        return $this->find($id);
    }

    /**
     * Format harga ke Rupiah
     */
    public function formatHarga($harga)
    {
        return 'Rp ' . number_format($harga, 0, ',', '.');
    }
}
