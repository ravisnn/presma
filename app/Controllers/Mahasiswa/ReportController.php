<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class ReportController extends BaseController
{

    public function report()
    {
        $session = session();
        $userId = $session->get('user_id');

        // Pastikan user_id ada di sesi
        if (!$userId) {
            return redirect()->to('/login');
        }

        $usersModel = new UsersModel();
        $user = $usersModel->find($userId);

        // Pastikan user ditemukan di database
        if (!$user) {
            return redirect()->to('/login');
        }

        echo view('Mahasiswa/report', ['user' => $user]);
    }

    public function report_submit()
    {
        $session = session();
        $userId = $session->get('user_id');

        if (!$userId) {
            return redirect()->to('/login');
        }

        $usersModel = new UsersModel();
        $user = $usersModel->find($userId);

        if (!$user) {
            return redirect()->to('/login');
        }

        $jenis = trim((string) $this->request->getPost('jenis'));
        $pesan = trim((string) $this->request->getPost('pesan'));
        $jenisLaporan = ['Kendala', 'Kritik', 'Saran'];

        if (!in_array($jenis, $jenisLaporan, true) || $pesan === '') {
            return redirect()->back()->withInput()->with('error', 'Pilih jenis laporan dan isi pesan terlebih dahulu.');
        }

        $emailConfig = config('Email');
        if ($emailConfig->fromEmail === '' || $emailConfig->SMTPUser === '' || $emailConfig->SMTPPass === '') {
            return redirect()->back()->withInput()->with('error', 'Konfigurasi Gmail SMTP belum lengkap. Periksa pengaturan email di file .env.');
        }

        try {
            $mailer = service('email');
            $mailer->setFrom($emailConfig->fromEmail, $emailConfig->fromName ?: 'Presma UBSI');
            $mailer->setTo($emailConfig->SMTPUser);
            $mailer->setReplyTo($user['email'], $user['nama'] ?? '');
            $mailer->setSubject('Laporan Presma UBSI - ' . $jenis);
            $mailer->setMailType('html');
            $mailer->setAltMessage(
                "Laporan {$jenis}\n\n"
                . "Dari: {$user['nama']} ({$user['email']})\n"
                . 'NIM: ' . ($user['nim'] ?? '-') . "\n\n"
                . "Pesan:\n{$pesan}\n\n"
                . "Presma UBSI"
            );
            $mailer->setMessage(
                view('Emails/layout', [
                    'title'     => 'Laporan ' . $jenis,
                    'preheader' => "Laporan {$jenis} dari " . ($user['nama'] ?? ''),
                    'content'   => view('Emails/report', [
                        'jenis'   => $jenis,
                        'user'    => $user,
                        'pesan'   => $pesan,
                        'tanggal' => date('d M Y H:i'),
                    ]),
                ])
            );

            if ($mailer->send()) {
                return redirect()->to('/report')->with('success', 'Pesan berhasil dikirim.');
            }

            log_message('error', 'Gmail SMTP gagal mengirim laporan kritik dan saran.');
        } catch (\Throwable) {
            log_message('error', 'Terjadi kesalahan saat mengirim laporan kritik dan saran melalui Gmail SMTP.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengirim laporan. Periksa konfigurasi Gmail SMTP atau coba kembali.');
    }
}
