@extends('layouts.layout')

@section('content')
@push('styles')
<!-- FontAwesome for WhatsApp Icon -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<style>
    /* Table Styles */
    table {
        width: 100%;
        margin-bottom: 1rem;
        color: #495057;
        border-collapse: collapse;
    }

    th, td {
        padding: 15px;
        text-align: center;
        vertical-align: middle;
    }

    thead {
        background-color: #007bff;
        color: white;
    }

    tr:nth-child(odd) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    table, th, td {
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }

    .table-responsive {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
    }

    .text-muted {
        font-size: 1.2rem;
        font-style: italic;
    }

    /* Reset default styles for new WhatsApp elements */
    .whatsapp-container * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Animation for pop-up */
    @keyframes popup-animation {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* WhatsApp button styling */
    .whatsapp-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 999;
    }

    .whatsapp-logo {
        background-color: #25d366;
        color: white;
        padding: 15px;
        border-radius: 50%;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        transition: transform 0.3s ease;
    }

    .whatsapp-logo:hover {
        transform: scale(1.1);
    }

    /* WhatsApp pop-up styling */
    .whatsapp-popup {
        background: white;
        border: 1px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        padding: 15px;
        width: 250px;
        display: none;
        position: absolute;
        bottom: 80px;
        right: 0;
        animation: popup-animation 0.3s ease-out;
    }

    .whatsapp-popup p {
        margin: 0 0 10px;
        font-size: 14px;
    }

    .whatsapp-popup a {
        display: inline-block;
        background-color: #25d366;
        color: white;
        padding: 10px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        text-align: center;
    }
</style>
@endpush

<div class="container mt-3">
    <h2 class="text-center mb-4" style="color: #007bff; font-weight: bold;">Maklumat Pengguna dan Janji Temu</h2>

    <!-- Periksa jika tiada data -->
    @if($appointments->isEmpty())
        <p class="text-center text-muted">Tiada pengguna atau janji temu yang direkodkan.</p>
    @else
        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center">Simptom</th>
                        <th class="text-center">Doktor Anda</th>
                        <th class="text-center">Tarikh</th>
                        <th class="text-center">Masa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                        <tr>
                            <td class="text-center">{{ $appointment->simptom }}</td>
                            <td class="text-center">{{ $appointment->doktor }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($appointment->tarikh)->format('d-m-Y') }}</td>
                            <td class="text-center">{{ $appointment->masa }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>



@endsection
