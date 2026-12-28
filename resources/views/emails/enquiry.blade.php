<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f5f8fe;font-family:Arial,Helvetica,sans-serif;color:#0b1b33;line-height:1.6;">
<div style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #dae2f1;border-radius:12px;padding:28px;">
    <h1 style="margin:0 0 4px;font-size:20px;">{{ $enquiry['mode'] === 'quote' ? 'Quote request' : 'New enquiry' }}</h1>
    <p style="margin:0 0 20px;color:#566783;">Received through the website contact form.</p>

    <table cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;font-size:15px;">
        <tr><td style="width:110px;color:#566783;"><strong>Name</strong></td><td>{{ $enquiry['name'] }}</td></tr>
        <tr><td style="color:#566783;"><strong>Email</strong></td><td>{{ $enquiry['email'] }}</td></tr>
        <tr><td style="color:#566783;"><strong>Phone</strong></td><td>{{ $enquiry['phone'] !== '' ? $enquiry['phone'] : 'Not provided' }}</td></tr>
        <tr><td style="color:#566783;"><strong>Service</strong></td><td>{{ $serviceLabel }}</td></tr>
        @if (($enquiry['device_type'] ?? '') !== '')
            <tr><td style="color:#566783;"><strong>Device</strong></td><td>{{ $enquiry['device_type'] }}</td></tr>
        @endif
        @if (($enquiry['device_model'] ?? '') !== '')
            <tr><td style="color:#566783;"><strong>Make and model</strong></td><td>{{ $enquiry['device_model'] }}</td></tr>
        @endif
        @if ($enquiry['mode'] === 'quote')
            <tr><td style="color:#566783;"><strong>Budget</strong></td><td>{{ $enquiry['budget'] !== '' ? $enquiry['budget'] : 'Not provided' }}</td></tr>
            <tr><td style="color:#566783;"><strong>Timeline</strong></td><td>{{ $enquiry['timeline'] !== '' ? $enquiry['timeline'] : 'Not provided' }}</td></tr>
        @endif
    </table>

    <h2 style="margin:24px 0 8px;font-size:16px;">Message</h2>
    <p style="margin:0;white-space:pre-wrap;">{{ $enquiry['message'] }}</p>

    <p style="margin:24px 0 0;font-size:13px;color:#566783;">Reply to this email to answer {{ $enquiry['name'] }} directly.</p>
</div>
</body>
</html>
