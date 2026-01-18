<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice #{{ $order->id }} - Semira Onshop</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Courier New', Courier, monospace; /* Font struk */
            background-color: #fff;
            color: #333;
            font-size: 14px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            line-height: 24px;
        }
        .header-title {
            font-size: 24px;
            font-weight: bold;
            color: #14452F; /* Hijau Semira */
            text-transform: uppercase;
        }
        .table-items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .table-items th {
            background: #f8f9fa;
            border-bottom: 2px solid #ddd;
            text-align: left;
            padding: 10px;
        }
        .table-items td {
            border-bottom: 1px solid #eee;
            padding: 10px;
        }
        .total-section {
            margin-top: 20px;
            text-align: right;
        }
        
        /* Setting Khusus Print */
        @media print {
            .no-print { display: none !important; }
            .invoice-box { border: none; box-shadow: none; padding: 0; }
            body { margin: 0; padding: 0; }
        }
    </style>
</head>
<body>

    <div class="text-center mt-3 mb-3 no-print">
        <button onclick="window.print()" class="btn btn-primary fw-bold me-2">Cetak Nota</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>

    <div class="invoice-box">
        <div class="row mb-4 border-bottom pb-3">
            <div class="col-8">
                <div class="header-title">SEMIRA ONSHOP</div>
                <small>Pusat Belanja Sembako Hemat & Terpercaya</small><br>
                <small>Kantor Pusat Semira, Jl. Semangka No. 123, Waluhjangan, Indonesia</small><br>
                <small>WA: 0812-3456-7890</small>
            </div>
            <div class="col-4 text-end">
                <h5 class="fw-bold mb-0">INVOICE</h5>
                <p class="mb-0">#{{ $order->id }}</p>
                <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <strong>Kepada Yth:</strong><br>
                {{ $order->user->name }}<br>
                {{ $order->phone }}<br>
                {{ $order->address }}
            </div>
            <div class="col-6 text-end">
                <strong>Metode Pembayaran:</strong><br>
                @if($order->payment_method == 'cash_on_delivery')
                    Bayar Ditempat (COD)
                @else
                    Transfer Bank (Lunas)
                @endif
                <br>
                <strong>Status:</strong> {{ strtoupper($order->status) }}
            </div>
        </div>

        <table class="table-items">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end">Rp {{ number_format($item->subtotal / $item->quantity, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <div class="row justify-content-end">
                <div class="col-md-5">
                    <table class="table table-borderless table-sm text-end">
                        <tr>
                            <td>Subtotal:</td>
                            <td class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Ongkir:</td>
                            <td>Rp 0</td> </tr>
                        <tr class="border-top">
                            <th class="fs-5">TOTAL BAYAR:</th>
                            <th class="fs-5 text-success">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="text-center mt-5 pt-3 border-top">
            <p class="mb-1 fw-bold">Terima Kasih Telah Berbelanja!</p>
            <small class="text-muted">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan kecuali cacat.</small>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Uncomment baris di bawah jika ingin langsung nge-print saat dibuka
            // window.print();
        }
    </script>
</body>
</html>