@extends('layouts.layout3')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Doktor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f8fb;
            font-family: 'Arial', sans-serif;
        }

        .doctor-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 40px;
        }

        .doctor-card {
            background-color: #fff;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            padding: 25px;
            max-width: 280px;
            flex: 1;
        }

        .doctor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .doctor-card img {
            border-radius: 50%;
            width: 130px;
            height: 130px;
            object-fit: cover;
            margin-bottom: 15px;
            border: 4px solid #007bff;
        }

        .doctor-card h5 {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .doctor-card p.specialization {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }

        .doctor-card a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .doctor-container {
                justify-content: center;
            }

            .doctor-card {
                max-width: 90%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4" style="color: #007bff; font-weight: bold;">Tentang Doktor</h2>
        <div class="doctor-container">
            @foreach ($doctors as $doctor)
                <div class="doctor-card">
                    <img src="{{ asset('images/' . ($doctor['image'] ?? 'default-doctor.jpg')) }}" alt="{{ $doctor['name'] }}">
                    <h5>{{ $doctor['name'] }}</h5>
                    <p class="specialization">{{ $doctor['specialization'] }}</p>

                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
@endsection
