<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f7fa;
            color: #06165e;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #0077b6;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 40px;
            transition: 0.3s;
        }
        .sidebar a {
            text-decoration: none;
            color: white;
            display: block;
            padding: 15px;
            font-size: 18px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .sidebar a:hover {
            background-color: #34495e;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 22px;
            font-weight: bold;
            color: #ecf0f1;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background-color: #ecf0f1;
        }
        .navbar {
            background-color: #002a55;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .search-box input {
            padding: 8px;
            border: none;
            border-radius: 5px;
            width: 250px;
            background-color: #bdc3c7;
            color: #060b58;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .navbar .search-box input:focus {
            background-color: #95a5a6;
            outline: none;
        }
        .main-content {
            margin-top: 30px;
        }
        .card {
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-10px);
        }
        .card h3 {
            margin-bottom: 15px;
            color: #0077b6;
        }
        .card p {
            color: #00eeff;
        }
        .logo-container img {
            max-width: 200px; /* Menetapkan lebar maksimum logo */
            height: auto; /* Memastikan perbandingan tinggi dan lebar logo tetap terjaga */
            background-color: whitesmoke; /* Memberi latar belakang berwarna putih pudar */
            border-radius: 8px; /* Memberi sudut yang sedikit bulat pada logo */
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Memberi bayang ringan pada logo */
            padding: 10px; /* Memberi ruang di sekeliling logo */
            display: block; /* Memastikan logo berada dalam baris yang betul */
            margin: 0 auto; /* Memastikan logo berada di tengah secara horizontal */
            transition: transform 0.3s ease-in-out; /* Animasi semasa logo berinteraksi */
        }
        .footer {
            text-align: center;
            padding: 15px;
            background-color: #34495e;
            color: white;
            margin-top: 30px;
        }
        .logo{
            width: 100px; /* Adjust the width as per your need */
            height: auto; /* Maintain aspect ratio */
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            .content {
                margin-left: 200px;
            }
            .navbar .search-box input {
                width: 200px;
            }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding-top: 20px;
            }
            .content {
                margin-left: 0;
                padding: 10px;
            }
            .navbar .search-box input {
                width: 150px;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-container">
        <h2><img src="{{ asset('images/logo.jpg') }}" alt="Logo"></h2>
        </div>
        <a href="{{ route('admin.attendance') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="{{ route('admin.patient_list') }}"><i class="fas fa-users"></i> Users</a>
        <a href="{{ route('admin.reports') }}"><i class="fas fa-chart-line"></i> Reports</a>
        <a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="content">
        <div class="navbar">
            <h1>Admin Sistem</h1>

        </div>

        <div class="main-content">
            @yield('content')

        <div class="footer">
            <p>&copy; 2024 Admin Dashboard | All rights reserved</p>
        </div>
    </div>

</body>
</html>
