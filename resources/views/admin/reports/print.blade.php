<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan {{ $payments ? 'keuangan' : 'pendaftar' }} PPDB</title>
    <style>
        body { color: #172033; font: 14px Arial, sans-serif; margin: 32px; }
        h1 { margin-bottom: 6px; } p { color: #64748b; margin-top: 0; }
        table { border-collapse: collapse; margin-top: 22px; width: 100%; }
        th, td { border: 1px solid #dbe3ed; padding: 9px; text-align: left; }
        th { background: #f0f9ff; }
        .actions { margin: 20px 0; }
        @media print { body { margin: 0; } .actions { display: none; } }
    </style>
</head>
<body>
    <div class="actions"><button onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>
    <h1>Laporan {{ $payments ? 'Keuangan' : 'Pendaftar' }} PPDB TK</h1>
    <p>Taman Ceria · Dicetak {{ now()->format('d-m-Y H:i') }}</p>
    <table>
        @if($payments)
            <thead><tr><th>Order ID</th><th>Pendaftar</th><th>Wali</th><th>Transaksi</th><th>Jumlah</th><th>Status</th><th>Tanggal bayar</th></tr></thead>
            <tbody>
                @foreach($rows as $payment)
                    <tr><td>{{ $payment->order_id }}</td><td>{{ $payment->registration->registration_number }}</td><td>{{ $payment->registration->user->name }}</td><td>{{ $payment->transaction_type }}</td><td>Rp{{ number_format($payment->amount, 0, ',', '.') }}</td><td>{{ $payment->payment_status }}</td><td>{{ $payment->paid_at?->format('d-m-Y H:i') ?? '—' }}</td></tr>
                @endforeach
            </tbody>
        @else
            <thead><tr><th>Nomor pendaftaran</th><th>Nama anak</th><th>Kelompok</th><th>Wali</th><th>Email</th><th>Status</th><th>Gelombang</th></tr></thead>
            <tbody>
                @foreach($rows as $registration)
                    <tr><td>{{ $registration->registration_number }}</td><td>{{ $registration->studentProfile?->full_name ?? '—' }}</td><td>{{ $registration->target_class }}</td><td>{{ $registration->user->name }}</td><td>{{ $registration->user->email }}</td><td>{{ $registration->status }}</td><td>{{ $registration->batch->batch_name }}</td></tr>
                @endforeach
            </tbody>
        @endif
    </table>
</body>
</html>
