<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $order->order_no }} - {{ $company }}</title>
    <style>
        @page {
            size: 58mm auto;
            margin: 0;
        }
        @media print {
            body {
                width: 58mm;
                margin: 0;
                padding: 4px;
            }
            .no-print {
                display: none !important;
            }
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            background: #fff;
            width: 58mm;
            max-width: 58mm;
            margin: 0 auto;
            padding: 8px 4px;
            box-sizing: border-box;
            line-height: 1.25;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }
        .header {
            margin-bottom: 6px;
        }
        .header h1 {
            font-size: 13px;
            font-weight: bold;
            margin: 0 0 2px 0;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 9px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .item-row td {
            word-break: break-word;
        }
        .blend-sub {
            font-size: 9px;
            color: #333;
            padding-left: 6px;
        }
        .totals td {
            padding: 1px 0;
        }
        .footer {
            margin-top: 8px;
            font-size: 9px;
            text-align: center;
        }
        .btn-print {
            background: #2563eb;
            color: #fff;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 10px;">
        <button onclick="window.print()" class="btn-print">Cetak Struk (Print)</button>
        <button onclick="window.close()" class="btn-print" style="background: #64748b;">Tutup</button>
    </div>

    <div class="header text-center">
        <h1>{{ $company }}</h1>
        @if(!empty($address))
            <p>{{ $address }}</p>
        @endif
        @if(!empty($phone))
            <p>Telp/WA: {{ $phone }}</p>
        @endif
    </div>

    <div class="divider"></div>

    <table style="font-size: 9px;">
        <tr>
            <td>No: {{ $order->order_no }}</td>
            <td class="text-right">{{ $order->created_at ? date('d/m/y H:i', strtotime((string) $order->created_at)) : '-' }}</td>
        </tr>
        <tr>
            <td>Kasir: {{ $order->user?->user_name ?? 'Kasir' }}</td>
            <td class="text-right">{{ $order->customer_name ?: ($order->customer?->customer_name ?? 'Umum') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        @foreach($order->items as $item)
            <tr class="item-row">
                <td colspan="2" class="bold">{{ $item->product_name }}</td>
            </tr>
            <tr>
                <td style="padding-left: 4px;">
                    {{ number_format((float) $item->quantity, 0, ',', '.') }} {{ $item->unit_symbol ?? 'pcs' }} x {{ number_format((float) $item->unit_price, 0, ',', '.') }}
                </td>
                <td class="text-right bold">
                    Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
            @if($item->components && $item->components->count() > 0)
                @foreach($item->components as $c)
                    <tr>
                        <td colspan="2" class="blend-sub">
                            - {{ $c->product?->name ?? 'Bahan' }}: {{ number_format((float) $c->qty_used, 1, ',', '.') }} {{ $c->product?->baseUnit?->symbol ?? '' }}
                        </td>
                    </tr>
                @endforeach
            @endif
        @endforeach
    </table>

    <div class="divider"></div>

    <table class="totals">
        <tr>
            <td>Subtotal:</td>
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
                <td>Pajak:</td>
                <td class="text-right">+ Rp {{ number_format((float) $order->tax_amount, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr class="bold" style="font-size: 11px;">
            <td>TOTAL:</td>
            <td class="text-right">Rp {{ number_format((float) $order->grand_total, 0, ',', '.') }}</td>
        </tr>
        <tr class="divider"><td colspan="2"></td></tr>
        @foreach($order->payments as $pay)
            <tr>
                <td style="text-transform: uppercase;">Bayar ({{ $pay->method }}):</td>
                <td class="text-right">Rp {{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        @if((float) $order->change_amount > 0)
            <tr class="bold">
                <td>Kembalian:</td>
                <td class="text-right">Rp {{ number_format((float) $order->change_amount, 0, ',', '.') }}</td>
            </tr>
        @endif
    </table>

    <div class="divider"></div>

    <div class="footer">
        <p>{{ $footerNote }}</p>
        <p style="font-size: 8px; color: #555; margin-top: 4px;">Powered by SalimApps Perfume POS</p>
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
