<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama', 'email', 'no_hp', 'password', 'role'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'nama'     => 'required|min_length[3]|max_length[100]',
        'email'    => 'required|valid_email',
        'no_hp'    => 'required|numeric|min_length[10]|max_length[15]',
        'password' => 'required|min_length[6]',
        'role'     => 'required|in_list[admin,customer]'
    ];

    protected $validationMessages = [
        'nama' => [
            'required' => 'Nama harus diisi',
            'min_length' => 'Nama minimal 3 karakter'
        ],
        'email' => [
            'required' => 'Email harus diisi',
            'valid_email' => 'Email tidak valid'
        ],
        'no_hp' => [
            'required' => 'Nomor HP harus diisi',
            'numeric' => 'Nomor HP harus berupa angka',
            'min_length' => 'Nomor HP minimal 10 digit'
        ],
        'password' => [
            'required' => 'Password harus diisi',
            'min_length' => 'Password minimal 6 karakter'
        ]
    ];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Hash password sebelum insert/update
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Login dengan email atau nomor HP
     */
    public function loginByEmailOrPhone(string $identifier, string $password)
    {
        // Cek apakah identifier adalah email atau nomor HP
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = $this->where('email', $identifier)->first();
        } else {
            $user = $this->where('no_hp', $identifier)->first();
        }

        if (!$user) {
            return false;
        }

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Hapus password dari response
            unset($user['password']);
            return $user;
        }

        return false;
    }

    /**
     * Get user by ID tanpa password
     */
    public function getUserById($id)
    {
        $user = $this->find($id);
        if ($user) {
            unset($user['password']);
        }
        return $user;
    }

    /**
     * Get all customers
     */
    public function getCustomers()
    {
        return $this->where('role', 'customer')
                    ->select('id, nama, email, no_hp, created_at')
                    ->findAll();
    }

    /**
     * Create password reset token
     */
    public function createPasswordResetToken(string $email)
    {
        // Cek apakah user dengan email ini ada
        $user = $this->where('email', $email)->first();
        if (!$user) {
            return false;
        }

        // Generate random token
        $token = bin2hex(random_bytes(32));
        
        // Simpan ke database
        $db = \Config\Database::connect();
        
        // Hapus token lama untuk email ini
        $db->table('password_resets')
            ->where('email', $email)
            ->delete();
        
        // Insert token baru
        $data = [
            'email' => $email,
            'token' => $token,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $db->table('password_resets')->insert($data);
        
        return $token;
    }

    /**
     * Verify password reset token
     */
    public function verifyResetToken(string $token)
    {
        $db = \Config\Database::connect();
        
        $reset = $db->table('password_resets')
            ->where('token', $token)
            ->get()
            ->getRowArray();
        
        if (!$reset) {
            return false;
        }
        
        // Cek apakah token sudah kadaluarsa (1 jam)
        $created = strtotime($reset['created_at']);
        $now = time();
        $diff = ($now - $created) / 3600; // dalam jam
        
        if ($diff > 1) {
            // Token sudah kadaluarsa, hapus dari database
            $db->table('password_resets')
                ->where('token', $token)
                ->delete();
            return false;
        }
        
        return $reset['email'];
    }

    /**
     * Reset password dengan token
     */
    public function resetPasswordWithToken(string $token, string $newPassword)
    {
        // Verify token
        $email = $this->verifyResetToken($token);
        
        if (!$email) {
            return false;
        }
        
        // Update password
        $user = $this->where('email', $email)->first();
        if (!$user) {
            return false;
        }
        
        // Update password dengan hash
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->update($user['id'], ['password' => $hashedPassword]);
        
        // Hapus token setelah berhasil digunakan
        $db = \Config\Database::connect();
        $db->table('password_resets')
            ->where('token', $token)
            ->delete();
        
        return true;
    }

    /**
     * Get user by email
     */
    public function getUserByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }
}
