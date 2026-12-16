<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class ForgotPasswordController extends BaseController
{
    protected UsersModel $userModel;

    public function __construct()
    {
        $this->userModel = new UsersModel();
    }

    public function index()
    {
        return view('Auth/forgot_password');
    }

    public function sendResetLink()
    {
        $email = trim((string) $this->request->getPost('email'));

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->withInput()->with('error', 'Masukkan alamat email yang valid.');
        }

        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Email tidak terdaftar.');
        }

        $emailConfig = config('Email');
        if ($emailConfig->fromEmail === '' || $emailConfig->SMTPUser === '' || $emailConfig->SMTPPass === '') {
            return redirect()->back()->withInput()->with('error', 'Konfigurasi Gmail SMTP belum lengkap. Periksa pengaturan email di file .env.');
        }

        $resetToken = bin2hex(random_bytes(32));
        $resetUrl = site_url("reset_password/{$resetToken}");

        if (!$this->userModel->update($user['id'], ['reset_token' => $resetToken])) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat tautan reset password.');
        }

        try {
            $mailer = service('email');
            $mailer->setFrom($emailConfig->fromEmail, $emailConfig->fromName ?: 'Presma UBSI');
            $mailer->setTo($email);
            $mailer->setMailType('html');
            $mailer->setSubject('[Presma UBSI] Atur Ulang Kata Sandi');
            $mailer->setAltMessage(
                "Halo {$user['nama']},\n\n"
                . "Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda.\n"
                . "Buka tautan berikut:\n{$resetUrl}\n\n"
                . "Tautan ini hanya dapat digunakan satu kali. Jika Anda tidak merasa melakukan\n"
                . "permintaan ini, abaikan email ini.\n\n"
                . "Presma UBSI"
            );
            $mailer->setMessage(
                view('Emails/layout', [
                    'title'     => 'Atur Ulang Kata Sandi',
                    'preheader' => 'Atur ulang kata sandi akun Presma UBSI Anda',
                    'content'   => view('Emails/reset_password', [
                        'resetUrl' => $resetUrl,
                        'nama'     => $user['nama'] ?? '',
                    ]),
                ])
            );

            if ($mailer->send()) {
                return redirect()->to('/login')->with('success', 'Tautan reset password telah dikirim ke email Anda.');
            }

            log_message('error', 'Gmail SMTP gagal mengirim email reset password.');
        } catch (\Throwable) {
            log_message('error', 'Terjadi kesalahan saat mengirim email reset password melalui Gmail SMTP.');
        }

        if (!$this->userModel->update($user['id'], ['reset_token' => null])) {
            log_message('critical', 'Gagal menghapus token reset password setelah email gagal dikirim.');
        }

        return redirect()->back()->withInput()->with('error', 'Tautan reset password gagal dikirim. Periksa konfigurasi Gmail SMTP.');
    }

    public function resetPassword(string $token)
    {
        // Cek apakah token valid
        $user = $this->userModel->where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Invalid or expired reset token.');
        }

        return view('Auth/reset_password', ['token' => $token]);
    }

    public function updatePassword()
    {
        $token = (string) $this->request->getPost('token');
        $newPassword = (string) $this->request->getPost('password');

        if (strlen($newPassword) < 8) {
            return redirect()->back()->withInput()->with('error', 'Password baru minimal 8 karakter.');
        }

        $user = $this->userModel->where('reset_token', $token)->first();

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Tautan reset tidak valid atau sudah kedaluwarsa.');
        }

        $this->userModel->update($user['id'], [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token' => null,
        ]);

        return redirect()->to('/login')->with('success', 'Password berhasil diperbarui. Silakan login kembali.');
    }
}
