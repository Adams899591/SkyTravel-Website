<x-mail.layout :header="$message->embed(public_path('images/mail/mail-header.jpg'))"
               preheader="We received your message and will get back to you soon.">
  <p style="margin:0 0 6px 0;color:#1e5bff;font-size:13px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">Message received</p>
  <h1 style="margin:0 0 16px 0;color:#0a1f4d;font-size:26px;line-height:32px;">Thanks for reaching out, {{ $senderName }}!</h1>
  <p style="margin:0 0 20px 0;">We have received your message and our support team is already on it. You can expect a reply within <strong>24 hours</strong> at <strong>{{ $senderEmail }}</strong>.</p>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f1f6ff;border-left:4px solid #1e5bff;border-radius:8px;">
    <tr><td style="padding:16px 18px;">
      <p style="margin:0 0 4px 0;color:#5a6b8c;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Subject</p>
      <p style="margin:0 0 14px 0;color:#0a1f4d;font-size:15px;font-weight:bold;">{{ $topic }}</p>
      <p style="margin:0 0 4px 0;color:#5a6b8c;font-size:12px;text-transform:uppercase;letter-spacing:1px;">Your message</p>
      <p style="margin:0;color:#1c2c55;font-size:14px;line-height:22px;">{!! nl2br(e($body)) !!}</p>
    </td></tr>
  </table>

  <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:26px 0 8px 0;">
    <tr><td style="border-radius:999px;background-color:#1e5bff;">
      <a href="{{ url('/') }}" style="display:inline-block;padding:13px 28px;color:#ffffff;font-size:15px;font-weight:bold;text-decoration:none;border-radius:999px;">Explore SkyTravel</a>
    </td></tr>
  </table>
</x-mail.layout>
