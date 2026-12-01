<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Penerimaan Barang #{{ $grn->grn_no }} - {{ $company }}</title>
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
        .grn-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #e2e8f0;
            background: #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            line-height: 1.4;
        }
        .header-table, .meta-table, .items-table, .signature-table {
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
        .doc-title {
            font-size: 16pt;
            font-weight: bold;
            color: #059669;
            text-align: right;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .divider {
            border-top: 2px solid #059669;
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
        .btn-print {
            background: #059669;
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
        <button onclick="window.print()" class="btn-print">Cetak GRN (Print)</button>
        <button onclick="window.close()" class="btn-print" style="background: #64748b;">Tutup</button>
    </div>

    <div class="grn-box">
        <table class="header-table">
            <tr>
                <td style="width: 55%; vertical-align: top;">
                    <div class="company-title">{{ $company }}</div>
                    <div style="font-size: 9.5pt; color: #475569;">
                        {{ $address }}<br>
                        Telp: {{ $phone }}
                    </div>
                </td>
                <td style="width: 45%; vertical-align: top; text-align: right;">
                    <div class="doc-title">BUKTI PENERIMAAN BARANG</div>
                    <div style="font-size: 10pt;">
                        <strong>No. GRN: {{ $grn->grn_no }}</strong><br>
                        Tanggal Terima: {{ $grn->receipt_date ? $grn->receipt_date->format('d F Y') : '-' }}<br>
                        No. PO: <strong>{{ $grn->purchaseOrder ? $grn->purchaseOrder->po_no : '-' }}</strong>
                    </div>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="meta-table" style="font-size: 10pt;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <span style="color: #64748b; font-size: 9pt; text-transform: uppercase;">Diterima Dari Pemasok:</span><br>
                    <strong style="font-size: 11pt; color: #0f172a;">{{ $grn->supplier->name }}</strong><br>
                    Telp: {{ $grn->supplier->phone ?: '-' }}<br>
                    Alamat: {{ $grn->supplier->address ?: '-' }}
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <span style="color: #64748b; font-size: 9pt; text-transform: uppercase;">Referensi Dokumen Pengantar:</span><br>
                    No. Surat Jalan Pengantar: <strong>{{ $grn->supplier_delivery_note ?: '-' }}</strong><br>
                    No. Faktur / Invoice: <strong>{{ $grn->supplier_invoice_no ?: '-' }}</strong><br>
                    Jatuh Tempo: {{ $grn->due_date ? $grn->due_date->format('d F Y') : 'Tunai Langsung' }}
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>\n                    <th width="15%">Kode</th>
                    <th width="35%">Nama Produk / Bahan</th>
                    <th class="text-center" width="12%">Kuantitas</th>
                    <th width="15%">Kondisi Fisik</th>
                    <th width="18%">Lot / Batch</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grn->items as $idx => $it)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td><code>{{ $it->product?->product_code }}</code></td>
                        <td><strong>{{ $it->product?->name }}</strong></td>
                        <td class="text-center font-bold">{{ number_format((float) $it->quantity, 0, ',', '.') }} {{ $it->unit?->symbol ?? 'pcs' }}</td>
                        <td>
                            @if($it->condition === 'good')
                                Baik / Segel Utuh
                            @elseif($it->condition === 'seal_broken')
                                Segel Terbuka
                            @else
                                Rusak / Bocor
                            @endif
                        </td>
                        <td>{{ $it->batch_no ?: '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($grn->notes)
            <div style="font-size: 9.5pt; color: #475569; border: 1px dashed #cbd5e1; padding: 10px; border-radius: 6px; margin-bottom: 25px;">
                <strong>Catatan Penerima Gudang:</strong><br>
                {{ $grn->notes }}
            </div>
        @endif

        <table class="signature-table" style="margin-top: 30px; font-size: 10pt;">
            <tr>
                <td style="width: 40%; text-align: center;">
                    Diserahkan Oleh (Kurir / Supplier),
                    <div style="height: 60px;"></div>
                    ( .................................................. )
                </td>
                <td style="width: 20%;"></td>
                <td style="width: 40%; text-align: center;">
                    Diterima Oleh (Gudang),
                    <div style="height: 60px;"></div>
                    ( {{ $grn->receiver?->user_name ?? 'Admin Gudang' }} )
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
