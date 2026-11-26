<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
    <style>
        @page {
            margin: 2cm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.5;
        }

        .header-container {
            width: 100%;
            border-bottom: 3px double #333;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .logo-placeholder {
            float: left;
            width: 15%;
        }

        .company-details {
            float: left;
            width: 85%;
            text-align: center;
        }

        .company-details h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .company-details p {
            margin: 2px 0;
            font-size: 11px;
            color: #555;
        }

        .clearfix {
            clear: both;
        }

        .report-title {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .report-title h3 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .report-title p {
            margin: 5px 0 0 0;
            color: #666;
        }

        .meta-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .meta-table td {
            padding: 3px 0;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .data-table th {
            background-color: #4a5568;
            color: #ffffff;
            text-align: left;
            padding: 8px 10px;
            font-weight: bold;
            border: 1px solid #4a5568;
            font-size: 11px;
            text-transform: uppercase;
        }

        .data-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
        }

        .data-table tr:nth-child(even) {
            background-color: #f7fafc;
        }

        .ttd-container {
            margin-top: 40px;
            width: 100%;
        }

        .ttd-box {
            float: right;
            width: 200px;
            text-align: center;
        }

        .ttd-space {
            height: 70px;
        }

        .footer {
            position: fixed;
            bottom: -1cm;
            left: 0;
            right: 0;
            height: 20px;
            text-align: right;
            font-size: 10px;
            color: #a0aec0;
            border-top: 1px solid #e2e8f0;
            padding-top: 5px;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body>

    <div class="footer">
        Halaman <span class="page-number"></span>
    </div>

    <div class="report-title">
        <h3>LAPORAN KEUANGAN <br> USAHA LAUNDRY SEPATU</h3>
        <p>Periode Laporan: Tahun {{$selectedYear}}</p>
    </div>

    <div class="clearfix"></div>

    <table class="meta-table">
        <tr>
            <td style="width: 25%;">Dicetak Oleh</td>
            <td style="width: 5%;">:</td>
            <td>{{Auth::user()->email}}</td>
        </tr>
        <tr>
            <td style="width:25%; color: #718096;">Tanggal Cetak</td>
            <td style="width: 5%;">:</td>
            <td>{{ \Carbon\Carbon::now()->format('d F Y') }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">No</th>
                <th style="width: 20%;">Bulan</th>
                <th style="width: 45%;">Total Sepatu</th>
                <th style="width: 10%; text-align: center;">Jumlah Transaksi</th>
                <th style="width: 20%; text-align: right;">Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td style="text-align: center;">{{$loop->iteration}}</td>
                <td>{{$months[$transaction->periode]}}</td>
                <td>{{$transaction->total_shoes}} Pasang</td>
                <td style="text-align: center;">{{$transaction->total_transaction}}</td>
                <td style="text-align: right;">Rp. {{number_format($transaction->income, 0, ',', '.')}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="ttd-container">
        <div class="ttd-box">
            <p>Bandung, {{ \Carbon\Carbon::now()->format('d M Y') }}</p>
            <p><strong>Manajer Operasional</strong></p>
            <div class="ttd-space"></div>
        </div>
        <div class="clearfix"></div>
    </div>

</body>

</html>