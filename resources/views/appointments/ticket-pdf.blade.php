<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Ticket - {{ $appointment->reference_code }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #123f3c;
            margin: 28px;
            font-size: 12px;
        }

        .header {
            border: 1px solid #b8ddd2;
            background: #eef9f5;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
            margin: 0 0 4px;
        }

        .subtitle {
            margin: 0;
            color: #2f5c58;
        }

        .section {
            border: 1px solid #d7ebe5;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
        }

        .label {
            color: #3d6c68;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .value {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 11px;
            background: #e8f7f2;
            border: 1px solid #b8ddd2;
        }

        .footer {
            margin-top: 16px;
            font-size: 11px;
            color: #4c7370;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">Dentech Appointment Ticket</p>
        <p class="subtitle">Please present this ticket or your reference code during clinic check-in.</p>
    </div>

    <div class="section">
        <div class="label">Reference Code</div>
        <div class="value">{{ $appointment->reference_code }}</div>

        <div class="label">Status</div>
        <div class="value">
            <span class="status">{{ ucfirst(str_replace('_', ' ', $appointment->status)) }}</span>
        </div>

        <div class="label">Treatment</div>
        <div class="value">{{ $appointment->treatment }}</div>

        <div class="label">Schedule</div>
        <div class="value">{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('M d, Y h:i A') }}</div>

        <div class="label">Price</div>
        <div class="value">PHP {{ number_format($appointment->price, 2) }}</div>
    </div>

    <div class="section">
        @if($appointment->user)
            <div class="label">Booked By</div>
            <div class="value">{{ $appointment->user->name }}</div>
            <div class="label">Notification Email</div>
            <div class="value">{{ $email }}</div>
        @else
            <div class="label">Guest Name</div>
            <div class="value">{{ $appointment->guest_name }}</div>
            <div class="label">Notification Email</div>
            <div class="value">{{ $email }}</div>
        @endif

        <div class="label">Notes</div>
        <div class="value">{{ $appointment->notes ?: 'None' }}</div>
    </div>

    <p class="footer">Generated on {{ now()->format('M d, Y h:i A') }}.</p>
</body>
</html>
