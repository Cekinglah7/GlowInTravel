<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    {{-- <title>Laporan Pendapatan Bulanan</title> --}}
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .logo img {
            display: block;
        }

        .title {
            margin-top: 10px;
            font-size: 18px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 14px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-top: 10px;
        }

        th {
            background-color: #e15923;
            color: white;
            text-align: left;
            padding: 8px;
        }

        th, td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        @media print {
            th {
                background-color: #d45d11 !important;
                -webkit-print-color-adjust: exact;
                color: white !important;
            }
        }
    </style>
</head>

<body>

    <div class="logo" style="padding-bottom: 12px">
        <img src="{{ asset('assets/images/growintravel-logoblue.png') }}" width="220" alt="Logo">
    </div>

    <div class="title" style="font-size: 24px; margin-bottom: 15px">Laporan Pendapatan Bulanan</div>
    <div class="subtitle" style="font-size: 16px" >Periode: Januari - Desember 2025</div>

    <table style="border-radius: 3px; overflow: hidden;">
        <thead>
            <tr>
                <th style="width: 1%; text-align:center;">No</th>
                <th style="width: 10%; text-align:center;">Bulan</th>
                <th style="width: 20%; text-align:center;">Open Trip</th>
                <th style="width: 20%; text-align:center;">Private Trip</th>
                <th style="width: 20%; text-align:center;">Solo Trip</th>
                <th style="width: 5%; text-align:center;">Jumlah Booking</th>
                <th style="width: 24%; text-align:center;">Jumlah Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: center;">1</td>
                <td>Januari</td>
                <td style="text-align: right;">USD 1.000.000</td>
                <td style="text-align: right;">USD 3.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: center;">10</td>
                <td style="text-align: right;">USD 10.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">2</td>
                <td>Februari</td>
                <td style="text-align: right;">USD 4.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: right;">USD 3.000</td>
                <td style="text-align: center;">12</td>
                <td style="text-align: right;">USD 12.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">3</td>
                <td>Maret</td>
                <td style="text-align: right;">USD 1.000</td>
                <td style="text-align: right;">USD 2.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: center;">8</td>
                <td style="text-align: right;">USD 8.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">4</td>
                <td>April</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: right;">USD 4.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: center;">15</td>
                <td style="text-align: right;">USD 15.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">5</td>
                <td>Mei</td>
                <td style="text-align: right;">USD 7.000</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: center;">18</td>
                <td style="text-align: right;">USD 18.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">6</td>
                <td>Juni</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: right;">USD 4.000</td>
                <td style="text-align: right;">USD 4.000</td>
                <td style="text-align: center;">13</td>
                <td style="text-align: right;">USD 13.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">7</td>
                <td>Juli</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: center;">16</td>
                <td style="text-align: right;">USD 16.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">8</td>
                <td>Agustus</td>
                <td style="text-align: right;">USD 7.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: right;">USD 5.000</td>
                <td style="text-align: center;">17</td>
                <td style="text-align: right;">USD 17.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">9</td>
                <td>September</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: right;">USD 4.000</td>
                <td style="text-align: right;">USD 4.000</td>
                <td style="text-align: center;">14</td>
                <td style="text-align: right;">USD 14.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">10</td>
                <td>Oktober</td>
                <td style="text-align: right;">USD 8.000</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: center;">20</td>
                <td style="text-align: right;">USD 20.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">11</td>
                <td>November</td>
                <td style="text-align: right;">USD 7.000</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: center;">19</td>
                <td style="text-align: right;">USD 19.000</td>
            </tr>
            <tr>
                <td style="text-align: center;">12</td>
                <td>Desember</td>
                <td style="text-align: right;">USD 9.000</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: right;">USD 6.000</td>
                <td style="text-align: center;">21</td>
                <td style="text-align: right;">USD 21.000</td>
            </tr>
            <tr>
                <td colspan="6" style="font-weight: bold; text-align: center;">Total Pendapatan</td>
                <td style="font-weight: bold; text-align: right;"><strong>USD 1.000.000.000</strong></td>
            </tr>
        </tbody>
    </table>
    <style>
        table {
            border-radius: 3px;
            overflow: hidden;
        }
        th:first-child, td:first-child {
            border-top-left-radius: 8px;
        }
        th:last-child, td:last-child {
            border-top-right-radius: 8px;
        }
        tbody tr:last-child td:first-child {
            border-bottom-left-radius: 8px;
        }
        tbody tr:last-child td:last-child {
            border-bottom-right-radius: 8px;
        }
    </style>

</body>

</html>
