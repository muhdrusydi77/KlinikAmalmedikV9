<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kehadiran Klinik</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
            padding: 40px;
            background-color: #f7f9fc;
            color: #4a4a4a;
        }

        /* Letterhead */
        .letterhead {
            display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 2px solid #00A3E0; /* Garis biru */
        margin-bottom: 50px; /* Tambahkan jarak lebih besar */
        padding-bottom: 25px; /* Opsional: Tambahkan jarak bawah lebih */
        }

        .letterhead .details {
            display: flex;
            flex-direction: column;
            /* Membuat teks berada dalam satu lajur */
            float: right;
            margin-top: -20px;
        }

        .letterhead .logo {
            height: 50px;
            /* Saiz logo */
            width: 270px;
            margin-left: 20px;
            /* Ruang antara logo dan teks */
            margin: 3px 0;

        }

        .letterhead .details h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #00A3E0;
        }

        .letterhead .details p {
            margin-top: 10px;
            margin: 3px;
            color: #555;
            font-size: 14px;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
            color: #00A3E0;
        }

        .header p {
            font-size: 14px;
            color: #555;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border: 1px solid #ddd;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            margin-top: 25px;
        }

        th,
        td {
            border: 1px solid #ddd;
            text-align: left;
            padding: 15px;
            font-size: 12px;
            color: #4a4a4a;
        }

        th {
            background-color: #00A3E0;
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f7f7f7;
        }

        tr:hover {
            background-color: #eaf4f9;
        }

        /* Specific Styling for 'Tidak Hadir' */
        .red {
            color: #e74c3c;
            /* Red color */
            font-weight: bold;
        }

        /* Icon Styles */
        .icon {
            display: inline-block;
            text-align: center;
            margin: 10px;
            padding: 8px;
            border-radius: 50%;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .icon-tick {
            background-color: #4CAF50;
        }

        .icon-tick img {
            border-radius: 50%;
        }

        .icon-cross {
            background-color: #f44336;
        }

        .icon-cross img {
            border-radius: 50%;
        }

        @page {
            margin: 0.5cm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .footer p {
            margin: 0;
        }
/* Responsive Styles */
@media (max-width: 768px) {
            .letterhead {
                flex-direction: column;
                align-items: flex-start;
            }

            .letterhead img {
                margin-left: 0;
                margin-bottom: 15px;
                height: 60px;
                /* Saiz logo lebih kecil pada skrin kecil */
            }

            .letterhead .details h1 {
                font-size: 20px;
                /* Saiz font lebih kecil pada skrin kecil */
            }

            .letterhead .details p {
                font-size: 12px;
                /* Saiz font lebih kecil pada skrin kecil */
            }

            .header h1 {
                font-size: 22px;
            }

            th,
            td {
                font-size: 10px;
                padding: 10px;
            }

            table {
                font-size: 10px;
            }

            .logo {
                margin-right: 20px;
                size: 10px;
                height: 30px;
                width: 150px;
            }

        }
    </style>
</head>

<body>

    <!-- Letterhead -->
    <!-- Letterhead -->
    <div class="letterhead">
        <div class="details">
            <h1>POLIKLINIK AMALMEDIK</h1>
            <p>317B, Lorong Kedah, Melawati Square
                <br>Taman Melawati, 53100 Kuala Lumpur</p>
            <p>Telefon: +6011 – 6326 6005</p>
        </div>
        <img src="{{ $logoUrl }}" class="logo">
    </div>

    </div>

    <!-- Report Header -->
    <div class="header">
        <h1>
            Laporan Kehadiran Klinik

        </h1>
        <p>Laporan dijana pada: {{ now()->format('d/m/Y') }}</p>
    </div>

    <!-- Attendance Table -->
    <table>
        <thead>
            <tr>
                <th>Bil</th>
                <th>Nama</th>
                <th>No Kad Pengenalan</th>
                <th>Tarikh Kehadiran</th>
                <th>Masa Kehadiran</th>
                <th>Simptom</th>
                <th>Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reports as $key => $report)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $report->nama }}</td>
                    <td>{{ $report->no_kp }}</td>
                    <td>{{ \Carbon\Carbon::parse($report->tarikh)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($report->masa)->format('H:i') }}</td>
                    <td>{{ $report->simptom }}</td>
                    <td class="text-center">
                        <!-- Memaparkan gambar berdasarkan kehadiran -->
                        @if (strtolower($report->kehadiran) == 'h')
                            <img src="{{ $tick }}" width="30" height="30">
                        @else
                            <img src="{{ $cross }}" width="30" height="30">
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; {{ date('Y') }} Klinik Amalmedik. Semua Hak Cipta Dilindungi.</p>
    </div>

</body>

</html>
