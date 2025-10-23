@extends('layouts.layout2')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Pesakit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHg4fCJQBO1N5UNFD1lH0c1ywvnsC2K5ljQ53Oy+6ZZwSX8L4jUET/BG4HEV/NbG7kFhFZBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            padding-top: 25px;
        }

        .container {
            padding-top: 55px;
            background-color: #fff;
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            color: #003765;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
            margin-bottom: 20px;




            margin-bottom: 20px;
            text-transform: uppercase;

            position: relative;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 3px;
            background-color: #28a745;
        }

        .search-form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .search-input {
            width: 100%;
            max-width: 500px;
            padding: 10px 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 1rem;
        }

        .search-button {
            padding: 10px 20px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .search-button:hover {
            background-color: #218838;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .patient-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        .patient-table th {
            background-color: #003765;
            color: white;
            padding: 12px;
            text-align: center;
            text-transform: uppercase;
        }

        .patient-table td {
            padding: 12px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #ddd;
        }

        .patient-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .patient-table tr:hover {
            background-color: #e9f7ef;
        }

        .reminder-btn {
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            transition: background-color 0.3s ease;
            cursor: pointer;
        }

        .reminder-btn:hover {
            background-color: #0056b3;
        }

        .reminder-btn.sent {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .search-form {
                flex-direction: column;
                gap: 10px;
            }

            .search-input {
                width: 100%;
            }

            .patient-table th, .patient-table td {
                font-size: 0.9rem;
            }

            .reminder-btn {
                width: 100%;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="page-title">Senarai Pesakit untuk Tarikh Esok</h2>

        <!-- Search Form -->
        <form action="{{ route('pesakitData.search') }}" method="get" class="search-form">
            <input type="text" name="search" placeholder="Cari nama pesakit" value="{{ request('search') }}" class="search-input">
            <button type="submit" class="search-button">Cari</button>
        </form>

        <!-- Patient Table -->
        <div class="table-responsive">
            <table class="patient-table">
                <thead>
                    <tr>
                        <th>BIL</th>
                        <th>NAMA</th>
                        <th>NO/KP</th>
                        <th>NO TEL</th>
                        <th>DOKTOR PESAKIT</th>
                        <th>TARIKH</th>
                        <th>MASA</th>
                        <th>PERINGATAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $index => $report)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if(request('search'))
                                    {!! preg_replace('/(' . preg_quote(request('search'), '/') . ')/i', '<mark>$1</mark>', $report->nama) !!}
                                @else
                                    {{ $report->nama }}
                                @endif
                            </td>
                            <td>{{ $report->no_kp }}</td>
                            <td>{{ $report->no_telefon }}</td>
                            <td>{{ $report->doktor }}</td>
                            <td>{{ $report->tarikh }}</td>
                            <td>{{ $report->masa }}</td>
                            <td>
                                <a href="https://wa.me/{{ $report->no_telefon }}?text={{ urlencode(
                                    'Assalamualaikum dan Salam Sejahtera, Kami ingin mengingatkan anda
tentang janji temu anda di Klinik Amalmedik seperti berikut:
Tarikh: ' . $report->tarikh . '
Masa: ' . $report->masa . '
Doktor: ' . $report->doktor . '
Sila pastikan anda hadir 10 minit lebih awal untuk urusan pendaftaran.
Jika anda tidak dapat hadir atau ingin menukar masa janji temu,
sila hubungi kami di talian berikut:

☎️ Telefon: +6011 – 6326 6005

Kerjasama anda amat kami hargai.
Terima kasih.') }}"
                                   target="_blank"
                                   class="reminder-btn"
                                   onclick="confirmReminder(event, this)">
                                   Hantar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: red;">
                                Tiada janji temu untuk tarikh esok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmReminder(event, button) {
            if (confirm("Anda pasti ingin menghantar peringatan?")) {
                button.classList.add('sent');
                button.textContent = 'Dihantar';
            } else {
                event.preventDefault();
            }
        }
    </script>
</body>
</html>
@endsection
