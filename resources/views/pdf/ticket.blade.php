<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    @page { margin: 0; }
    body { margin: 0; padding: 0; font-family: Helvetica, Arial, sans-serif; }
</style>
</head>
<body>
@foreach ($tickets as $ticket)
@php
    $passenger = $ticket['passenger'];
    $qr = $ticket['qr'];
    $flight = $booking->flight;
    $dep = $flight->departure_at->copy()->setTimezone($flight->origin->timezone);
    $arr = $flight->arrival_at->copy()->setTimezone($flight->destination->timezone);
    $mins = abs((int) $flight->departure_at->diffInMinutes($flight->arrival_at));
    $duration = intdiv($mins, 60).'h '.($mins % 60).'m';
    $board = $flight->boarding_at?->copy()->setTimezone($flight->origin->timezone);
    $method = $payment->channel === 'ussd' ? 'USSD' : ucfirst(str_replace('_', ' ', $payment->channel));
    $genderIcon = $passenger->gender === 'female' ? 'female' : 'male';
    $logoFile = $flight->airline->logo ? public_path($flight->airline->logo) : null;
    $airlineLogo = ($logoFile && is_file($logoFile)) ? $logoFile : null;
@endphp
<div style="position:relative;width:595pt;height:841pt;overflow:hidden;background-color:#f4f8fe;font-family:Helvetica,Arial,sans-serif;{{ $loop->last ? '' : 'page-break-after:always;' }}">
    <img src="{{ public_path('images/ticket/ticket-header.jpg') }}" style="position:absolute;left:0.0pt;top:0.0pt;width:595.28pt;height:130.91pt;">
    <img src="{{ public_path('images/ticket/logo.png') }}" style="position:absolute;left:29.34pt;top:20.31pt;width:73.35pt;height:36.11pt;">
    <div style="position:absolute;left:10.16pt;top:59.81pt;width:112.85pt;font-size:19.75pt;line-height:24.69pt;color:#ffffff;text-align:center;font-weight:bold;">SkyTravel</div>
    <div style="position:absolute;left:10.16pt;top:84.64pt;width:112.85pt;font-size:9.59pt;line-height:11.99pt;color:#35b8ff;text-align:center;">Fly Beyond Limits</div>
    <div style="position:absolute;left:130.91pt;top:22.57pt;width:1.13pt;height:85.77pt;background-color:#7fa8f0;"></div>
    <div style="position:absolute;left:149.53pt;top:29.34pt;width:214.41pt;font-size:20.31pt;line-height:25.39pt;color:#ffffff;text-align:left;font-weight:bold;">E-Ticket /</div>
    <div style="position:absolute;left:149.53pt;top:54.73pt;width:214.41pt;font-size:18.06pt;line-height:22.57pt;color:#ffffff;text-align:left;font-weight:bold;">Booking Confirmation</div>
    <div style="position:absolute;left:149.53pt;top:85.77pt;width:186.2pt;height:25.39pt;background-color:#0b3fae;border:1.13pt solid #2d7cff;border-radius:12.98pt;"></div>
    <div style="position:absolute;left:156.3pt;top:90.28pt;width:16.36pt;height:16.36pt;background-color:#22c55e;border-radius:8.46pt;"></div>
    <img src="{{ public_path('images/ticket/icons/check-white.png') }}" style="position:absolute;left:158.55pt;top:92.54pt;width:11.85pt;height:11.85pt;">
    <div style="position:absolute;left:178.3pt;top:91.97pt;width:157.99pt;font-size:10.16pt;line-height:12.7pt;color:#ffffff;text-align:left;font-weight:bold;">Booking Status: <span style="color:#7bf0b8">Confirmed</span></div>
    <div style="position:absolute;left:15.8pt;top:131.47pt;width:564.25pt;height:42.88pt;background-color:#022965;border-radius:12.41pt;"></div>
    <img src="{{ public_path('images/ticket/icons/ticket-lblue.png') }}" style="position:absolute;left:31.6pt;top:142.75pt;width:21.44pt;height:21.44pt;">
    <div style="position:absolute;left:68.84pt;top:140.5pt;width:124.13pt;font-size:9.59pt;line-height:11.99pt;color:#ffffff;text-align:left;">Booking Reference</div>
    <div style="position:absolute;left:68.84pt;top:152.35pt;width:121.31pt;font-size:13.54pt;line-height:16.93pt;color:#ffffff;text-align:left;font-weight:bold;">{{ $booking->booking_ref }}</div>
    <img src="{{ public_path('images/ticket/icons/hash-lblue.png') }}" style="position:absolute;left:233.6pt;top:142.75pt;width:21.44pt;height:21.44pt;">
    <div style="position:absolute;left:272.53pt;top:140.5pt;width:124.13pt;font-size:9.59pt;line-height:11.99pt;color:#ffffff;text-align:left;">Ticket Number</div>
    <div style="position:absolute;left:272.53pt;top:152.35pt;width:121.31pt;font-size:13.54pt;line-height:16.93pt;color:#ffffff;text-align:left;font-weight:bold;">{{ $passenger->ticket_number }}</div>
    <img src="{{ public_path('images/ticket/icons/calendar-lblue.png') }}" style="position:absolute;left:428.83pt;top:142.75pt;width:21.44pt;height:21.44pt;">
    <div style="position:absolute;left:466.07pt;top:140.5pt;width:124.13pt;font-size:9.59pt;line-height:11.99pt;color:#ffffff;text-align:left;">Issue Date</div>
    <div style="position:absolute;left:466.07pt;top:152.35pt;width:121.31pt;font-size:13.54pt;line-height:16.93pt;color:#ffffff;text-align:left;font-weight:bold;">{{ ($payment->paid_at ?? $booking->created_at)->format('M j, Y') }}</div>
    <div style="position:absolute;left:201.44pt;top:142.75pt;width:1.13pt;height:21.44pt;background-color:#3a5ba0;"></div>
    <div style="position:absolute;left:398.36pt;top:142.75pt;width:1.13pt;height:21.44pt;background-color:#3a5ba0;"></div>
    <div style="position:absolute;left:15.8pt;top:189.59pt;width:564.25pt;height:154.6pt;background-color:#f9fbff;border:1.13pt solid #c3d4f2;border-radius:12.41pt;"></div>
    <div style="position:absolute;left:15.8pt;top:186.77pt;width:199.74pt;height:27.65pt;background-color:#0b4fc0;border-radius:12.41pt 14.67pt 14.67pt 0;"></div><img src="{{ public_path('images/ticket/icons/user-white.png') }}" style="position:absolute;left:31.6pt;top:191.84pt;width:16.93pt;height:16.93pt;"><div style="position:absolute;left:62.07pt;top:192.97pt;width:148.96pt;font-size:12.7pt;line-height:15.87pt;color:#ffffff;text-align:left;font-weight:bold;">Passenger Information</div>
    <div style="position:absolute;left:32.73pt;top:222.31pt;width:194.67pt;font-size:17.49pt;line-height:21.86pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $passenger->first_name.' '.$passenger->last_name }}</div>
    <img src="{{ public_path('images/ticket/icons/users-blue.png') }}" style="position:absolute;left:33.85pt;top:256.73pt;width:15.8pt;height:15.8pt;"><div style="position:absolute;left:63.76pt;top:257.3pt;width:163.63pt;font-size:11.28pt;line-height:14.11pt;color:#1c2c55;text-align:left;">Passenger Type: <b style="color:#0a1f4d">{{ ucfirst($passenger->type) }}</b></div>
    <img src="{{ public_path('images/ticket/icons/'.$genderIcon.'-blue.png') }}" style="position:absolute;left:33.85pt;top:277.61pt;width:15.8pt;height:15.8pt;">
    <div style="position:absolute;left:63.76pt;top:278.17pt;width:163.63pt;font-size:11.28pt;line-height:14.11pt;color:#1c2c55;text-align:left;">Gender: <b style="color:#0a1f4d">{{ ucfirst($passenger->gender ?? '-') }}</b></div>
    <img src="{{ public_path('images/ticket/icons/calendar-blue.png') }}" style="position:absolute;left:33.85pt;top:299.05pt;width:15.8pt;height:15.8pt;"><div style="position:absolute;left:63.76pt;top:299.61pt;width:163.63pt;font-size:11.28pt;line-height:14.11pt;color:#1c2c55;text-align:left;">Date of Birth: <b style="color:#0a1f4d">{{ $passenger->date_of_birth?->format('M j, Y') ?? '-' }}</b></div>
    <img src="{{ public_path('images/ticket/icons/idcard-blue.png') }}" style="position:absolute;left:33.85pt;top:320.49pt;width:15.8pt;height:15.8pt;"><div style="position:absolute;left:63.76pt;top:321.06pt;width:163.63pt;font-size:11.28pt;line-height:14.11pt;color:#1c2c55;text-align:left;">Passport / ID No: <b style="color:#0a1f4d">{{ $passenger->passport_number ?? '-' }}</b></div>
    <div style="position:absolute;left:233.6pt;top:224.01pt;width:1.13pt;height:107.21pt;background-color:#c3d4f2;"></div>
    <img src="{{ public_path('images/ticket/icons/seat-blue.png') }}" style="position:absolute;left:265.2pt;top:228.52pt;width:20.31pt;height:20.31pt;"><div style="position:absolute;left:297.36pt;top:228.52pt;width:129.78pt;font-size:10.72pt;line-height:13.4pt;color:#33446e;text-align:left;">Seat Number</div><div style="position:absolute;left:297.36pt;top:242.99pt;width:129.78pt;font-size:13.54pt;line-height:16.93pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $passenger->seat_number ?? '-' }}</div>
    <img src="{{ public_path('images/ticket/icons/crown-blue.png') }}" style="position:absolute;left:265.2pt;top:265.76pt;width:20.31pt;height:20.31pt;"><div style="position:absolute;left:297.36pt;top:265.76pt;width:129.78pt;font-size:10.72pt;line-height:13.4pt;color:#33446e;text-align:left;">Cabin Class</div><div style="position:absolute;left:297.36pt;top:280.23pt;width:129.78pt;font-size:13.54pt;line-height:16.93pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ ucfirst($booking->cabin_class) }}</div>
    <img src="{{ public_path('images/ticket/icons/briefcase-blue.png') }}" style="position:absolute;left:265.2pt;top:303.56pt;width:20.31pt;height:20.31pt;">
    <div style="position:absolute;left:297.36pt;top:302.44pt;width:130.91pt;font-size:10.72pt;line-height:13.4pt;color:#33446e;text-align:left;">Baggage Allowance</div>
    <div style="position:absolute;left:297.36pt;top:317.11pt;width:130.91pt;font-size:9.87pt;line-height:12.41pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $flight->baggage_kg.' kg checked + 7 kg cabin' }}</div>
    <div style="position:absolute;left:430.52pt;top:204.26pt;width:1.13pt;height:127.52pt;background-color:#c3d4f2;"></div>
    <div style="position:absolute;left:448.58pt;top:201.44pt;width:123.01pt;height:138.24pt;background-color:#ffffff;border:1.13pt solid #0b4fc0;border-radius:7.9pt;"></div>
    <img src="{{ $qr }}" style="position:absolute;left:459.86pt;top:209.9pt;width:100.44pt;height:100.44pt;">
    <div style="position:absolute;left:449.7pt;top:319.36pt;width:120.75pt;height:20.31pt;background-color:#0b4fc0;border-radius:10.16pt;"></div>
    <div style="position:absolute;left:449.7pt;top:319.36pt;width:120.75pt;font-size:9.59pt;line-height:20.31pt;color:#ffffff;text-align:center;font-weight:bold;">Scan for Verification</div>
    <div style="position:absolute;left:15.8pt;top:358.86pt;width:564.25pt;height:168.71pt;background-color:#f9fbff;border:1.13pt solid #c3d4f2;border-radius:12.41pt;"></div>
    <div style="position:absolute;left:15.8pt;top:356.6pt;width:176.61pt;height:27.08pt;background-color:#0b4fc0;border-radius:12.41pt 14.67pt 14.67pt 0;"></div><img src="{{ public_path('images/ticket/icons/plane-white.png') }}" style="position:absolute;left:31.6pt;top:361.68pt;width:16.93pt;height:16.93pt;"><div style="position:absolute;left:62.07pt;top:362.81pt;width:125.83pt;font-size:12.7pt;line-height:15.87pt;color:#ffffff;text-align:left;font-weight:bold;">Flight Information</div>
    <div style="position:absolute;left:31.6pt;top:390.46pt;width:85.77pt;height:48.53pt;background-color:#022965;border-radius:7.9pt;"></div>
    @if ($airlineLogo)<img src="{{ $airlineLogo }}" style="position:absolute;left:38.37pt;top:396.1pt;width:78.99pt;height:39.5pt;">@endif
    <div style="position:absolute;left:128.65pt;top:393.28pt;width:1.13pt;height:42.88pt;background-color:#c3d4f2;"></div>
    <div style="position:absolute;left:144.45pt;top:396.1pt;width:107.21pt;font-size:11.28pt;line-height:14.11pt;color:#33446e;text-align:left;">Flight Number</div>
    <div style="position:absolute;left:144.45pt;top:410.77pt;width:107.21pt;font-size:17.49pt;line-height:21.86pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $flight->flight_number }}</div>
    <img src="{{ public_path('images/ticket/icons/plane-blue.png') }}" style="position:absolute;left:255.04pt;top:399.49pt;width:27.08pt;height:27.08pt;">
    <div style="position:absolute;left:295.1pt;top:396.1pt;width:121.31pt;font-size:11.28pt;line-height:14.11pt;color:#33446e;text-align:left;">Aircraft</div>
    <div style="position:absolute;left:295.1pt;top:410.77pt;width:121.31pt;font-size:12.41pt;line-height:14.67pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $flight->aircraft_model }}</div>
    <div style="position:absolute;left:28.21pt;top:445.75pt;width:389.33pt;height:77.87pt;background-color:#eef4fd;border-radius:7.9pt;"></div>
    <img src="{{ public_path('images/ticket/icons/pin-blue.png') }}" style="position:absolute;left:37.24pt;top:458.17pt;width:19.18pt;height:19.18pt;">
    <div style="position:absolute;left:65.45pt;top:454.78pt;width:95.92pt;font-size:10.72pt;line-height:13.4pt;color:#33446e;text-align:left;">From</div>
    <div style="position:absolute;left:65.45pt;top:467.2pt;width:112.85pt;font-size:14.67pt;line-height:18.34pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $flight->origin->city.' ('.$flight->origin->code.')' }}</div>
    <div style="position:absolute;left:65.45pt;top:486.38pt;width:112.85pt;font-size:9.31pt;line-height:11.85pt;color:#1c2c55;text-align:left;">{{ $flight->origin->name }}<br>{{ $flight->terminal ? 'Terminal '.$flight->terminal : '' }}</div>
    <div style="position:absolute;left:159.12pt;top:461.55pt;width:51.91pt;height:0.0pt;border-top:1.13pt dotted #0b4fc0;"></div>
    <img src="{{ public_path('images/ticket/icons/plane-blue.png') }}" style="position:absolute;left:214.41pt;top:449.14pt;width:24.83pt;height:24.83pt;">
    <div style="position:absolute;left:241.5pt;top:461.55pt;width:37.24pt;height:0.0pt;border-top:1.13pt dotted #0b4fc0;"></div>
    <img src="{{ public_path('images/ticket/icons/pin-blue.png') }}" style="position:absolute;left:288.89pt;top:458.17pt;width:19.18pt;height:19.18pt;">
    <div style="position:absolute;left:314.29pt;top:454.78pt;width:95.92pt;font-size:10.72pt;line-height:13.4pt;color:#33446e;text-align:left;">To</div>
    <div style="position:absolute;left:314.29pt;top:467.2pt;width:101.56pt;font-size:14.67pt;line-height:18.34pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $flight->destination->city.' ('.$flight->destination->code.')' }}</div>
    <div style="position:absolute;left:314.29pt;top:486.38pt;width:98.74pt;font-size:9.31pt;line-height:11.85pt;color:#1c2c55;text-align:left;">{{ $flight->destination->name }}<br>{{ $flight->arrival_terminal ? 'Terminal '.$flight->arrival_terminal : '' }}</div>
    <div style="position:absolute;left:423.18pt;top:366.76pt;width:1.13pt;height:152.35pt;background-color:#c3d4f2;"></div>
    <img src="{{ public_path('images/ticket/icons/calendar-blue.png') }}" style="position:absolute;left:437.29pt;top:372.4pt;width:21.44pt;height:21.44pt;"><div style="position:absolute;left:468.89pt;top:369.02pt;width:110.03pt;font-size:9.31pt;line-height:11.64pt;color:#33446e;text-align:left;">Departure Date &amp; Time</div><div style="position:absolute;left:468.89pt;top:382.05pt;width:110.03pt;font-size:9.87pt;line-height:12.34pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $dep->format('D, M j, Y') }}</div><div style="position:absolute;left:468.89pt;top:394.46pt;width:110.03pt;font-size:9.87pt;line-height:12.34pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $dep->format('h:i A') }} <span style="font-weight:normal">(Local)</span></div>
    <img src="{{ public_path('images/ticket/icons/calendar-blue.png') }}" style="position:absolute;left:437.29pt;top:416.41pt;width:21.44pt;height:21.44pt;"><div style="position:absolute;left:468.89pt;top:414.72pt;width:110.03pt;font-size:9.31pt;line-height:11.64pt;color:#33446e;text-align:left;">Arrival Date &amp; Time</div><div style="position:absolute;left:468.89pt;top:427.76pt;width:110.03pt;font-size:9.87pt;line-height:12.34pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $arr->format('D, M j, Y') }}</div><div style="position:absolute;left:468.89pt;top:440.17pt;width:110.03pt;font-size:9.87pt;line-height:12.34pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $arr->format('h:i A') }} <span style="font-weight:normal">(Local)</span></div>
    <img src="{{ public_path('images/ticket/icons/clock-blue.png') }}" style="position:absolute;left:437.29pt;top:459.86pt;width:21.44pt;height:21.44pt;"><div style="position:absolute;left:468.89pt;top:459.86pt;width:110.03pt;font-size:10.72pt;line-height:13.4pt;color:#33446e;text-align:left;">Duration</div><div style="position:absolute;left:468.89pt;top:474.87pt;width:110.03pt;font-size:9.87pt;line-height:12.34pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $duration }}</div>
    <img src="{{ public_path('images/ticket/icons/ticket-blue.png') }}" style="position:absolute;left:437.29pt;top:494.84pt;width:21.44pt;height:21.44pt;"><div style="position:absolute;left:468.89pt;top:494.84pt;width:110.03pt;font-size:10.72pt;line-height:13.4pt;color:#33446e;text-align:left;">Boarding Time</div><div style="position:absolute;left:468.89pt;top:509.85pt;width:110.03pt;font-size:9.87pt;line-height:12.34pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $board ? $board->format('h:i A') : '-' }} <span style="font-weight:normal">(Local)</span></div>
    <div style="position:absolute;left:15.8pt;top:542.81pt;width:232.47pt;height:155.17pt;background-color:#f9fbff;border:1.13pt solid #c3d4f2;border-radius:12.41pt;"></div>
    <div style="position:absolute;left:15.8pt;top:539.98pt;width:232.47pt;height:27.08pt;background-color:#0b4fc0;border-radius:12.41pt 12.41pt 0 0;"></div>
    <img src="{{ public_path('images/ticket/icons/card-white.png') }}" style="position:absolute;left:31.6pt;top:545.06pt;width:16.93pt;height:16.93pt;">
    <div style="position:absolute;left:62.63pt;top:546.19pt;width:180.56pt;font-size:11.85pt;line-height:14.81pt;color:#ffffff;text-align:left;font-weight:bold;">Payment Information</div>
    <img src="{{ public_path('images/ticket/icons/wallet-blue.png') }}" style="position:absolute;left:32.73pt;top:572.15pt;width:16.93pt;height:16.93pt;"><div style="position:absolute;left:63.76pt;top:571.02pt;width:180.56pt;font-size:8.75pt;line-height:10.93pt;color:#33446e;text-align:left;">Total Amount</div><div style="position:absolute;left:63.76pt;top:581.74pt;width:180.56pt;font-size:9.59pt;line-height:11.99pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ '$'.number_format($booking->total_amount, 2).' '.$payment->currency }}</div>
    <img src="{{ public_path('images/ticket/icons/checkc-green.png') }}" style="position:absolute;left:32.73pt;top:598.1pt;width:16.93pt;height:16.93pt;"><div style="position:absolute;left:63.76pt;top:595.84pt;width:112.85pt;font-size:8.75pt;line-height:10.93pt;color:#33446e;text-align:left;">Payment Status</div>
    <div style="position:absolute;left:63.76pt;top:607.13pt;width:30.47pt;height:12.41pt;background-color:#d6f5e0;border-radius:6.21pt;"></div>
    <div style="position:absolute;left:63.76pt;top:607.13pt;width:30.47pt;font-size:8.46pt;line-height:12.41pt;color:#168a45;text-align:center;font-weight:bold;">Paid</div>
    <img src="{{ public_path('images/ticket/icons/card-blue.png') }}" style="position:absolute;left:32.73pt;top:622.93pt;width:16.93pt;height:16.93pt;"><div style="position:absolute;left:63.76pt;top:621.8pt;width:180.56pt;font-size:8.75pt;line-height:10.93pt;color:#33446e;text-align:left;">Payment Method</div><div style="position:absolute;left:63.76pt;top:632.52pt;width:180.56pt;font-size:9.59pt;line-height:11.99pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $method }}</div>
    <img src="{{ public_path('images/ticket/icons/calendar-blue.png') }}" style="position:absolute;left:32.73pt;top:647.75pt;width:16.93pt;height:16.93pt;"><div style="position:absolute;left:63.76pt;top:646.63pt;width:180.56pt;font-size:8.75pt;line-height:10.93pt;color:#33446e;text-align:left;">Payment Date</div><div style="position:absolute;left:63.76pt;top:657.35pt;width:180.56pt;font-size:9.59pt;line-height:11.99pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $payment->paid_at?->format('M j, Y') ?? '-' }}</div>
    <img src="{{ public_path('images/ticket/icons/hash-blue.png') }}" style="position:absolute;left:32.73pt;top:671.45pt;width:16.93pt;height:16.93pt;"><div style="position:absolute;left:63.76pt;top:670.32pt;width:180.56pt;font-size:8.75pt;line-height:10.93pt;color:#33446e;text-align:left;">Transaction Reference</div><div style="position:absolute;left:63.76pt;top:681.05pt;width:180.56pt;font-size:9.59pt;line-height:11.99pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $payment->reference }}</div>
    <div style="position:absolute;left:260.12pt;top:542.81pt;width:319.93pt;height:155.17pt;background-color:#f9fbff;border:1.13pt solid #c3d4f2;border-radius:12.41pt;"></div>
    <div style="position:absolute;left:260.12pt;top:539.98pt;width:177.17pt;height:27.08pt;background-color:#0b4fc0;border-radius:12.41pt 14.67pt 14.67pt 0;"></div>
    <img src="{{ public_path('images/ticket/icons/headset-white.png') }}" style="position:absolute;left:274.79pt;top:545.06pt;width:16.93pt;height:16.93pt;">
    <div style="position:absolute;left:301.31pt;top:546.19pt;width:129.78pt;font-size:11.85pt;line-height:14.81pt;color:#ffffff;text-align:left;font-weight:bold;">Contact Information</div>
    <img src="{{ public_path('images/ticket/icons/user-blue.png') }}" style="position:absolute;left:276.48pt;top:578.92pt;width:18.06pt;height:18.06pt;">
    <div style="position:absolute;left:309.77pt;top:577.79pt;width:138.24pt;font-size:9.59pt;line-height:11.99pt;color:#33446e;text-align:left;">Booker Name</div>
    <div style="position:absolute;left:309.77pt;top:590.2pt;width:141.06pt;font-size:10.44pt;line-height:13.05pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $booking->user->full_name }}</div>
    <img src="{{ public_path('images/ticket/icons/mail-blue.png') }}" style="position:absolute;left:276.48pt;top:612.21pt;width:18.06pt;height:18.06pt;">
    <div style="position:absolute;left:309.77pt;top:611.08pt;width:138.24pt;font-size:9.59pt;line-height:11.99pt;color:#33446e;text-align:left;">Email Address</div>
    <div style="position:absolute;left:309.77pt;top:623.49pt;width:141.06pt;font-size:9.03pt;line-height:11.28pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $booking->user->email }}</div>
    <img src="{{ public_path('images/ticket/icons/phone-blue.png') }}" style="position:absolute;left:276.48pt;top:645.5pt;width:18.06pt;height:18.06pt;">
    <div style="position:absolute;left:309.77pt;top:644.37pt;width:138.24pt;font-size:9.59pt;line-height:11.99pt;color:#33446e;text-align:left;">Phone Number</div>
    <div style="position:absolute;left:309.77pt;top:656.78pt;width:141.06pt;font-size:10.44pt;line-height:13.05pt;color:#0a1f4d;text-align:left;font-weight:bold;">{{ $booking->user->phone }}</div>
    <div style="position:absolute;left:453.09pt;top:572.71pt;width:1.13pt;height:108.9pt;background-color:#c3d4f2;"></div>
    <div style="position:absolute;left:459.86pt;top:575.53pt;width:115.67pt;font-size:15.23pt;line-height:19.04pt;color:#0b4fc0;text-align:left;font-weight:bold;font-style:italic;">Thank you</div>
    <div style="position:absolute;left:459.86pt;top:598.1pt;width:115.67pt;font-size:12.98pt;line-height:16.22pt;color:#0b4fc0;text-align:left;font-weight:bold;font-style:italic;">for flying with</div>
    <div style="position:absolute;left:459.86pt;top:620.67pt;width:115.67pt;font-size:20.31pt;line-height:25.39pt;color:#0a1f4d;text-align:left;font-weight:bold;font-style:italic;">SkyTravel</div>
    <div style="position:absolute;left:479.61pt;top:654.53pt;width:78.99pt;height:2.26pt;background-color:#0b4fc0;border-radius:1.13pt;"></div>
    <div style="position:absolute;left:15.8pt;top:703.62pt;width:564.25pt;height:66.58pt;background-color:#022965;border-radius:12.41pt;"></div>
    <img src="{{ public_path('images/ticket/icons/info-white.png') }}" style="position:absolute;left:29.34pt;top:708.69pt;width:15.8pt;height:15.8pt;">
    <div style="position:absolute;left:53.04pt;top:710.39pt;width:225.7pt;font-size:11.85pt;line-height:14.81pt;color:#ffffff;text-align:left;font-weight:bold;">Important Information</div>
    <img src="{{ public_path('images/ticket/icons/checkc-green.png') }}" style="position:absolute;left:32.73pt;top:730.7pt;width:11.28pt;height:11.28pt;">
    <div style="position:absolute;left:53.04pt;top:731.26pt;width:242.63pt;font-size:8.46pt;line-height:10.58pt;color:#ffffff;text-align:left;">Carry a valid passport/ID.</div>
    <img src="{{ public_path('images/ticket/icons/checkc-green.png') }}" style="position:absolute;left:317.11pt;top:730.7pt;width:11.28pt;height:11.28pt;">
    <div style="position:absolute;left:337.42pt;top:731.26pt;width:236.98pt;font-size:8.46pt;line-height:10.58pt;color:#ffffff;text-align:left;">Baggage rules apply.</div>
    <img src="{{ public_path('images/ticket/icons/checkc-green.png') }}" style="position:absolute;left:32.73pt;top:743.68pt;width:11.28pt;height:11.28pt;">
    <div style="position:absolute;left:53.04pt;top:744.24pt;width:242.63pt;font-size:8.46pt;line-height:10.58pt;color:#ffffff;text-align:left;">Arrive early (about 3 hours for international flights).</div>
    <img src="{{ public_path('images/ticket/icons/checkc-green.png') }}" style="position:absolute;left:317.11pt;top:743.68pt;width:11.28pt;height:11.28pt;">
    <div style="position:absolute;left:337.42pt;top:744.24pt;width:236.98pt;font-size:8.46pt;line-height:10.58pt;color:#ffffff;text-align:left;">Cancellation policy may apply.</div>
    <img src="{{ public_path('images/ticket/icons/checkc-green.png') }}" style="position:absolute;left:32.73pt;top:756.65pt;width:11.28pt;height:11.28pt;">
    <div style="position:absolute;left:53.04pt;top:757.22pt;width:242.63pt;font-size:8.46pt;line-height:10.58pt;color:#ffffff;text-align:left;">Check-in closing time: 45 minutes before departure.</div>
    <img src="{{ public_path('images/ticket/icons/checkc-green.png') }}" style="position:absolute;left:317.11pt;top:756.65pt;width:11.28pt;height:11.28pt;">
    <div style="position:absolute;left:337.42pt;top:757.22pt;width:236.98pt;font-size:8.46pt;line-height:10.58pt;color:#ffffff;text-align:left;">For support, contact us at support@skytravel.com</div>
    <div style="position:absolute;left:300.74pt;top:726.75pt;width:1.13pt;height:37.24pt;background-color:#3a5ba0;"></div>
    <img src="{{ public_path('images/ticket/ticket-footer.jpg') }}" style="position:absolute;left:0.0pt;top:771.89pt;width:595.28pt;height:69.4pt;">
</div>
@endforeach
</body>
</html>