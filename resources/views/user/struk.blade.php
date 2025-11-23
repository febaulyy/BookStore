@if ($transaksi->status !== 'pending')
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian</title>

    <style>
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .wrapper {
            max-width: 750px;
            margin: auto;
            background: #ffffff;
            border-radius: 10px;
            padding: 28px 32px;
            border: 1px solid #e0e0e0;
        }

        .title {
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 4px;
            color: #202020;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            color: #777;
            margin-bottom: 20px;
        }

        .section {
            margin-top: 18px;
        }

        .section h3 {
            font-size: 15px;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        .info-box {
            border: 1px solid #e5e7eb;
            padding: 12px 15px;
            border-radius: 6px;
            background: #fafafa;
        }

        .info-box p {
            margin: 4px 0;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            font-size: 13px;
        }

        th {
            text-align: left;
            background: #ececec;
            padding: 8px;
            font-weight: 600;
            color: #333;
            border-bottom: 1px solid #dcdcdc;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #f0f0f0;
        }

        .total {
            font-weight: 700;
            background: #f7f7f7;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            margin-top: 28px;
            color: #666;
        }

        .stamp {
            margin-top: 18px;
            padding: 10px;
            background: #eef7ff;
            border-left: 4px solid #3b82f6;
            font-size: 13px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <div class="wrapper">

        <div class="title">Struk Pembelian</div>
        <div class="subtitle">Transaksi #{{ $transaksi->id }}</div>

        <div class="section">
            <h3>Data Pembeli</h3>
            <div class="info-box">
                <p>Nama: {{ $transaksi->user->name }}</p>
                <p>Alamat: {{ $transaksi->alamat }}</p>
                <p>Telepon: {{ $transaksi->telepon }}</p>
                <p>Metode Pembayaran: {{ ucfirst($transaksi->metode_pembayaran) }}</p>
                <p>Status Transaksi: {{ ucfirst($transaksi->status) }}</p>
            </div>
        </div>

        <div class="section">
            <h3>Detail Produk</h3>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>

                    @php $total = 0; @endphp
                    @foreach ($transaksi->items as $item)
                        @php
                            $subtotal = $item->harga * $item->jumlah;
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>{{ $item->produk->nama }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach

                    <tr class="total">
                        <td colspan="3">Total Pembayaran</td>
                        <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="stamp">
            Transaksi sudah diverifikasi dan berhasil diproses.
        </div>
        
    </div>

</body>
</html>

@else
    <div style="
        max-width: 500px;
        margin: 70px auto;
        background: #fff7f0;
        padding: 28px;
        border-radius: 12px;
        border-left: 5px solid #ff9900;
        font-family: 'Poppins', sans-serif;
        text-align: center;
        box-shadow: 0 0 8px rgba(0,0,0,0.06);
    ">
        <h2 style="color:#b45309; font-weight:700; margin-bottom:10px;">Menunggu Pembayaran</h2>
        <p style="color:#92400e; font-size:14px;">
            Transaksi #{{ $transaksi->id }} masih dalam status <strong>PENDING</strong>.
            Struk akan tersedia setelah pembayaran dikonfirmasi.
        </p>

        <div style="
            margin-top:18px;
            padding:12px;
            background:#fff3e0;
            border-radius:8px;
            border:1px solid #ffcf8b;
            font-size:13px;
            color:#8a4b00;
        ">
            Silakan selesaikan pembayaran terlebih dahulu untuk melanjutkan.
        </div>
    </div>
@endif
