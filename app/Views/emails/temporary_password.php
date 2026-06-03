<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedEthix — Welcome</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f9;font-family:Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9;padding:40px 0;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.08);">

                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color:#983a68;padding:32px 40px;">
                            <h1 style="margin:0;color:#ffffff;font-size:22px;letter-spacing:1px;">MedEthix</h1>
                            <p style="margin:6px 0 0;color:#a8c0e8;font-size:13px;">Patient Assist Gateway</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:40px 40px 32px;">
                            <p style="margin:0 0 16px;font-size:15px;color:#333333;">
                                Dear <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>,
                            </p>
                            <p style="margin:0 0 24px;font-size:15px;color:#555555;line-height:1.6;">
                                Welcome to the <strong>MedEthix Patient Assist Gateway</strong>! Your account has been successfully created.
                                Use the temporary password below to log in for the first time.
                            </p>

                            <!-- Password Box -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding:24px 0;">
                                        <div style="display:inline-block;background-color:#f0f4ff;border:2px dashed #983a68;border-radius:8px;padding:20px 48px;">
                                            <p style="margin:0 0 6px;font-size:12px;color:#888888;text-transform:uppercase;letter-spacing:1px;">Temporary Password</p>
                                            <span style="font-size:28px;font-weight:bold;letter-spacing:6px;color:#983a68;"><?= htmlspecialchars($password) ?></span>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px;font-size:14px;color:#e53935;text-align:center;">
                                Please change your password after your first login.
                            </p>

                            <!-- CTA -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0 0;">
                                <tr>
                                    <td align="center">
                                        <a href="https://medethix.myt-tests.com/"
                                           style="display:inline-block;padding:12px 32px;font-size:15px;color:#ffffff;background-color:#983a68;text-decoration:none;border-radius:6px;">
                                            Go to Portal
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:24px 0 0;font-size:13px;color:#888888;line-height:1.6;">
                                Enjoy your day with promo code <strong>PO88</strong> and get discounted items with us.
                                Start enjoying Rebate promotions at
                                <a href="https://medethix.myt-tests.com/" style="color:#983a68;">www.medethix.myt-tests.com</a>.
                            </p>
                            <p style="margin:12px 0 0;font-size:13px;color:#aaaaaa;">
                                If you did not register for this account, please contact us immediately.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f9f9f9;padding:20px 40px;border-top:1px solid #eeeeee;">
                            <p style="margin:0;font-size:12px;color:#aaaaaa;text-align:center;">
                                &copy; <?= date('Y') ?> MedEthix &mdash; Patient Assist Gateway &mdash;
                                <a href="https://medethix.myt-tests.com/" style="color:#983a68;text-decoration:none;">www.medethix.myt-tests.com</a>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>

