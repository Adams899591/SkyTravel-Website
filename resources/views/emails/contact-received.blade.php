<x-mail.layout :header="$message->embed(public_path('images/mail/mail-header.jpg'))"
               preheader="New message from {{ $senderName }}: {{ $topic }}">
  <p style="margin:0 0 6px 0;color:#1e5bff;font-size:13px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">New contact message</p>
  <h1 style="margin:0 0 20px 0;color:#0a1f4d;font-size:24px;line-height:30px;">{{ $topic }}</h1>
 
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1px solid #dbe6f8;border-radius:10px;">
    <tr>
      <td width="110" style="padding:12px 16px;color:#5a6b8c;font-size:13px;border-bottom:1px solid #eaf0fb;">From</td>
      <td style="padding:12px 16px;color:#0a1f4d;font-size:14px;font-weight:bold;border-bottom:1px solid #eaf0fb;">{{ $senderName }}</td>
    </tr>
    <tr>
      <td width="110" style="padding:12px 16px;color:#5a6b8c;font-size:13px;border-bottom:1px solid #eaf0fb;">Email</td>
      <td style="padding:12px 16px;font-size:14px;border-bottom:1px solid #eaf0fb;"><a href="mailto:{{ $senderEmail }}" style="color:#1e5bff;text-decoration:none;">{{ $senderEmail }}</a></td>
    </tr>
    <tr>
      <td width="110" style="padding:12px 16px;color:#5a6b8c;font-size:13px;">Received</td>
      <td style="padding:12px 16px;color:#0a1f4d;font-size:14px;">{{ now()->format('D, M j, Y \a\t h:i A') }}</td>
    </tr>
  </table>

  <p style="margin:24px 0 8px 0;color:#5a6b8c;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Message</p>
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f6ff;border-left:4px solid #1e5bff;border-radius:8px;">
    <tr><td style="padding:16px 18px;color:#1c2c55;font-size:14px;line-height:22px;">{!! nl2br(e($body)) !!}</td></tr>
  </table>

  <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:26px 0 8px 0;">
    <tr><td style="border-radius:999px;background-color:#1e5bff;">
      <a href="mailto:{{ $senderEmail }}?subject=Re: {{ rawurlencode($topic) }}" style="display:inline-block;padding:13px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;border-radius:999px;">Reply to {{ $senderName }}</a>
    </td></tr>
  </table>
  <p style="margin:0;color:#5a6b8c;font-size:12px;">You can also just reply to this email. It goes straight to {{ $senderName }}.</p>
</x-mail.layout>
