{{-- Plain-text email: values are printed unescaped on purpose (HTML entities would show literally). --}}
{!! $enquiry['mode'] === 'quote' ? 'Quote request' : 'New enquiry' !!}

Name: {!! $enquiry['name'] !!}
Email: {!! $enquiry['email'] !!}
Phone: {!! $enquiry['phone'] !== '' ? $enquiry['phone'] : 'Not provided' !!}
Service: {!! $serviceLabel !!}
@if (($enquiry['device_type'] ?? '') !== '')
Device: {!! $enquiry['device_type'] !!}
@endif
@if (($enquiry['device_model'] ?? '') !== '')
Make and model: {!! $enquiry['device_model'] !!}
@endif
@if ($enquiry['mode'] === 'quote')
Budget: {!! $enquiry['budget'] !== '' ? $enquiry['budget'] : 'Not provided' !!}
Timeline: {!! $enquiry['timeline'] !== '' ? $enquiry['timeline'] : 'Not provided' !!}
@endif

Message:
{!! $enquiry['message'] !!}
