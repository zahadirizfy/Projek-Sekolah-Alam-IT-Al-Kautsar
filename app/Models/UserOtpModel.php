<?php

namespace App\Models;

use CodeIgniter\Model;

class UserOtpModel extends Model
{
    protected $table = 'user_otp';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'otp_code', 'status', 'expire_at', 'created_at'];
    protected $returnType = 'array';

    /**
     * Buat OTP baru untuk user/admin
     *
     * @param int $userId
     * @param int|string $otp
     * @param int $expireMinutes
     * @return int|bool
     */
    public function createOtp($userId, $otp, $expireMinutes = 10)
    {
        return $this->insert([
            'user_id'    => $userId,
            'otp_code'   => $otp,
            'status'     => 'unused',
            'expire_at'  => date('Y-m-d H:i:s', strtotime("+$expireMinutes minutes")),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Verifikasi OTP
     * Mengembalikan data OTP jika valid, atau null jika salah/kadaluarsa
     *
     * @param int $userId
     * @param int|string $otp
     * @return array|null
     */
    public function verifyOtp($userId, $otp)
    {
        return $this->where([
            'user_id'  => $userId,
            'otp_code' => $otp,
            'status'   => 'unused'
        ])->where('expire_at >=', date('Y-m-d H:i:s'))
          ->first();
    }

    /**
     * Tandai OTP sudah dipakai
     *
     * @param int $id
     * @return bool
     */
    public function markUsed($id)
    {
        return $this->update($id, ['status' => 'used']);
    }

    /**
     * Hapus OTP kadaluarsa (opsional, bisa dijalankan cron job)
     */
    public function deleteExpired()
    {
        return $this->where('expire_at <', date('Y-m-d H:i:s'))->delete();
    }
}
