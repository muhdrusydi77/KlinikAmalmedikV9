@extends('layouts.layout2')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kehadiran</title>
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
            padding-top: 25px;
            background: white;
            margin: 0px ;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
        }

        h2 {
            color: #003765;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
            margin-bottom: 20px;
        }

        h2::after {
            content: '';
            display: block;
            margin: 10px auto;
            width: 80px;
            height: 4px;
            background: #28a745;
            border-radius: 2px;
        }

        .filter-form {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            padding: 10px;
            background: #e9f7ef;
            border: 1px solid #cce5cc;
            border-radius: 10px;
        }

        .form-control {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-control:hover, .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.3);
        }

        .btn-clear, .btn-submit {
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-clear {
            background-color: #6c757d;
            color: white;
        }

        .btn-clear:hover {
            background-color: #5a6268;
        }

        .btn-submit {
            background-color: #28a745;
            color: white;
        }

        .btn-submit:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th, .table td {
            padding: 12px 15px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .table th {
            background-color: #003765;
            color: white;
            text-transform: uppercase;
            font-weight: bold;
        }

        .table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .table tbody tr:hover {
            background-color: #e9f7ef;
            transition: background-color 0.3s;
        }

        .select-control {
            border: 2px solid #ddd;
            border-radius: 8px;
            padding: 8px;
            font-size: 14px;
            outline: none;
        }

        .table-responsive {
            overflow-x: auto;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: white;
            padding: 10px;
        }

        @media screen and (max-width: 768px) {
            .filter-form {
                flex-direction: column;
                gap: 10px;
            }

            .table th, .table td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">

        <h2>Senarai Kehadiran</h2>
        <form id="filter-form" action="{{ route('admin.attendance') }}" method="GET" class="filter-form">
            <div>
                <label for="from-date">Tarikh Dari:</label>
                <input type="date" id="from-date" name="from_date" class="form-control" value="{{ $fromDate ?? '' }}">
            </div>
            <div>
                <label for="to-date">Tarikh Sehingga:</label>
                <input type="date" id="to-date" name="to_date" class="form-control" value="{{ $toDate ?? '' }}" max="{{ date('Y-m-d', strtotime('+30 days')) }}">
            </div>
            <div>
                <button type="submit" class="btn btn-submit">Tapis</button>
                <button type="button" id="clear-filter" class="btn btn-clear">Reset</button>
            </div>
        </form>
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
                        <th>Kehadiran</th>
                        <th>Hantar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $index => $report)
                    <tr id="row_{{ $index }}">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $report->nama }}</td>
                        <td>{{ $report->no_kp }}</td>
                        <td>{{ $report->masa }}</td>
                        <td>{{ $report->tarikh }}</td>
                        <td>{{ $report->simptom }}</td>
                        <td>
                            <form action="{{ route('admin.store') }}" method="POST" id="form_{{ $index }}" onsubmit="handleSubmission(event, {{ $index }})">
                                @csrf
                                <input type="hidden" name="nama[]" value="{{ $report->nama }}">
                                <input type="hidden" name="no_kp[]" value="{{ $report->no_kp }}">
                                <input type="hidden" name="masa[]" value="{{ $report->masa }}">
                                <input type="hidden" name="tarikh[]" value="{{ $report->tarikh }}">
                                <input type="hidden" name="simptom[]" value="{{ $report->simptom }}">
                                <select name="kehadiran" class="select-control">
                                    <option value="Hadir" {{ $report->kehadiran == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                    <option value="Tidak Hadir" {{ $report->kehadiran == 'Tidak Hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                                </select>
                        </td>
                        <td>
                            <button type="submit" id="submit_{{ $index }}" class="btn btn-submit">Hantar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script>
        document.getElementById('clear-filter').addEventListener('click', () => {
            document.getElementById('from-date').value = '';
            document.getElementById('to-date').value = '';
            document.getElementById('filter-form').submit();
        });

        function handleSubmission(event, index) {
            event.preventDefault();
            const form = document.getElementById(`form_${index}`);
            const submitButton = document.getElementById(`submit_${index}`);
            const row = document.getElementById(`row_${index}`);

            submitButton.disabled = true;
            submitButton.innerText = 'Memproses...';

            fetch(form.action, {
                method: form.method,
                body: new FormData(form)
            }).then(response => {
                if (response.ok) {
                    row.style.transition = 'opacity 0.5s ease';
                    row.style.opacity = '0';
                    setTimeout(() => row.remove(), 500);
                } else {
                    alert('Ralat berlaku.');
                    submitButton.disabled = false;
                    submitButton.innerText = 'Hantar';
                }
            }).catch(error => {
                console.error('Kesalahan:', error);
                alert('Kesalahan rangkaian.');
                submitButton.disabled = false;
                submitButton.innerText = 'Hantar';
            });
        }
    </script>
</body>
</html>
@endsection
