<h1 style="margin:0 0 8px 0; font-size:22px; font-weight:600; color:#343A40;">Laporan <?= esc($jenis) ?></h1>

<p style="margin:0 0 24px 0; font-size:13px; color:#ADB5BD;">
    Diterima pada <?= esc($tanggal) ?>
</p>

<!-- Data pengirim -->
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 24px 0; border:1px solid #DEE2E6; border-collapse:collapse;">
    <tr>
        <td style="padding:10px 16px; font-size:13px; color:#ADB5BD; border-bottom:1px solid #DEE2E6; width:110px;">Nama</td>
        <td style="padding:10px 16px; font-size:14px; color:#343A40; border-bottom:1px solid #DEE2E6;"><strong><?= esc($user['nama'] ?? '') ?></strong></td>
    </tr>
    <tr>
        <td style="padding:10px 16px; font-size:13px; color:#ADB5BD; border-bottom:1px solid #DEE2E6;">Email</td>
        <td style="padding:10px 16px; font-size:14px; color:#343A40; border-bottom:1px solid #DEE2E6;">
            <a href="mailto:<?= esc($user['email'] ?? '', 'attr') ?>" style="color:#007BFF; word-break:break-all;"><?= esc($user['email'] ?? '') ?></a>
        </td>
    </tr>
    <tr>
        <td style="padding:10px 16px; font-size:13px; color:#ADB5BD; border-bottom:1px solid #DEE2E6;">NIM</td>
        <td style="padding:10px 16px; font-size:14px; color:#343A40; border-bottom:1px solid #DEE2E6;"><?= esc($user['nim'] ?? '&mdash;') ?></td>
    </tr>
    <tr>
        <td style="padding:10px 16px; font-size:13px; color:#ADB5BD; border-bottom:1px solid #DEE2E6;">Prodi</td>
        <td style="padding:10px 16px; font-size:14px; color:#343A40; border-bottom:1px solid #DEE2E6;"><?= esc($user['prodi'] ?? '&mdash;') ?></td>
    </tr>
    <tr>
        <td style="padding:10px 16px; font-size:13px; color:#ADB5BD;">Kampus</td>
        <td style="padding:10px 16px; font-size:14px; color:#343A40;"><?= esc($user['kampus'] ?? '&mdash;') ?></td>
    </tr>
</table>

<!-- Pesan -->
<p style="margin:0 0 8px 0; font-size:13px; font-weight:600; color:#343A40; text-transform:uppercase; letter-spacing:0.5px;">Pesan</p>

<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 24px 0; background-color:#F8F9FA; border-left:3px solid #007BFF;">
    <tr>
        <td style="padding:16px; font-size:15px; line-height:1.6; color:#5F6872; white-space:pre-wrap;"><?= esc($pesan) ?></td>
    </tr>
</table>

<!-- Aksi balas -->
<table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0;">
    <tr>
        <td align="center" style="border-radius:4px; background-color:#007BFF;">
            <a href="mailto:<?= esc($user['email'] ?? '', 'attr') ?>?subject=<?= esc('Re: Laporan ' . $jenis . ' Presma UBSI', 'attr') ?>"
                style="display:inline-block; padding:12px 24px; font-size:15px; font-weight:600; color:#FFFFFF; text-decoration:none; border-radius:4px;">
                Balas Pengirim
            </a>
        </td>
    </tr>
</table>
