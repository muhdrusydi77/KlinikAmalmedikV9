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

        /* Navbar */
        .navbar {
            background-color: #003366;
            color: white;
            padding: 20px 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            height: 70px;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar .logo-container h1 {
            font-size: 23px;
            font-weight: 600;
            margin: 0;
        }

        .navbar ul {
            list-style-type: none;
            display: flex;
            gap: 20px;
        }

        .navbar ul li {
            display: inline;
        }

        .navbar ul li a {
            text-decoration: none;
            color: white;
            font-size: 14px;
            padding: 14px 9px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .navbar ul li a:hover {
            background-color: #1a8cfd;
        }

        /* Content area */
        .content {
            /* margin-top: 100px; Adjusted space for navbar */
            padding: 20px;
            min-height: 100vh;
            background-color: #ecf0f1;
        }

        .footer {
            text-align: center;
            padding: 15px;
            background-color: #34495e;
            color: white;
            margin-top: 30px;
        }

       /* Styling for the Log Out Button */
.btn-logout {
    background-color: #ff4d4d;  /* Soft red color */
    color: white;               /* White text color */
    font-size: 1rem;            /* Slightly larger font */
    padding: 10px 20px;         /* Adequate padding for a better look */
    border: none;               /* Remove border */
    border-radius: 30px;        /* Rounded corners */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Slight shadow */
    transition: all 0.3s ease;  /* Smooth transition on hover */
    cursor: pointer;           /* Pointer cursor to indicate it's clickable */
}

.btn-logout:hover {
    background-color: #e60000;  /* Darker red on hover */
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);  /* Slightly stronger shadow */
}

.btn-logout:focus {
    outline: none; /* Remove focus outline */
}

        /* Media Queries for responsiveness */
        @media (max-width: 768px) {
            .navbar ul {
                flex-direction: column;
                gap: 10px;
                align-items: center;
            }

            .navbar ul li a {
                padding: 12px;
                font-size: 14px;
            }

            .content {
                margin-top: 120px;
            }
        }

    </style>
</head>

<body>

    <div class="navbar">
        <div class="logo-container">
            <h1>Admin Sistem</h1>
        </div>

        <ul>
            <li><a href="{{ route('admin.attendance') }}"><i class="fas fa-tachometer-alt"></i> Kehadiran</a></li>
            <li><a href="{{ route('admin.patient_list') }}"><i class="fas fa-users"></i> Senarai Pesakit</a></li>
            <li><a href="{{ route('admin.reports') }}"><i class="fas fa-chart-line"></i> Laporan</a></li>
            <li><a href="{{ route('admin.feedback') }}"><i class="fa fa-bullhorn"></i> Maklum Balas</a></li>
            <li><a href="{{route('admin.delete_user')}}"><i class="fas fa-user"></i> Pengguna</a></li>
            <li class="nav-item">
                <form method="POST" action="{{ route('admin.logout') }}" id="logout-form">
                    @csrf
                    <button class="btn btn-logout" onclick="confirmLogout(event)" type="submit">Log Out</button>
                </form>
            </li>
        </ul>
    </div>

    <div class="content">
        <div class="main-content">
            @yield('content')
        </div>

        <div class="footer">
            <p>&copy; 2025 Admin Dashboard | All rights reserved</p>
        </div>
    </div>

    <script>
        function confirmLogout(event) {
            event.preventDefault(); // Menghalang tindakan default dari butang

            // Popup pengesahan logout
            if (confirm("Adakah anda pasti ingin log keluar?")) {
                // Jika pengguna memilih 'OK', submit form logout
                document.getElementById('logout-form').submit();
            } else {
                // Jika pengguna memilih 'Cancel', tiada tindakan diambil
                return false;
            }
        }
    </script>
</body>

</html>
