<?php

namespace App\Controllers;

use App\Models\UsersModel;
use CodeIgniter\Controller;

class ForgotPasswordController extends Controller
{
    public function index()
    {
        return view('auth/forgot_password');
    }

    public function sendResetLink()
    {
        $email = trim((string) $this->request->getPost('email'));

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Masukkan alamat email yang valid.');
        }

        $usersModel = new UsersModel();
        $user = $usersModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email tidak terdaftar.');
        }

        $emailConfig = config('Email');
        if ($emailConfig->fromEmail === '' || $emailConfig->SMTPUser === '' || $emailConfig->SMTPPass === '') {
            return redirect()->back()->withInput()->with('error', 'Konfigurasi Gmail SMTP belum lengkap. Periksa pengaturan email di file .env.');
        }

        $resetToken = bin2hex(random_bytes(32));
        $resetUrl = site_url("reset_password/{$resetToken}");

        if (!$usersModel->update($user['id'], ['reset_token' => $resetToken])) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat tautan reset password.');
        }

        try {
            $mailer = service('email');
            $mailer->setFrom($emailConfig->fromEmail, $emailConfig->fromName ?: 'Presma UBSI');
            $mailer->setTo($email);
            $mailer->setSubject('Reset Password - Presma UBSI');
            $mailer->setMessage(
                'Klik tautan berikut untuk mengatur ulang password Anda:<br><br>'
                . '<a href="' . esc($resetUrl) . '">Atur Ulang Password</a>'
            );

            if ($mailer->send()) {
                return redirect()->to('/login')->with('success', 'Tautan reset password telah dikirim ke email Anda.');
            }

            log_message('error', 'Gmail SMTP gagal mengirim email reset password.');
        } catch (\Throwable) {
            log_message('error', 'Terjadi kesalahan saat mengirim email reset password melalui Gmail SMTP.');
        }

        if (!$usersModel->update($user['id'], ['reset_token' => null])) {
            log_message('critical', 'Gagal menghapus token reset password setelah email gagal dikirim.');
        }

        return redirect()->back()->withInput()->with('error', 'Tautan reset password gagal dikirim. Periksa konfigurasi Gmail SMTP.');
    }

    public function resetPassword($token)
    {
        // Cek apakah token valid
        $usersModel = new UsersModel();
        $user = $usersModel->where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Invalid or expired reset token.');
        }

        return view('auth/reset_password', ['token' => $token]);
    }

    public function updatePassword()
    {
        $token = (string) $this->request->getPost('token');
        $newPassword = (string) $this->request->getPost('password');

        if (strlen($newPassword) < 8) {
            return redirect()->back()->withInput()->with('error', 'Password baru minimal 8 karakter.');
        }

        $usersModel = new UsersModel();
        $user = $usersModel->where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Tautan reset tidak valid atau sudah kedaluwarsa.');
        }

        $usersModel->update($user['id'], [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token' => null,
        ]);

        return redirect()->to('/login')->with('success', 'Password berhasil diperbarui. Silakan login kembali.');
    }
}
