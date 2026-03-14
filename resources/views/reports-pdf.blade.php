<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>EHR Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        h1,h2,h3 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 1em; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h1>EHR Report</h1>
    <p><strong>Total Consultations:</strong> {{ $totalConsultations }}</p>
    <p><strong>Completion Rate:</strong> {{ $completionRate }}%</p>

    <h2>Consultation Categories</h2>
    <ul>
        @foreach($categories as $category => $count)
            <li>{{ $category }}: {{ $count }}</li>
        @endforeach
    </ul>

    <h2>Consultation Details</h2>
    <table>
        <thead>
            <tr>
                <th>Patient</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Chief Complaint</th>
                <th>Doctor Notes</th>
                <th>BP</th>
                <th>HR</th>
                <th>Temp</th>
            </tr>
        </thead>
        <tbody>
            @foreach($consultations as $c)
                <tr>
                    <td>{{ $c['patient_name'] }}</td>
                    <td>{{ $c['date'] }}</td>
                    <td>{{ $c['time'] }}</td>
                    <td>{{ $c['status'] }}</td>
                    <td>{{ $c['chief_complaint'] }}</td>
                    <td>{{ $c['doctor_notes'] }}</td>
                    <td>{{ $c['blood_pressure'] }}</td>
                    <td>{{ $c['heart_rate'] }}</td>
                    <td>{{ $c['temperature'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>