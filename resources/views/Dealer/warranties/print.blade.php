<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dealer Warranty Report</title>
    <style>
        body{font-family:Arial,sans-serif;color:#0f172a;margin:32px}
        h1{margin-bottom:6px}p{color:#475569;margin-top:0}table{width:100%;border-collapse:collapse;margin-top:24px}
        th,td{border:1px solid #cbd5e1;padding:10px;text-align:left;font-size:12px;vertical-align:top}th{background:#e2e8f0}
        .meta{display:flex;gap:20px;flex-wrap:wrap}.meta div{font-size:13px}
        @media print{.print-btn{display:none}}
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
    <h1>Dealer Warranty Report</h1>
    <p>Generated on {{ $generatedAt->format('d M Y h:i A') }}</p>
    <div class="meta">
        <div><strong>Dealer:</strong> {{ $dealer->business_name ?: $dealer->name }}</div>
        <div><strong>Email:</strong> {{ $dealer->business_email ?: $dealer->email }}</div>
        <div><strong>Total Records:</strong> {{ $warranties->count() }}</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Warranty ID</th>
                <th>Product</th>
                <th>Customer</th>
                <th>Purchase</th>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($warranties as $warranty)
                <tr>
                    <td>{{ $warranty->warranty_id }}</td>
                    <td>{{ $warranty->product_name }}<br>{{ $warranty->product_serial_number }}</td>
                    <td>{{ $warranty->customer_name }}<br>{{ $warranty->customer_mobile_number }}</td>
                    <td>{{ optional($warranty->purchase_date)->format('d M Y') }}</td>
                    <td>{{ optional($warranty->warranty_start_date)->format('d M Y') }}</td>
                    <td>{{ optional($warranty->warranty_end_date)->format('d M Y') }}</td>
                    <td>{{ ucfirst($warranty->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
