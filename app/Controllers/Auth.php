<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;

class Auth extends BaseController
{
    use ResponseTrait;

    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
    }

    /**
     * REGISTER CUSTOMER - API
     * Method: POST
     * URL: /api/auth/register
     */
    public function register()
    {
        try {
            // Get JSON input - try multiple methods
            $json = $this->request->getJSON(true);
            
            if (!$json) {
                // Fallback: try to parse raw input
                $rawInput = file_get_contents('php://input');
                $json = json_decode($rawInput, true);
            }
            
            if (!$json) {
                // Last resort: try POST data
                $json = $this->request->getPost();
            }
            
            if (!$json || empty($json)) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Invalid JSON data or empty request'
                ], 400);
            }
            
            // Log input for debugging
            log_message('info', 'Register attempt: ' . json_encode($json));
            
            // Validasi input
            $validation = \Config\Services::validation();
            
            $validation->setRules([
                'nama'     => 'required|min_length[3]',
                'email'    => 'required|valid_email|is_unique[users.email]',
                'no_hp'    => 'required|numeric|min_length[10]|is_unique[users.no_hp]',
                'password' => 'required|min_length[6]',
                'password_confirm' => 'required|matches[password]'
            ]);

            if (!$validation->run($json)) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validation->getErrors()
                ], 400);
            }

            // Insert user baru
            $data = [
                'nama'     => $json['nama'],
                'email'    => $json['email'],
                'no_hp'    => $json['no_hp'],
                'password' => $json['password'],
                'role'     => 'customer'
            ];

            if ($this->userModel->insert($data)) {
                return $this->respondCreated([
                    'status' => 'success',
                    'message' => 'Registrasi berhasil! Silakan login.',
                    'data' => [
                        'nama' => $data['nama'],
                        'email' => $data['email'],
                        'no_hp' => $data['no_hp']
                    ]
                ]);
            }

            return $this->fail([
                'status' => 'error',
                'message' => 'Registrasi gagal. Silakan coba lagi.'
            ], 500);
            
        } catch (\Exception $e) {
            log_message('error', 'Register error: ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * LOGIN (ADMIN & CUSTOMER) - API
     * Method: POST
     * URL: /api/auth/login
     * Login dengan Email atau Nomor HP
     */
    public function login()
    {
        try {
            // Debug: Log content type and raw input
            log_message('info', 'Content-Type: ' . $this->request->getHeaderLine('Content-Type'));
            log_message('info', 'Raw Input: ' . file_get_contents('php://input'));
            
            // Get JSON input - try multiple methods
            $json = $this->request->getJSON(true);
            
            if (!$json) {
                // Fallback: try to parse raw input
                $rawInput = file_get_contents('php://input');
                $json = json_decode($rawInput, true);
            }
            
            if (!$json) {
                // Last resort: try POST data
                $json = $this->request->getPost();
            }
            
            if (!$json || empty($json)) {
                log_message('error', 'Login - No JSON data received');
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Invalid JSON data or empty request'
                ], 400);
            }
            
            // Log login attempt
            log_message('info', 'Login attempt: ' . ($json['identifier'] ?? 'no identifier'));
            
            $validation = \Config\Services::validation();
            
            $validation->setRules([
                'identifier' => 'required',
                'password'   => 'required'
            ]);

            if (!$validation->run($json)) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Email/No HP dan Password harus diisi',
                    'errors' => $validation->getErrors()
                ], 400);
            }

            $identifier = $json['identifier'];
            $password = $json['password'];

            // Login dengan model
            $user = $this->userModel->loginByEmailOrPhone($identifier, $password);

            if (!$user) {
                log_message('info', 'Login failed for: ' . $identifier);
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Email/No HP atau Password salah'
                ], 401);
            }

            // Start session jika belum aktif
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            // DESTROY session lama untuk mencegah session mixing
            $this->session->destroy();
            
            // Start session baru
            session_start();
            
            // Regenerate session ID untuk keamanan
            session_regenerate_id(true);
            
            // Set session baru
            $sessionData = [
                'user_id'   => $user['id'],
                'nama'      => $user['nama'],
                'email'     => $user['email'],
                'no_hp'     => $user['no_hp'],
                'role'      => $user['role'],
                'isLoggedIn' => true
            ];

            $this->session->set($sessionData);
            
            log_message('info', 'Login success - User ID: ' . $user['id'] . ', Name: ' . $user['nama'] . ', Email: ' . $user['email'] . ' (Role: ' . $user['role'] . ')');

            return $this->respond([
                'status' => 'success',
                'message' => 'Login berhasil',
                'data' => [
                    'user' => $user,
                    'role' => $user['role']
                ]
            ], 200);
            
        } catch (\Exception $e) {
            log_message('error', 'Login error: ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * LOGOUT - API
     * Method: POST
     * URL: /api/auth/logout
     */
    public function logout()
    {
        $this->session->destroy();

        return $this->respond([
            'status' => 'success',
            'message' => 'Logout berhasil'
        ], 200);
    }

    /**
     * CHECK AUTH STATUS - API
     * Method: GET
     * URL: /api/auth/me
     */
    public function me()
    {
        if (!$this->session->get('isLoggedIn')) {
            return $this->fail([
                'status' => 'error',
                'message' => 'Anda belum login'
            ], 401);
        }

        return $this->respond([
            'status' => 'success',
            'data' => [
                'user_id' => $this->session->get('user_id'),
                'nama'    => $this->session->get('nama'),
                'email'   => $this->session->get('email'),
                'no_hp'   => $this->session->get('no_hp'),
                'role'    => $this->session->get('role')
            ]
        ], 200);
    }

    // ========================================
    // METHODS UNTUK RENDER VIEW (NON-API)
    // ========================================

    public function registerView()
    {
        $data['title'] = 'Register - SYH Cleaning';
        return view('auth/register', $data);
    }

    public function loginView()
    {
        $data['title'] = 'Login - SYH Cleaning';
        return view('auth/login', $data);
    }

    /**
     * LOGOUT VIEW - Destroy session and redirect to login
     * Route: GET /logout
     */
    public function logoutView()
    {
        $this->session->destroy();
        return redirect()->to('/login')->with('success', 'Anda berhasil logout');
    }

    /**
     * FORGOT PASSWORD VIEW - Form untuk input email
     * Route: GET /forgot-password
     */
    public function forgotPasswordView()
    {
        $data['title'] = 'Lupa Password - SYH Cleaning';
        return view('auth/forgot_password', $data);
    }

    /**
     * FORGOT PASSWORD - Kirim email reset password
     * Route: POST /api/auth/forgot-password
     */
    public function forgotPassword()
    {
        try {
            $json = $this->request->getJSON(true);
            
            if (!$json) {
                $json = $this->request->getPost();
            }
            
            if (!$json || empty($json)) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Data tidak valid'
                ], 400);
            }

            // Validasi email
            $validation = \Config\Services::validation();
            $validation->setRules([
                'email' => 'required|valid_email'
            ]);

            if (!$validation->run($json)) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Email tidak valid',
                    'errors' => $validation->getErrors()
                ], 400);
            }

            $email = $json['email'];

            // Cek apakah email terdaftar
            $user = $this->userModel->getUserByEmail($email);
            if (!$user) {
                // Untuk keamanan, tetap return success meskipun email tidak ditemukan
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Jika email terdaftar, kami akan mengirimkan link reset password'
                ], 200);
            }

            // Generate token
            $token = $this->userModel->createPasswordResetToken($email);
            
            if (!$token) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Gagal membuat token reset password'
                ], 500);
            }

            // Kirim email
            $resetLink = base_url("reset-password?token=" . $token);
            
            $emailService = \Config\Services::email();
            
            $emailService->setFrom('noreply@syhcleaning.com', 'SYH Cleaning');
            $emailService->setTo($email);
            $emailService->setSubject('Reset Password - SYH Cleaning');
            
            $message = "Halo " . $user['nama'] . ",\n\n";
            $message .= "Kami menerima permintaan untuk reset password akun Anda.\n\n";
            $message .= "Klik link berikut untuk reset password Anda:\n";
            $message .= $resetLink . "\n\n";
            $message .= "Link ini akan kadaluarsa dalam 1 jam.\n\n";
            $message .= "Jika Anda tidak meminta reset password, abaikan email ini.\n\n";
            $message .= "Terima kasih,\n";
            $message .= "Tim SYH Cleaning";
            
            $emailService->setMessage($message);

            if ($emailService->send()) {
                log_message('info', 'Password reset email sent to: ' . $email);
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Link reset password telah dikirim ke email Anda'
                ], 200);
            } else {
                log_message('error', 'Failed to send password reset email to: ' . $email);
                log_message('error', $emailService->printDebugger(['headers']));
                
                // Untuk development, tampilkan link langsung
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Email belum dikonfigurasi. Gunakan link berikut untuk reset password',
                    'reset_link' => $resetLink
                ], 200);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Forgot password error: ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * RESET PASSWORD VIEW - Form untuk input password baru
     * Route: GET /reset-password
     */
    public function resetPasswordView()
    {
        $token = $this->request->getGet('token');
        
        if (!$token) {
            return redirect()->to('/login')->with('error', 'Token tidak valid');
        }

        // Verify token
        $email = $this->userModel->verifyResetToken($token);
        
        if (!$email) {
            return redirect()->to('/login')->with('error', 'Token tidak valid atau sudah kadaluarsa');
        }

        $data['title'] = 'Reset Password - SYH Cleaning';
        $data['token'] = $token;
        $data['email'] = $email;
        
        return view('auth/reset_password', $data);
    }

    /**
     * RESET PASSWORD - Update password baru
     * Route: POST /api/auth/reset-password
     */
    public function resetPassword()
    {
        try {
            $json = $this->request->getJSON(true);
            
            if (!$json) {
                $json = $this->request->getPost();
            }
            
            if (!$json || empty($json)) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Data tidak valid'
                ], 400);
            }

            // Validasi input
            $validation = \Config\Services::validation();
            $validation->setRules([
                'token' => 'required',
                'password' => 'required|min_length[6]',
                'password_confirm' => 'required|matches[password]'
            ]);

            if (!$validation->run($json)) {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Validasi gagal',
                    'errors' => $validation->getErrors()
                ], 400);
            }

            $token = $json['token'];
            $password = $json['password'];

            // Reset password
            if ($this->userModel->resetPasswordWithToken($token, $password)) {
                return $this->respond([
                    'status' => 'success',
                    'message' => 'Password berhasil direset. Silakan login dengan password baru'
                ], 200);
            } else {
                return $this->fail([
                    'status' => 'error',
                    'message' => 'Token tidak valid atau sudah kadaluarsa'
                ], 400);
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Reset password error: ' . $e->getMessage());
            return $this->fail([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
