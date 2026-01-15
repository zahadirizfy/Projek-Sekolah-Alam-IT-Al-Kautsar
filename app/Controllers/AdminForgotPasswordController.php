<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserOtpModel;

class AdminForgotPasswordController extends BaseController
{
    protected $userModel;
    protected $otpModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->otpModel  = new UserOtpModel();
        helper(['form', 'url']);
    }

    /**
     * Form input email untuk lupa password
     */
    public function index()
    {
        return view('auth/forgot_password');
    }

    /**
     * Kirim OTP ke email admin
     */
    public function sendOtp()
    {
        $email = $this->request->getPost('email');
        $user  = $this->userModel->findAdminByEmail($email);

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan atau bukan admin.');
        }

        // Generate OTP 6 digit secara aman
        $otp = random_int(100000, 999999);

        // Simpan OTP
        $this->otpModel->createOtp($user['id'], $otp);

        // Kirim email OTP
        $emailService = \Config\Services::email();
        $emailService->setFrom('zrizfy@gmail.com', 'Admin Sekolah');
        $emailService->setTo($user['email']);
        $emailService->setSubject('OTP Reset Password Admin');
        $emailService->setMessage("<p>Kode OTP Anda: <strong>$otp</strong></p><p>Berlaku 10 menit.</p>");
        $emailService->setMailType('html');

        if (!$emailService->send()) {
            log_message('error', $emailService->printDebugger(['headers', 'subject', 'body']));
            return redirect()->back()->with('error', 'Gagal mengirim OTP. Silakan coba lagi.');
        }

        return redirect()->to('/admin/verify-otp?user_id=' . $user['id'])
                         ->with('success', 'OTP telah dikirim ke email Anda.');
    }

    /**
     * Form verifikasi OTP
     */
    public function verifyOtpForm()
    {
        $userId = $this->request->getGet('user_id');
        $user   = $this->userModel->find($userId);

        if (!$user || $user['role'] !== 'admin') {
            return redirect()->to('/admin/login')->with('error', 'Akses ditolak.');
        }

        return view('auth/verify_otp', ['userId' => $userId]);
    }

    /**
     * Cek OTP
     */
    public function checkOtp()
    {
        $userId = $this->request->getPost('user_id');
        $otp    = $this->request->getPost('otp');

        $user = $this->userModel->find($userId);
        if (!$user || $user['role'] !== 'admin') {
            return redirect()->to('/admin/login')->with('error', 'Akses ditolak.');
        }

        $otpData = $this->otpModel->verifyOtp($userId, $otp);
        if ($otpData) {
            $this->otpModel->markUsed($otpData['id']);
            return redirect()->to('/admin/reset-password?user_id=' . $userId)
                             ->with('success', 'OTP berhasil diverifikasi.');
        }

        return redirect()->back()->with('error', 'OTP salah atau kadaluarsa.');
    }

    /**
     * Form reset password
     */
    public function resetPasswordForm()
    {
        $userId = $this->request->getGet('user_id');
        $user   = $this->userModel->find($userId);

        if (!$user || $user['role'] !== 'admin') {
            return redirect()->to('/admin/login')->with('error', 'Akses ditolak.');
        }

        return view('auth/reset_password', ['userId' => $userId]);
    }

    /**
     * Simpan password baru
     */
    public function saveNewPassword()
    {
        $userId   = $this->request->getPost('user_id');
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('password_confirm');

        $user = $this->userModel->find($userId);
        if (!$user || $user['role'] !== 'admin') {
            return redirect()->to('/admin/login')->with('error', 'Akses ditolak.');
        }

        if ($password !== $confirm) {
            return redirect()->back()->with('error', 'Password tidak sama.');
        }

        if (strlen($password) < 8) { // Validasi tambahan
            return redirect()->back()->with('error', 'Password minimal 8 karakter.');
        }

        // Simpan password hashed
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $this->userModel->updatePassword($userId, $hashedPassword);

        return redirect()->to('/admin/login')->with('success', 'Password berhasil direset.');
    }
}
