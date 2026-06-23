<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket #{{ $ticket->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', sans-serif; margin: 0; padding: 30px; color: #fff; background: #0a0a0a; }
        .ticket { border: 2px solid #bc13fe; border-radius: 16px; overflow: hidden; max-width: 600px; margin: 0 auto; background: #121212; }
        .ticket-header { background: linear-gradient(135deg, #bc13fe 0%, #4d4dff 100%); padding: 24px 30px; text-align: center; }
        .ticket-header h1 { margin: 0 0 4px; font-size: 22px; font-weight: 700; color: #fff; }
        .ticket-header p { margin: 0; font-size: 13px; opacity: 0.9; color: #e0e0e0; }
        .ticket-body { padding: 24px 30px; }
        .details { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details td { padding: 8px 0; font-size: 14px; border-bottom: 1px solid #1f1f1f; }
        .details td:first-child { color: #888; font-weight: 500; width: 120px; }
        .details td:last-child { color: #fff; font-weight: 600; }
        .qr-section { text-align: center; padding: 20px 0; border-top: 2px dashed #1f1f1f; margin-top: 10px; }
        .qr-section img { width: 180px; height: 180px; }
        .qr-section p { margin: 10px 0 0; font-size: 12px; color: #888; }
        .ticket-id { text-align: center; font-size: 11px; color: #555; padding: 12px; background: #0a0a0a; }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="ticket-header">
            <h1>{{ $ticket->event->name }}</h1>
            <p>{{ $ticket->event->venue->name }} | {{ $ticket->event->start_time->format('F j, Y, g:i a') }}</p>
        </div>
        <div class="ticket-body">
            <table class="details">
                <tr><td>Ticket ID</td><td>#{{ str_pad($ticket->id, 8, '0', STR_PAD_LEFT) }}</td></tr>
                <tr><td>Attendee</td><td>{{ $ticket->user->name ?? 'Guest' }}</td></tr>
                <tr><td>Zone</td><td>{{ $ticket->seat->zone->name }}</td></tr>
                <tr><td>Seat</td><td>Row {{ $ticket->seat->row }}, Seat {{ $ticket->seat->number }}</td></tr>
                <tr><td>Price Paid</td><td>${{ number_format($ticket->price, 2) }}</td></tr>
            </table>
            <div class="qr-section">
                <img src="{{ $qrDataUri }}" alt="QR Code">
                <p>Scan this QR code at the venue entrance for verified entry</p>
            </div>
        </div>
        <div class="ticket-id">Verification: {{ substr($ticket->verification_token ?? 'N/A', 0, 16) }}... | VenueTickets &copy; {{ date('Y') }}</div>
    </div>
</body>
</html>
