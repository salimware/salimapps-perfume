<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur #{{ $order->order_no }} - {{ $company }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
                background: #fff;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-after: always;
            }
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #333;
            background: #f8fafc;
            margin: 0;
            padding: 20px;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #e2e8f0;
            background: #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            line-height: 1.4;
        }
        .header-table, .meta-table, .items-table, .total-table, .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: top;
        }
        .company-title {
            font-size: 18pt;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .invoice-title {
            font-size: 16pt;
            font-weight: bold;
            color: #0284c7;
            text-align: right;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .divider {
            border-top: 2px solid #0284c7;
            margin: 14px 0 20px 0;
        }
        .items-table {
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .items-table th {
            background: #f1f5f9;
            color: #1e293b;
            font-weight: bold;
            border-top: 1px solid #cbd5e1;
            border-bottom: 2px solid #94a3b8;
            padding: 8px 10px;
            text-align: left;
            font-size: 10pt;
        }
        .items-table td {
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 10px;
            font-size: 10pt;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .font-bold { font-weight: bold; }
        .total-box {
            width: 50%;
            margin-left: auto;
        }
        .total-box table td {
            padding: 4px 8px;
            font-size: 10pt;
        }
        .bank-box {
            border: 1px dashed #94a3b8;
            padding: 10px 14px;
            border-radius: 6px;
            background: #f8fafc;
            font-size: 9.5pt;
            margin-top: 20px;
        }
        .btn-print {
            background: #2563eb;
            color: #fff;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="no-print" style="max-width: 800px; margin: 0 auto 15px auto; text-align: right;">
        <button onclick="window.print()" class="btn-print">Cetak Faktur (Print)</button>
        <button onclick="window.close()" class="btn-print" style="background: #64748b;">Tutup</button>
    </div>

    <div class="invoice-box">
        <!-- Header: Kop Perusahaan & Judul Invoice -->
        <table class="header-table">
            <tr>
                <td style="width: 55%;">
                    <div class="company-title">{{ $company }}</div>
                    <div style="font-size: 9.5pt; color: #475569;">
                        {{ $address }}<br>
                        Telp/WA: {{ $phone }} | Email: {{ $email }}
                    </div>
                </td>
                <td style="width: 45%; text-align: right;">
                    <div class="invoice-title">FAKTUR PENJUALAN</div>
                    <div style="font-size: 10pt;">
                        <strong>No: {{ $order->order_no }}</strong><br>
                        @if($order->reference_no)
                            <span style="font-size: 9pt; color: #64748b;">No. PO: {{ $order->reference_no }}</span><br>
                        @endif
                        Tanggal: {{ $order->order_date ? $order->order_date->format('d F Y') : '-' }}<br>
                        Jatuh Tempo: <strong>{{ $order->due_date ? $order->due_date->format('d F Y') : 'Tunai Langsung' }}</strong>
                    </div>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <!-- Info Penerima / Pelanggan Reseller -->
        <table class="meta-table" style="font-size: 10pt;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <span style="color: #64748b; font-size: 9pt; text-transform: uppercase;">Ditujukan Kepada Yth:</span><br>
                    <strong style="font-size: 11pt; color: #0f172a;">{{ $order->customer_name }}</strong><br>
                    {{ $order->customer?->address ?? ($order->shipping_address ?? '-') }}<br>
                    Telp: {{ $order->customer?->phone ?? '-' }}
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <span style="color: #64748b; font-size: 9pt; text-transform: uppercase;">Alamat & Info Pengiriman:</span><br>
                    {{ $order->shipping_address ?? '-' }}<br>
                    Ekspedisi: <strong>{{ $order->expedition ?? 'Kurir Toko' }}</strong><br>
                    No. Resi: {{ $order->tracking_no ?? '-' }}
                </td>
            </tr>
        </table>

        <!-- Tabel Rincian Barang -->
        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th width="15%">Kode</th>
                    <th width="40%">Nama Produk / Aroma</th>
                    <th class="text-center" width="12%">Qty</th>
                    <th class="text-right" width="13%">Harga</th>
                    <th class="text-right" width="15%">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $idx => $it)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td><code>{{ $it->product_code }}</code></td>
                        <td>
                            <strong>{{ $it->product_name }}</strong>
                            @if($it->bottle_label)
                                <div style="font-size: 8.5pt; color: #64748b;">{{ $it->bottle_label }}</div>
                            @endif
                        </td>
                        <td class="text-center">{{ number_format((float) $it->quantity, 0, ',', '.') }} {{ $it->unit_symbol }}</td>
                        <td class="text-right">{{ number_format((float) $it->unit_price, 0, ',', '.') }}</td>
                        <td class="text-right font-bold">{{ number_format((float) $it->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Ringkasan Total & Bank Account Box -->
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <div class="bank-box">
                        <strong>Rekening Pembayaran Bank:</strong><br>
                        {{ $bankInfo }}<br>
                        <span style="font-size: 8.5pt; color: #64748b;">Mohon cantumkan No. Faktur saat transfer & konfirmasi via WA.</span>
                    </div>
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <table class="total-table" style="font-size: 10pt;">
                        <tr>
                            <td>Subtotal Barang:</td>
                            <td class="text-right">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @if((float) $order->discount_amount > 0)
                            <tr>
                                <td>Diskon:</td>
                                <td class="text-right">- Rp {{ number_format((float) $order->discount_amount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        @if((float) $order->tax_amount > 0)
                            <tr>
                                <td>Pajak / PPN:</td>
                                <td class="text-right">+ Rp {{ number_format((float) $order->tax_amount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        @if((float) $order->shipping_cost > 0)
                            <tr>
                                <td>Ongkos Kirim:</td>
                                <td class="text-right">+ Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        <tr style="border-top: 2px solid #1e293b; font-weight: bold; font-size: 11pt;">
                            <td>TOTAL FAKTUR:</td>
                            <td class="text-right">Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Sudah Dibayar:</td>
                            <td class="text-right" style="color: #059669; font-weight: bold;">Rp {{ number_format((float) $order->paid_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr style="border-top: 1px dashed #94a3b8; font-weight: bold; font-size: 11pt; color: #dc2626;">
                            <td>SISA TAGIHAN:</td>
                            <td class="text-right">Rp {{ number_format((float) $order->remaining_balance, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Kolom Tanda Tangan -->
        <table class="signature-table" style="margin-top: 40px; font-size: 10pt;">
            <tr>
                <td style="width: 40%; text-align: center;">
                    Penerima / Toko Reseller,
                    <div style="height: 60px;"></div>
                    ( .................................................. )<br>
                    <span style="font-size: 8.5pt; color: #64748b;">Tanda tangan & Cap Stempel</span>
                </td>
                <td style="width: 20%;"></td>
                <td style="width: 40%; text-align: center;">
                    Hormat Kami,<br>
                    <strong>{{ $company }}</strong>
                    <div style="height: 60px;"></div>
                    ( .................................................. )<br>
                    <span style="font-size: 8.5pt; color: #64748b;">Bagian Penjualan Grosir</span>
                </td>
            </tr>
        </table>
    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 300);
        });
    </script>
</body>
</html>
