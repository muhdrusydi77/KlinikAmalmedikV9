@extends('layouts.layout2')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback List</title>
    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            padding-top: 25px;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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

        .feedback-card {
            background-color: #f9f9f9;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feedback-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .feedback-message {
            font-size: 1.2rem;
            line-height: 1.6;
            color: #555;
        }

        .feedback-date {
            font-size: 0.9rem;
            color: #888;
            text-align: right;
            margin-top: 10px;
        }

        .no-feedback {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin-top: 30px;
        }

        @media (max-width: 768px) {
            .feedback-card {
                padding: 15px;
            }

            .feedback-message {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="page-title">Maklum Balas Pengguna</h2>

        @if($feedbacks->isEmpty())
            <div class="no-feedback">No feedback messages available.</div>
        @else
            @foreach($feedbacks as $feedback)
                <div class="feedback-card">
                    <p class="feedback-message">{{ $feedback->message }}</p>
                    <p class="feedback-date">Submitted on: {{ $feedback->created_at->format('d M Y, h:i A') }}</p>
                </div>
            @endforeach
        @endif
    </div>
</body>
</html>
@endsection
