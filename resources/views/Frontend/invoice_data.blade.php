<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Invoice BMKG</title>

<style>

@page {
    size: A4 portrait;
    margin: 25mm 20mm 25mm 20mm;
}

body {
    font-family: "Times New Roman", Times, serif;
    font-size: 12px;
    margin: 0;
    color: #000;
}

.container {
    width: 100%;
}

/* =========================================
   HEADER / KOP SURAT
========================================= */

.header {
    border-bottom: 3px solid #000;
    padding-bottom: 8px;
    margin-bottom: 28px;
}

.header table {
    width: 100%;
    border-collapse: collapse;
}

.logo {
    width: 85px;
}

.kop-title {
    font-family: "Times New Roman", Times, serif;
    font-size: 18px;
    font-weight: bold;
    text-transform: uppercase;
    line-height: 1.2;
    text-align: center;
}

.kop-subtitle {
    font-family: "Times New Roman", Times, serif;
    font-size: 18px;
    font-weight: bold;
    text-transform: uppercase;
    line-height: 1.2;
    margin-top: 4px;
    text-align: center;
}

.kop-address {
    margin-top: 8px;
    font-size: 12px;
    line-height: 1.5;
    text-align: center;
}

.kop-contact {
    margin-top: 3px;
    font-size: 12px;
    text-align: center;
}

.link {
    color: #2b5dab;
    text-decoration: underline;
}

/* =========================================
   TITLE
========================================= */

.title {
    text-align: center;
    font-size: 14px;
    font-weight: bold;
    margin: 20px 0;
    text-decoration: underline;
}

/* =========================================
   INFO
========================================= */

.info {
    width: 100%;
    margin-bottom: 20px;
}

.info td {
    vertical-align: top;
    line-height: 1.8;
}

.right {
    text-align: right;
}

/* =========================================
   TABLE
========================================= */

table.data {
    width: 100%;
    border-collapse: collapse;
}

table.data th {
    border: 1px solid #000;
    background: #f0f0f0;
    padding: 8px;
    text-align: center;
    font-weight: bold;
}

table.data td {
    border: 1px solid #000;
    padding: 8px;
}

/* =========================================
   TOTAL
========================================= */

.summary {
    width: 300px;
    margin-left: auto;
    margin-top: 10px;
}

.summary table {
    width: 100%;
    border-collapse: collapse;
}

.summary td {
    border: 1px solid #000;
    padding: 6px;
}

.summary .total-final {
    font-weight: bold;
    background: #eaeaea;
}

/* =========================================
   FOOTER
========================================= */

.footer {
    margin-top: 60px;
}

.line {
    margin-top: 20px;
    border-top: 1px solid #000;
}

/* =========================================
   BUTTON
========================================= */

