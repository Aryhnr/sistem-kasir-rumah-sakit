<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $transaction->transaction_code }}</title>
    <style>
        @page { size: A4; margin: 1.5cm; }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            font-size: 11px; 
            color: #1e293b; 
            line-height: 1.4;
            margin: 0;
        }

        /* Top Header Section */
        .clinic-header { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .clinic-brand { width: 60%; }
        .clinic-brand h1 { margin: 0; font-size: 20px; color: #1e40af; text-transform: uppercase; letter-spacing: 1px; }
        .clinic-brand p { margin: 2px 0; color: #64748b; font-size: 10px; }
        
        .document-type { width: 40%; text-align: right; vertical-align: top; }
        .document-type h2 { margin: 0; font-size: 24px; font-weight: 300; color: #94a3b8; letter-spacing: 4px; }
        .document-type p { margin: 5px 0 0; font-weight: bold; color: #1e293b; font-size: 12px; }

        /* Patient & Info Grid */
        .info-section { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .info-section td { width: 50%; vertical-align: top; padding: 0; }
        .info-box { background: #f8fafc; padding: 15px; border-radius: 4px; border-left: 4px solid #1e40af; }
        .info-box table td { padding: 2px 0; border: none; font-size: 10px; }
        .label { color: #64748b; width: 90px; font-weight: bold; text-transform: uppercase; font-size: 9px; }

        /* Professional Items Table */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; table-layout: fixed; }
        .items-table th { 
            background: #1e293b; 
            color: #ffffff; 
            text-align: left; 
            padding: 10px; 
            font-size: 9px; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .items-table td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; }

        /* Alignment & Helpers */
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .text-left { text-align: left !important; }
        .font-bold { font-weight: bold; }
        .text-blue { color: #1e40af; }
        .text-muted { color: #64748b; }

        /* Financial Summary */
        .bottom-section { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .terbilang-box { width: 60%; vertical-align: top; padding-right: 40px; }
        .terbilang-title { font-size: 9px; font-weight: bold; color: #64748b; text-transform: uppercase; margin-bottom: 5px; }
        .terbilang-text { font-style: italic; background: #f1f5f9; padding: 10px; border-radius: 4px; color: #475569; }

        .totals-box { width: 40%; vertical-align: top; }
        .total-item { width: 100%; border-collapse: collapse; }
        .total-item td { padding: 5px 0; }
        .grand-total-row { border-top: 2px solid #1e40af; margin-top: 10px; padding-top: 10px; }
        .grand-total-amount { font-size: 18px; }

        /* Signature Area */
        .signature-section { margin-top: 50px; width: 100%; }
        .signature-box { float: right; width: 200px; text-align: center; }
        .signature-space { height: 70px; }
        .signature-name { border-top: 1px solid #1e293b; padding-top: 5px; font-weight: bold; }
    </style>
</head>
<body>

    <table class="clinic-header">
        <tr>
            <td class="clinic-brand">
                <h1>KLINIK PRATAMA MEDIKA</h1>
                <p>Jl. Kesehatan Raya No. 123, Jakarta Selatan</p>
                <p>Telp: (021) 555-0123 | Email: info@medikaklinik.com</p>
            </td>
            <td class="document-type">
                <h2>RECEIPT</h2>
                <p>#{{ $transaction->transaction_code }}</p>
            </td>
        </tr>
    </table>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 40px;">
        <tr>
            <td style="width: 50%; vertical-align: top; padding-right: 20px;">
                <table style="width: 100%;">
                    <tr>
                        <td style="font-size: 9px; color: #94a3b8; text-transform: uppercase; font-weight: bold; padding-bottom: 2px;">Nama Pasien</td>
                    </tr>
                    <tr>
                        <td style="font-size: 13px; font-weight: bold; color: #1e293b; padding-bottom: 12px;">{{ $transaction->patient_name }}</td>
                    </tr>
                    <tr>
                        <td style="font-size: 9px; color: #94a3b8; text-transform: uppercase; font-weight: bold; padding-bottom: 2px;">Asuransi</td>
                    </tr>
                    <tr>
                        <td style="font-size: 11px; color: #1e293b;">{{ $transaction->insurance?->name ?? 'UMUM (MANDIRI)' }}</td>
                    </tr>
                </table>
            </td>

            <td style="width: 50%; vertical-align: top; padding-left: 20px; border-left: 1px solid #f1f5f9;">
                <table style="width: 100%;">
                    <tr>
                        <td style="font-size: 9px; color: #94a3b8; text-transform: uppercase; font-weight: bold; padding-bottom: 2px;">Tanggal Transaksi</td>
                    </tr>
                    <tr>
                        <td style="font-size: 11px; color: #1e293b; padding-bottom: 12px;">{{ $transaction->payment_date->format('d F Y') }} <span style="color: #cbd5e1; margin: 0 5px;">|</span> {{ $transaction->payment_date->format('H:i') }} WIB</td>
                    </tr>
                    <tr>
                        <td style="font-size: 9px; color: #94a3b8; text-transform: uppercase; font-weight: bold; padding-bottom: 2px;">Kode Transaksi</td>
                    </tr>
                    <tr>
                        <td style="font-size: 11px; color: #1e293b; padding-bottom: 12px; font-family: monospace;">{{ $transaction->transaction_code }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th class="text-left" style="width: 40%;">Deskripsi Layanan</th>
                <th class="text-right" style="width: 15%;">Harga Satuan</th>
                <th class="text-center" style="width: 10%;">Qty</th>
                <th class="text-right" style="width: 15%;">Subtotal</th>
                <th class="text-right" style="width: 20%;">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaction->details as $d)
                <tr>
                    <td class="text-left">
                        <span class="font-bold">{{ $d->procedure?->name }}</span>
                    </td>
                    <td class="text-right text-muted">{{ number_format($d->unit_price, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $d->quantity }}</td>
                    <td class="text-right text-muted">{{ number_format($d->unit_price * $d->quantity, 0, ',', '.') }}</td>
                    <td class="text-right font-bold">{{ number_format($d->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="bottom-section">
        <tr>
            <td class="terbilang-box">
                <div class="terbilang-title">Terbilang:</div>
                <div class="terbilang-text">
                    "{{ ucfirst($transaction->total_amount_words) }} Rupiah"
                </div>
                <div style="margin-top: 20px; font-size: 9px; color: #94a3b8;">
                    * Pembayaran yang sudah dilakukan tidak dapat ditarik kembali.<br>
                    * Struk ini adalah bukti sah pelunasan biaya administrasi klinik.
                </div>
            </td>
            <td class="totals-box">
                <table class="total-item">
                    <tr>
                        <td class="text-right text-muted">Subtotal Tagihan</td>
                        <td class="text-right font-bold">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-right text-muted">Diskon / Promo</td>
                        <td class="text-right" style="color: #e11d48;">- {{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="grand-total-row">
                        <td class="text-right font-bold text-blue">TOTAL BAYAR</td>
                        <td class="text-right grand-total-amount font-bold text-blue">
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="signature-section">
        <div class="signature-box">
            <div class="date-location">
                Sidoarjo, {{ now()->translatedFormat('d F Y') }}
            </div>
            <div>Kasir,</div>
            <div class="signature-space"></div>
            <div class="signature-name">{{ $transaction->cashier?->name }}</div>
        </div>
    </div>

</body>
</html>