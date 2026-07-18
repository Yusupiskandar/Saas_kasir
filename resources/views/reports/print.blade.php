<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Belanja - {{ $transaction->invoice_number }}</title>
    <style>
        @page {
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 8mm 6mm;
            width: 80mm; /* Standard receipt paper width */
            box-sizing: border-box;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .double-divider {
            border-top: 3px double #000;
            margin: 8px 0;
        }

        .header {
            margin-bottom: 12px;
        }

        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
            text-transform: uppercase;
        }

        .header p {
            margin: 2px 0;
            font-size: 10px;
        }

        .meta-info {
            font-size: 11px;
            margin-bottom: 8px;
        }

        .meta-info table {
            width: 100%;
        }

        .meta-info td {
            padding: 1px 0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        .summary-table {
            width: 100%;
            margin-top: 8px;
        }

        .summary-table td {
            padding: 2px 0;
        }

        .footer {
            margin-top: 15px;
            font-size: 10px;
        }

        @media print {
            body {
                width: 80mm;
                padding: 4mm;
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 15px; text-align: center;">
        <button onclick="window.print()" style="padding: 6px 12px; background: #3b82f6; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-family: sans-serif; font-size: 12px; font-weight: bold;">Cetak Struk</button>
        <button onclick="window.close()" style="padding: 6px 12px; background: #ef4444; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-family: sans-serif; font-size: 12px; font-weight: bold; margin-left: 5px;">Tutup</button>
    </div>

    <div class="receipt">
        <!-- Header -->
        <div class="header text-center">
            <h2>{{ $transaction->shop->name }}</h2>
            @if($transaction->shop->address)
                <p>{{ $transaction->shop->address }}</p>
            @endif
            @if($transaction->shop->phone)
                <p>Telp: {{ $transaction->shop->phone }}</p>
            @endif
        </div>

        <div class="divider"></div>

        <!-- Meta Info -->
        <div class="meta-info">
            <table>
                <tr>
                    <td>No. Struk:</td>
                    <td class="text-right font-mono">{{ $transaction->invoice_number }}</td>
                </tr>
                <tr>
                    <td>Tanggal:</td>
                    <td class="text-right">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td>Kasir:</td>
                    <td class="text-right">{{ $transaction->user->name ?? 'Kasir' }}</td>
                </tr>
                @if($transaction->customer_name)
                    <tr>
                        <td>Pelanggan:</td>
                        <td class="text-right">{{ $transaction->customer_name }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="divider"></div>

        <!-- Items -->
        <table class="items-table">
            <tbody>
                @foreach($transaction->items as $item)
                    <tr>
                        <td colspan="2" class="bold">{{ $item->product_name }}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 10px; font-size: 11px;">
                            {{ $item->quantity }} x {{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td class="text-right font-mono" style="font-size: 11px;">
                            {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <!-- Summary -->
        <table class="summary-table">
            <tr>
                <td>Subtotal</td>
                <td class="text-right font-mono">{{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($transaction->discount > 0)
                <tr>
                    <td>Diskon Potongan</td>
                    <td class="text-right font-mono">-{{ number_format($transaction->discount, 0, ',', '.') }}</td>
                </tr>
            @endif
            @if($transaction->tax > 0)
                <tr>
                    <td>Pajak (PPN {{ $transaction->ppn_rate ?? 11 }}%)</td>
                    <td class="text-right font-mono">{{ number_format($transaction->tax, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr class="bold">
                <td>Total Tagihan</td>
                <td class="text-right font-mono">{{ number_format($transaction->total, 0, ',', '.') }}</td>
            </tr>
            <tr class="divider-row">
                <td colspan="2"><div class="divider" style="margin: 4px 0;"></div></td>
            </tr>
            <tr>
                <td>Bayar Tunai</td>
                <td class="text-right font-mono">{{ number_format($transaction->payment_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="bold">
                <td>Kembalian</td>
                <td class="text-right font-mono">{{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="double-divider"></div>

        <!-- Footer -->
        <div class="footer text-center">
            <p class="bold">TERIMA KASIH</p>
            <p>Atas Kunjungan Anda</p>
            <p style="margin-top: 8px; font-style: italic;">Struk ini adalah bukti pembayaran sah</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                window.close();
            };
        }
    </script>
</body>
</html>