.download-btn {
    position: fixed;
    bottom: 35px;
    right: 35px;
    padding: 14px 26px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    background: linear-gradient(135deg, #1f6fb2, #2c88d9);
}

@media print {

    .download-btn {
        display: none;
    }

}

</style>
</head>

<body>

@php

function rupiahFix($value){

    $angka = preg_replace('/[^0-9]/', '', $value);
    $angka = (float) $angka;

    return number_format($angka, 2, ',', '.');
}

@endphp

<div class="container">

    <!-- =========================================
         HEADER
    ========================================= -->

    <div class="header">

        <table width="100%" cellspacing="0" cellpadding="0">

            <tr>

                <!-- LOGO -->
                <td width="95" align="center" valign="middle">

                    <img src="{{ public_path('logo/logo.png') }}"
                         class="logo">

                </td>

                <!-- TEXT -->
                <td align="center" valign="middle">

                    <div class="kop-title">
                        BADAN METEOROLOGI, KLIMATOLOGI, DAN GEOFISIKA
                    </div>

                    <div class="kop-subtitle">
                        STASIUN METEOROLOGI ZAINUDDIN ABDUL MADJID
                    </div>

                    <div class="kop-address">
                        Jl. Mandalika-Penujak, Praya Lombok Tengah
                        Telp. Kantor (0370) 6158966, 6158214
                    </div>

                    <div class="kop-contact">

                        Email :
                        <span class="link">
                            stamet.lomboktengah@bmkg.go.id
                        </span>

                        &nbsp;&nbsp;

                        Website :
                        <span class="link">
                            http://cuaca.ntb.bmkg.go.id
                        </span>

                    </div>

                </td>

            </tr>

        </table>

    </div>

    <!-- TITLE -->
    <div class="title">
        INVOICE PEMBAYARAN
    </div>

    <!-- INFO -->
    <table class="info">

        <tr>

            <td width="50%">

                <strong>No Invoice:</strong>
                {{ $permohonan->id_permohonan }}
                <br>

                <strong>Tanggal:</strong>
                {{ $permohonan->created_at->translatedFormat('d F Y') }}
                <br>

                <strong>Status:</strong>
                {{ ucfirst($permohonan->status) }}
                <br>

                <strong>Periode:</strong>

                {{ \Carbon\Carbon::parse($permohonan->priode_mulai)->translatedFormat('d M Y') }}
                -
                {{ \Carbon\Carbon::parse($permohonan->priode_sampai)->translatedFormat('d M Y') }}
                <br>

                <strong>Metode:</strong>
                Transfer

            </td>

            <td width="50%" class="right">

                <strong>Informasi Pemohon</strong>
                <br><br>

                {{ $permohonan->nama }}
                <br>

                {{ $permohonan->instansi }}
                <br>

                {{ auth()->user()->email }}
                <br>

                {{ $permohonan->no_hp }}

            </td>

        </tr>

    </table>

    <!-- TABLE -->
    <table class="data">

        <thead>

            <tr>

                <th>Produk</th>
                <th>Jenis Layanan</th>
                <th>Satuan</th>
                <th>Periode</th>
                <th>Tarif</th>
                <th>Total</th>

            </tr>

        </thead>

        <tbody>

            @php
                $grandTotal = 0;
            @endphp

            @foreach($permohonan->informasis as $info)

                @php

                    $angkaTarif = (float) preg_replace('/[^0-9]/', '', $info->tarif);

                    $grandTotal += $angkaTarif;

                @endphp

                <tr>

                    <td>
                        {{ $info->nama_informasi }}
                    </td>

                    <td>
                        {{ $permohonan->jenper->nama_jenper ?? '-' }}
                    </td>

                    <td>
                        {{ $info->satuan }}
                    </td>

                    <td>

                        {{ \Carbon\Carbon::parse($permohonan->priode_mulai)->translatedFormat('d M Y') }}
                        -
                        {{ \Carbon\Carbon::parse($permohonan->priode_sampai)->translatedFormat('d M Y') }}

                    </td>

                    <td align="right">
                        Rp {{ rupiahFix($info->tarif) }}
                    </td>

                    <td align="right">
                        Rp {{ rupiahFix($info->tarif) }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <!-- TOTAL -->
    <div class="summary">

        <table>

            <tr>

                <td>Subtotal</td>

                <td class="right">
                    Rp {{ number_format($grandTotal,2,',','.') }}
                </td>

            </tr>

            <tr class="total-final">

                <td>Total</td>

                <td class="right">
                    Rp {{ number_format($grandTotal,2,',','.') }}
                </td>

            </tr>

        </table>

    </div>

    <!-- FOOTER -->
    <div class="footer">

        <table width="100%">

            <tr>

        

                <td width="50%" class="right">

                    Lombok Tengah,
                    {{ now()->translatedFormat('d F Y') }}

                    <br><br>

                    <img src="{{ public_path('logo/ttd.png') }}"
                         style="width:120px;">

                    <br>

                    <strong>Pejabat BMKG</strong>
                    <br>

                    <small>NIP. 123456789</small>

                </td>

            </tr>

        </table>

        <div class="line"></div>

    </div>

</div>

@if(!isset($isPdf))

<a href="{{ route('invoice.download', $permohonan->id_permohonan) }}"
   class="download-btn">

   ⬇ Download PDF

</a>

@endif

</body>
</html>