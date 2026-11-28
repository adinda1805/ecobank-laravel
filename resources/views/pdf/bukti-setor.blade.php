<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Setor {{ $setor->kode_transaksi }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            margin: 0;
            padding: 10px;
            background: #ffffff;
        }
        .card {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
        }
        .brand-bar {
            background-color: #064e3b;
            color: #ffffff;
            padding: 10px 12px;
            text-align: center;
        }
        .brand-title {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .brand-sub {
            font-size: 9px;
            color: #a7f3d0;
            margin-top: 2px;
        }
        .accent-strip {
            height: 3px;
            background-color: #10b981;
        }
        .section {
            padding: 10px 12px;
            border-bottom: 1px dashed #cbd5e1;
            text-align: center;
        }
        .meta-code {
            font-size: 9.5px;
            font-weight: bold;
            color: #047857;
            margin-bottom: 4px;
        }
        .meta-date {
            font-size: 8.5px;
            color: #64748b;
        }
        .label-muted {
            font-size: 8.5px;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.4px;
        }
        .value-strong {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        .value-sub {
            font-size: 9px;
            color: #475569;
            margin-top: 2px;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.items th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 8.5px;
            text-transform: uppercase;
            padding: 6px 4px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #cbd5e1;
            text-align: center;
        }
        table.items td {
            padding: 7px 4px;
            font-size: 9.5px;
            color: #0f172a;
            border-bottom: 1px dashed #e2e8f0;
            text-align: center;
        }
        .summary-box {
            background-color: #ecfdf5;
            padding: 9px 12px;
            border-top: 1px solid #a7f3d0;
        }
        table.summary {
            width: 100%;
            border-collapse: collapse;
        }
        table.summary td {
            padding: 3px 4px;
            font-size: 9.5px;
            text-align: center;
        }
        .highlight-val {
            font-size: 11px;
            font-weight: bold;
            color: #047857;
        }
        .footer-note {
            text-align: center;
            font-size: 8px;
            color: #64748b;
            padding: 7px 10px;
            background-color: #f8fafc;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand-bar">
            <div class="brand-title">ECOBANK PRO</div>
            <div class="brand-sub">Bukti Transaksi Setor Sampah</div>
        </div>
        <div class="accent-strip"></div>

        <div class="section">
            <div class="meta-code">{{ $setor->kode_transaksi }}</div>
            <div class="meta-date">Tanggal Setor: {{ $setor->tanggal_setor }}</div>
        </div>

        <div class="section">
            <div class="label-muted">Nasabah</div>
            <div class="value-strong">{{ $setor->nasabah->name }}</div>
            <div class="value-sub">{{ $setor->nasabah->alamat ?? '-' }}</div>
            <div class="value-sub">Petugas: {{ $setor->admin->name ?? '-' }}</div>

            <table class="items">
                <thead>
                    <tr>
                        <th>Sampah</th>
                        <th>Berat (Kg)</th>
                        <th>Harga/Kg</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $setor->sampah->nama_sampah }} ({{$setor->sampah->kategori }})</td>
                        <td>{{ number_format((float) $setor->berat_kg, 2, '.', '') }}</td>
                        <td>{{ number_format((float) $setor->harga_satuan, 0, '', '') }}</td>
                        <td>{{ number_format((float) $setor->total_rp, 0, '', '') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="summary-box">
            <table class="summary">
                <tr>
                    <td><strong>Eco-Poin Didapat</strong></td>
                    <td><span
