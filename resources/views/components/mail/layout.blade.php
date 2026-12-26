@props(['header', 'preheader' => ''])
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title>SkyTravel</title>
</head>
<body style="margin:0;padding:0;background-color:#eaf0fb;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">{{ $preheader }}</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eaf0fb;">
<tr><td align="center" style="padding:24px 12px;">
  <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background-color:#ffffff;border-radius:16px;overflow:hidden;font-family:Arial,Helvetica,sans-serif;">
    <tr><td style="padding:0;line-height:0;font-size:0;">
      <img src="{{ $header }}" alt="SkyTravel - Fly Beyond Limits" width="600" style="display:block;width:100%;max-width:600px;height:auto;border:0;">
    </td></tr>
    <tr><td style="padding:32px 32px 8px 32px;color:#0a1f4d;font-size:15px;line-height:24px;">
      {{ $slot }}
    </td></tr>
    <tr><td style="padding:24px 32px 32px 32px;">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #dbe6f8;">
        <tr><td style="padding-top:18px;color:#5a6b8c;font-size:13px;line-height:20px;">
          Need help right away? Email <a href="mailto:support@skytravel.com" style="color:#1e5bff;text-decoration:none;">support@skytravel.com</a>
          or call <a href="tel:+2349012345678" style="color:#1e5bff;text-decoration:none;">+234 901 234 5678</a>. We are here 24/7.
        </td></tr>
      </table>
    </td></tr>
    <tr><td align="center" style="background-color:#04123a;padding:22px 24px;color:#9db4e6;font-size:12px;line-height:19px;">
      <strong style="color:#ffffff;font-size:14px;">SkyTravel</strong> &nbsp;|&nbsp; <span style="color:#35b8ff;">Fly Beyond Limits</span><br>
      No. 12 Aviation Avenue, Central Business District, Abuja, Nigeria<br>
      &copy; {{ date('Y') }} SkyTravel. All rights reserved.
    </td></tr>
  </table>
</td></tr>
</table>
</body>
</html>
