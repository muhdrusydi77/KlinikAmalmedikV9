@extends('layouts.layout3')

@section('content')
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama - Klinik Amalmedik</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <!-- FontAwesome for WhatsApp Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        /* Animasi pop-up */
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

        /* Tombol logo WhatsApp */
        .whatsapp-logo {
            position: fixed;
            bottom: 20px;
            right: 20px;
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
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .whatsapp-logo:hover {
            transform: scale(1.1);
        }

        /* Pop-Up WhatsApp */
        .whatsapp-popup {
            position: fixed;
            bottom: 80px;
            right: 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 15px;
            width: 250px;
            display: none;
            animation: popup-animation 0.3s ease-out;
            z-index: 1000;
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
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .welcome-section {
            text-align: center;
            padding: 20px 10px;
            background-color: #007bff;
            color: white;
        }

        .welcome-section h1 {
            font-size: 2.0rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .welcome-section p {
            font-size: 1.2rem;
            margin: 0;
        }

        .promotion-container {
            display: flex;
            justify-content: center;
            margin: 20px auto;
            padding: 0px;
        }

        .promotion-container img {
            max-width: 80%;
            height: 80%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .button-container a {
            text-decoration: none;
        }

        .action-btn {
            padding: 15px 20px;
            font-size: 1rem;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .action-btn {
        display: inline-block;
        text-align: center;
        padding: 12px 30px;
        border-radius: 25px;
        background-color: #0077b6;
        color: white;
        text-decoration: none;
        font-size: 18px;
        transition: transform 0.3s ease;
    }
    .btn-appointment {
        animation: pulse 1.5s infinite alternate;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1); /* Boleh ubah saiz mengikut keperluan */
        }
        100% {
            transform: scale(1);
        }
    }

    .action-btn:hover {
        background-color: #006f9b;
        transform: scale(1.05); /* Tambah sedikit hover effect */
    }

        .btn-appointment {
            background-color: #28a745;
            color: white;
        }

        .btn-check {
            background-color: #ffc107;
            color: white;
        }

        .btn-about {
            background-color: #17a2b8;
            color: white;
        }

        .btn-appointment:hover {
            background-color: #218838;
        }

        .btn-check:hover {
            background-color: #e0a800;
        }

        .btn-about:hover {
            background-color: #138496;
        }
    </style>
</head>
<body>
    <!-- Mesej Selamat Datang -->
    <div class="welcome-section">
        <h1>Selamat Datang Ke Poliklinik Amalmedik</h1>
        <p>Sistem Tempahan Mudah dan Cepat untuk Anda</p>
    </div>

    <!-- Gambar Promosi -->
    <div class="promotion-container">
        <img src="{{ asset('images/gambor.jpg') }}" alt="Promosi Pemeriksaan Terperinci">
    </div>

    <!-- Tombol Aksi -->
    <div class="button-container">
        <a href="{{ route('appointment.create') }}" class="action-btn btn-appointment">Tempah Janji Temu Anda Sekarang</a>
        <a href="{{ route('pesakit.index') }}" class="action-btn btn-check">Semak Janji Temu</a>

    </div>
      <!-- SweetAlert untuk Menampilkan Nama Pengguna -->
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
          @if (session('success'))
          Swal.fire({
              title: 'Selamat Datang!',
              text: "{{ session('success') }}", // Menampilkan pesan selamat datang
              icon: 'success',
              confirmButtonText: 'OK'
          });
          @endif
      </script>

</body>
</html>
@endsection
