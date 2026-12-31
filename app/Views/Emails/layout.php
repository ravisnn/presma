<?php
$vars = get_defined_vars();
$title = (string) ($vars['title'] ?? '');
$preheader = (string) ($vars['preheader'] ?? '');
$content = (string) ($vars['content'] ?? '');
unset($vars);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= esc($title) ?></title>
</head>

<body style="margin:0; padding:0; background-color:#F8F9FA; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#5F6872; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%;">

    <!-- Preheader: ini yang muncul sebagai snippet di inbox -->
    <div class="preheader" style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
        <?= esc($preheader) ?>
        <?= str_repeat('&nbsp;&zwnj;', 40) ?>
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#F8F9FA; padding:32px 16px;">
        <tr>
            <td align="center">

                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px; background-color:#FFFFFF; border-radius:4px; border:1px solid #DEE2E6;">

                    <!-- Garis aksen -->
                    <tr>
                        <td style="height:5px; background-color:#007BFF; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>

                    <!-- Brand -->
                    <tr>
                        <td style="padding:32px 32px 4px 32px; text-align:left;">
                            <span style="font-size:20px; font-weight:700; color:#343A40; letter-spacing:-0.5px;">Presma UBSI</span><br>
                            <span style="font-size:12px; color:#ADB5BD;">Prestasi Mahasiswa</span>
                        </td>
                    </tr>

                    <!-- Konten -->
                    <tr>
                        <td style="padding:12px 32px 32px 32px; font-size:15px; line-height:1.6; color:#5F6872;">
                            <?= $content ?>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:20px 32px; background-color:#F8F9FA; border-top:1px solid #DEE2E6; font-size:12px; color:#ADB5BD; text-align:center;">
                            &copy; <?= date('Y') ?> Presma UBSI. Email ini dikirim otomatis, mohon tidak membalas email ini.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>