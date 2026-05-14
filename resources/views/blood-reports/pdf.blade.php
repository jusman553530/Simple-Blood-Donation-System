<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Blood Inventory Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #dc2626;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #dc2626;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #666;
            margin: 5px 0 0 0;
        }
        .summary-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
        }
        .summary-grid {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .summary-item {
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
            width: 23%;
        }
        .summary-item h3 {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        .summary-item p {
            margin: 5px 0 0 0;
            font-size: 24px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #dc2626;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .low-stock {
            color: #dc2626;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Blood Inventory Report</h1>
        <p>Blood Donation Management System</p>
        <p>Date Generated: {{ date('F d, Y') }}</p>
    </div>

    <div class="summary-grid">
        <div class="summary-item">
            <h3>Total Records</h3>
            <p style="color: #2563eb;">{{ $totalRecords }}</p>
        </div>
        <div class="summary-item">
            <h3>Total Bags</h3>
            <p style="color: #16a34a;">{{ $totalBags }}</p>
        </div>
        <div class="summary-item">
            <h3>Available</h3>
            <p style="color: #16a34a;">{{ $availableBags }}</p>
        </div>
        <div class="summary-item">
            <h3>Used</h3>
            <p style="color: #2563eb;">{{ $usedBags }}</p>
        </div>
    </div>

    <div class="summary-box">
        <h3 style="color: #dc2626; margin-top: 0;">⚠ Expired Blood Bags: {{ $expiredBags }}</h3>
    </div>

    <h2>Blood Type Summary Table</h2>
    
    <table>
        <thead>
            <tr>
                <th>Blood Type</th>
                <th>Total Bags</th>
                <th>Available</th>
                <th>Used</th>
                <th>Expired</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bloodTypeSummary as $type => $data)
                <tr>
                    <td><strong>{{ $type }}</strong></td>
                    <td>{{ $data['total_bags'] }}</td>
                    <td class="@if($data['available'] <= 2 && $data['total_bags'] > 0) low-stock @endif">
                        {{ $data['available'] }}
                    </td>
                    <td>{{ $data['used'] }}</td>
                    <td>{{ $data['expired'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>This is a computer-generated report. Printed on {{ date('F d, Y') }} at {{ date('H:i:s') }}</p>
        <p>Blood Donation Management System © {{ date('Y') }}</p>
    </div>
</body>
</html>