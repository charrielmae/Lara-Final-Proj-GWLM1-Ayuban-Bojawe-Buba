<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue slip {{ $appointment->appointment_code }}</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; max-width: 300px; margin: 24px auto; color: #1f1318; }
        .number { font-size: 80px; font-weight: bold; margin: 8px 0; }
        p { margin: 6px 0; }
        button { margin-top: 20px; padding: 8px 16px; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <strong>A•H•C Medical Clinic</strong>
    <p>{{ $appointment->date_label }}</p>
    <p>Queue number</p>
    <div class="number">{{ $appointment->queue_number }}</div>
    <p><strong>{{ $appointment->patient_name }}</strong></p>
    <p>{{ $appointment->appointment_code }}</p>
    <p>{{ $appointment->doctor_name }}</p>
    <p>{{ $appointment->time_label }}</p>
    <p>Checked in {{ $appointment->checked_in_at->format('g:i A') }}</p>
    <button onclick="window.print()">Print</button>
</body>
</html>
