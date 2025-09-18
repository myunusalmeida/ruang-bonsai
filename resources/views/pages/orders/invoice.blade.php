<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .invoice-header {
            margin-bottom: 20px;
        }

        .invoice-header h1 {
            margin: 0;
            font-size: 24px;
        }

        .invoice-info {
            margin-bottom: 30px;
        }

        .invoice-info p {
            margin: 5px 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }

        .total-section {
            margin-top: 20px;
            float: right;
            width: 300px;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="invoice-header">
        <h1>Invoice #{{ $order->id }}</h1>
        <p>Tanggal: {{ $order->created_at->format('d M Y') }}</p>
    </div>

    <div class="invoice-info">
        <div style="float: left; width: 50%;">
            <h3>Informasi Pelanggan</h3>
            <p>{{ $order->user->name }}</p>
            <p>{{ $order->user->email }}</p>
        </div>
        <div style="float: right; width: 50%;">
            <h3>Alamat Pengiriman</h3>
            <p>{{ $order->recipient_name }}</p>
            <p>{{ $order->shipping_address }}</p>
            <p>{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
            <p>Telp: {{ $order->phone_number }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->details as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <table style="width: 100%;">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Ongkos Kirim:</td>
                <td class="text-right">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
            </tr>
            <tr style="font-weight: bold; border-top: 1px solid #000;">
                <td>Total:</td>
                <td class="text-right">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div style="clear: both;"></div>

    <div class="footer">
        <p>Terima kasih telah berbelanja dengan kami</p>
    </div>
</body>

</html>
