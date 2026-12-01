<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order #{{ $po->po_no }} - {{ $company }}</title>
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
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #333;
            background: #f8fafc;
            margin: 0;
            padding: 20px;
        }
        .po-box {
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
        .company-title {
            font-size: 18pt;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .po-title {
            font-size: 16pt;
            font-weight: bold;
            color: #d97706;
            text-align: right;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .divider {
            border-top: 2px solid #d97706;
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
        .btn-print {
            background: #d97706;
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
        <button onclick="window.print()" class="btn-print">Cetak PO (Print)</button>
        <button onclick="window.close()" class="btn-print" style="background: #64748b;">Tutup</button>
    </div>

    <div class="po-box">
        <table class="header-table">
            <tr>
                <td style="width: 55%; vertical-align: top;">
                    <div class="company-title">{{ $company }}</div>
                    <div style="font-size: 9.5pt; color: #475569;">
                        {{ $address }}<br>
                        Telp: {{ $phone }} | Email: {{ $email }}
                    </div>
                </td>
                <td style="width: 45%; vertical-align: top; text-align: right;">
                    <div class="po-title">PURCHASE ORDER</div>
                    <div style="font-size: 10pt;">
                        <strong>No. PO: {{ $po->po_no }}</strong><br>
                        Tanggal PO: {{ $po->po_date ? $po->po_date->format('d F Y') : '-' }}<br>
                        Est. Pengiriman: <strong>{{ $po->expected_delivery_date ? $po->expected_delivery_date->format('d F Y') : 'Secepatnya' }}</strong>
                    </div>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="meta-table" style="font-size: 10pt;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <span style="color: #64748b; font-size: 9pt; text-transform: uppercase;">Ditujukan Kepada Pemasok:</span><br>
                    <strong style="font-size: 11pt; color: #0f172a;">{{ $po->supplier->name }}</strong><br>
                    PIC: {{ $po->supplier->contact_person ?: '-' }}<br>
                    Telp: {{ $po->supplier->phone ?: '-' }}<br>
                    Alamat: {{ $po->supplier->address ?: '-' }}
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <span style="color: #64748b; font-size: 9pt; text-transform: uppercase;">Alamat Pengiriman (Warehouse):</span><br>
                    <strong style="font-size: 11pt; color: #0f172a;">Gudang Utama {{ $company }}</strong><br>
                    {{ $address }}<br>
                    Telp Penerima: {{ $phone }}
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th width="15%">Kode</th>
                    <th width="40%">Nama Produk / Bahan</th>
                    <th class="text-center" width="12%">Kuantitas</th>
                    <th class="text-right" width="13%">Harga Satuan</th>
                    <th class="text-right" width="15%">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($po->items as $idx => $it)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td><code>{{ $it->product?->product_code }}</code></td>
                        <td><strong>{{ $it->product?->name }}</strong></td>
                        <td class="text-center font-bold">{{ number_format((float) $it->quantity, 0, ',', '.') }} {{ $it->unit?->symbol ?? 'pcs' }}</td>
                        <td class="text-right">Rp {{ number_format((float) $it->unit_cost, 0, ',', '.') }}</td>
                        <td class="text-right font-bold">Rp {{ number_format((float) $it->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table style="width: 100%;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    @if($po->notes)
                        <div style="font-size: 9.5pt; color: #475569; border: 1px dashed #cbd5e1; padding: 10px; border-radius: 6px;">
                            <strong>Catatan Pembelian:</strong><br>
                            {{ $po->notes }}
                        </div>
                    @endif
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <table class="total-table" style="font-size: 10pt; width: 100%;">
                        <tr>
                            <td>Subtotal Barang:</td>
                            <td class="text-right">Rp {{ number_format((float) $po->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @if((float) $po->discount_amount > 0)
                            <tr>
                                <td>Diskon:</td>
                                <td class="text-right">- Rp {{ number_format((float) $po->discount_amount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        @if((float) $po->tax_amount > 0)
                            <tr>
                                <td>Pajak:</td>
                                <td class="text-right">+ Rp {{ number_format((float) $po->tax_amount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        @if((float) $po->shipping_cost > 0)
                            <tr>
                                <td>Ongkos Kirim:</td>
                                <td class="text-right">+ Rp {{ number_format((float) $po->shipping_cost, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        <tr style="border-top: 2px solid #1e293b; font-weight: bold; font-size: 11pt;">
                            <td>GRAND TOTAL:</td>
                            <td class="text-right" style="color: #d97706;">Rp {{ number_format((float) $po->grand_total, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="signature-table" style="margin-top: 40px; font-size: 10pt;">
            <tr>
                <td style="width: 40%; text-align: center;">
                    Dibuat Oleh (Purchasing),
                    <div style="height: 60px;"></div>
                    ( {{ $po->creator?->user_name ?? 'Admin Purchasing' }} )
                </td>
                <td style="width: 20%;"></td>
                <td style="width: 40%; text-align: center;">
                    Konfirmasi Pemasok,<br>
                    <strong>{{ $po->supplier->name }}</strong>
                    <div style="height: 60px;"></div>
                    ( .................................................. )<br>
                    <span style="font-size: 8.5pt; color: #64748b;">Tanda Tangan & Cap Stempel</span>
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
