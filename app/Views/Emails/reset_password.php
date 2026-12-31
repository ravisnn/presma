<?php
$vars = get_defined_vars();
$nama = (string) ($vars['nama'] ?? '');
$resetUrl = (string) ($vars['resetUrl'] ?? '');
unset($vars);
?>
<h1 style="margin:0 0 16px 0; font-size:22px; font-weight:600; color:#343A40;">Atur Ulang Kata Sandi</h1>

<p style="margin:0 0 16px 0;">Halo <strong><?= esc($nama) ?></strong>,</p>

<p style="margin:0 0 24px 0;">
    Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda.
    Klik tombol di bawah ini untuk membuat kata sandi baru:
</p>

<!-- Tombol CTA -->
<table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 24px 0;">
    <tr>
        <td align="center" style="border-radius:4px; background-color:#007BFF;">
            <a href="<?= esc($resetUrl, 'attr') ?>" target="_blank"
                style="display:inline-block; padding:12px 24px; font-size:15px; font-weight:600; color:#FFFFFF; text-decoration:none; border-radius:4px;">
                Atur Ulang Kata Sandi
            </a>
        </td>
    </tr>
</table>

<!-- Kotak keamanan -->
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F8F9FA; border-left:3px solid #007BFF; margin:0 0 24px 0;">
    <tr>
        <td style="padding:12px 16px; font-size:13px; color:#5F6872;">
            Tautan ini hanya dapat digunakan <strong>satu kali</strong>.
            Jika Anda tidak merasa melakukan permintaan ini, abaikan saja email ini &mdash; akun Anda tetap aman.
        </td>
    </tr>
</table>

<!-- Fallback link -->
<p style="margin:0; font-size:13px; color:#ADB5BD;">
    Jika tombol di atas bermasalah, salin dan tempel tautan berikut ke browser Anda:<br>
    <a href="<?= esc($resetUrl, 'attr') ?>" style="color:#007BFF; word-break:break-all;"><?= esc($resetUrl) ?></a>
</p>