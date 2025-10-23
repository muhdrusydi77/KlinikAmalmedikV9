@extends('layouts.layout2')

@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Generate Report</title>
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

            .form-section {
                margin-bottom: 30px;
            }

            .form-row {
                display: flex;
                justify-content: flex-start;
                align-items: center;
                gap: 15px;
                /* Rapatkan antara elemen */
            }

            .form-row .col-md-3 {
                margin-bottom: 15px;
            }

            .form-label {
                font-weight: bold;
                color: #333;
                font-size: 1rem;
            }

            .form-control {
                width: 100%;
                padding: 10px;
                font-size: 1rem;
                border-radius: 8px;
                border: 1px solid #ced4da;
            }

            .btn {
                padding: 10px 20px;
                font-size: 1rem;
                border-radius: 8px;
                border: none;
                font-weight: bold;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .btn-primary {
                background-color: #003765;
                color: white;
            }

            .btn-primary:hover {
                background-color: #0056b3;
                transform: translateY(-2px);
            }

            .btn-secondary {
                background-color: #6c757d;
                color: white;
            }

            .btn-secondary:hover {
                background-color: #5a6268;
                transform: translateY(-2px);
            }

            .btn-danger {
                background-color: #dc3545;
                color: white;
            }

            .btn-danger:hover {
                background-color: #c82333;
                transform: translateY(-2px);
            }

            .table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            .table th {
                background-color: #003765;
                color: white;
                text-transform: uppercase;
                padding: 12px;
                text-align: center;
            }

            .table td {
                padding: 12px;
                text-align: center;
                vertical-align: middle;
                border: 1px solid #ddd;
            }

            .table tr:nth-child(even) {
                background-color: #f9f9f9;
            }

            .table tr:hover {
                background-color: #e9f7ef;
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
                overflow-y: auto;
                max-height: 400px;
                margin-top: 20px;
                border: 1px solid #ddd;
                border-radius: 10px;
            }

            .alert {
                padding: 15px;
                background-color: #f8d7da;
                color: #721c24;
                border-radius: 5px;
                text-align: center;
                margin-top: 20px;
                font-weight: bold;
            }

            @media (max-width: 768px) {

                .form-control,
                .btn {
                    font-size: 0.9rem;
                }

                .table th,
                .table td {
                    font-size: 0.85rem;
                    padding: 8px;
                }

                .form-row {
                    flex-direction: column;
                    gap: 10px;
                    /* Menambah ruang antara form items */
                }

                .col-md-3 {
                    width: 100%;
                }
            }
        </style>
    </head>

    <body>
        <div class="container">
            <h2 class="page-title">Laporan Bulanan</h2>
            <!-- Filter Section -->
            <div class="form-section">
                <form method="GET" action="{{ route('reports.filter') }}" class="form-row">
                    <div class="col-md-3">
                        <label for="bulan" class="form-label">Pilih Bulan:</label>
                        <select id="bulan" name="bulan" class="form-control">
                            <option value="">-- Pilih Bulan --</option>
                            @foreach ([1 => 'Januari', 2 => 'Februari', 3 => 'Mac', 4 => 'April', 5 => 'Mei', 6 => 'Jun', 7 => 'Julai', 8 => 'Ogos', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Disember'] as $value => $month)
                                <option value="{{ $value }}"
                                    {{ isset($bulan) && $bulan == $value ? 'selected' : '' }}>{{ $month }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="tahun" class="form-label">Pilih Tahun:</label>
                        <select id="tahun" name="tahun" class="form-control">
                            <option value="">-- Pilih Tahun --</option>
                            @for ($i = now()->year; $i >= 2000; $i--)
                                <option value="{{ $i }}" {{ isset($tahun) && $tahun == $i ? 'selected' : '' }}>
                                    {{ $i }}</option>
                            @endfor
                        </select>
                    </div>


                    {{-- <form action="{{ route('reports.search') }}" method="get" class="search-form">
                    <input type="text" name="search" placeholder="Cari nama pesakit" value="{{ request('search') }}" class="search-input">
                    <button type="submit" class="search-button">Cari</button>
                </form> --}}
                    <div class="col-md-6" style="display: flex; gap: 10px;">
                        <button type="submit" class="btn btn-primary w-100">Tapis</button>
                        <a href="{{ route('reports.filter') }}" class="btn btn-secondary w-100">Clear Filter</a>
                    </div>
                </form>



            </div>


            @if ($reports->isEmpty())
                <div class="alert">
                    Tiada data pesakit pada bulan {{ $bulan ? date('F', mktime(0, 0, 0, $bulan, 1)) : 'semua bulan' }}
                    {{ $tahun ? $tahun : '' }}.
                </div>
            @else
                <!-- Table Section -->
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>BIL</th>
                                <th>NAMA</th>
                                <th>NO/KP</th>
                                <th>MASA</th>
                                <th>TARIKH</th>
                                <th>SIMPTOM</th>
                                <th>KEHADIRAN</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reports as $index => $report)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $report->nama }}</td>
                                    <td>{{ $report->no_kp }}</td>
                                    <td>{{ $report->masa }}</td>
                                    <td>{{ $report->tarikh }}</td>
                                    <td>{{ $report->simptom }}</td>
                                    <td>
                                        @if (strtolower($report->kehadiran) == 'h')
                                            <img src="{{ asset('images/tick.jpg') }}" alt="Hadir" width="30"
                                                height="30">
                                        @else
                                            <img src="{{ asset('images/cross.jpg') }}" alt="Tidak Hadir" width="30"
                                                height="30">
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('reports.destroy', $report->id) }}" method="POST"
                                            onsubmit="return confirm('Adakah anda pasti ingin memadam rekod ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Padam</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <!-- PDF Download -->
            <div class="text-center mt-4">
                <form method="GET" action="{{ route('reports.pdf') }}">
                    <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                    <input type="hidden" name="tahun" value="{{ request('tahun') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-secondary">Muat Turun Laporan PDF</button>
                </form>
            </div>
        </div>
    </body>

    </html>
@endsection
