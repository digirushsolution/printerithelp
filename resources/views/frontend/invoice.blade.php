<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Order Invoice</h2>
    <p><strong>Order ID:</strong> {{ $order->id }}</p>
    <p><strong>Date:</strong> {{ $order->created_at->format('d M, Y') }}</p>
    <p><strong>Address:</strong> {{ $order->address }}</p>

    <table>
        <thead>
            <tr>
                <th>Package</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $order->package->package_name ?? 'N/A' }}</td>
                <td>{{ $order->package->price }}</td>
            </tr>
        </tbody>
    </table>

    <h4>Total: ₹{{ $order->package->price }}</h4>
</body>
</html>
