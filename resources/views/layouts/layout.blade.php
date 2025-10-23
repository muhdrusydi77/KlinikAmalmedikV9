<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Tempahan Janji Temu Klinik Amalmedik')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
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
            text-align: center;}
        body {
            font-family: 'Roboto', Arial, sans-serif;
            background-color: #f0f8ff; /* Warna latar belakang lembut bertema klinikal */
            margin: 0;
            padding: 0;
            background-image: url('{{ asset('images/wall.jpg') }}');
    background-size: cover; /* Optional: to cover the entire screen */
    background-position: center; /* Optional: to center the image */
    background-repeat: no-repeat; /* Optional: to avoid repeating the image */
        }

        .header {
            background-color: #004d99;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 30px;
            flex-wrap: wrap;
        }

        .header .logo img {
            height: 50px;
            max-width: 100%;
        }

        /* Info section: ensure contact info is on the right */
        .header .info {
            text-align: right;
        }

        .title {
        font-family: 'Roboto', Arial, sans-serif; /* Gaya font */
        font-weight: bold; /* Menebalkan teks */
        font-size: 30px; /* Menetapkan saiz font */
        color: #ffffff; /* Warna font putih */
        text-transform: uppercase; /* Menjadikan semua huruf besar */
        letter-spacing: 2px; /* Menambah jarak antara huruf */
        text-align: center; /* Menyusun teks di tengah */
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); /* Menambah bayang pada teks */
        background: linear-gradient(135deg, #ffffff, #ffffff); /* Gradient warna latar belakang */
        -webkit-background-clip: text; /* Membuat latar belakang gradient hanya pada teks */
        color: transparent; /* Membuat teks menjadi transparen untuk efek gradient */
        padding: 10px 0; /* Memberi ruang di atas dan bawah teks */
    }
        .btn-primary-custom:hover {
            background-color: #4CAF50;
            color: #ffffff;
        }

        .header .info h1 {
            margin: 0;
            font-size: 24px;
            width: 100%; /* Ensure it takes up the full width */
        }

        .header .info p {
            margin: 5px 0;
            font-size: 14px;
        }

        .header .contact-info {
            font-size: 14px;
        }

        .header .contact-info a {
            color: #f0f0f0;
            text-decoration: none;
        }

        /* Logo responsive */
        .logo-container img {
            max-width: 300px; /* Menetapkan lebar maksimum logo */
            height: auto; /* Memastikan perbandingan tinggi dan lebar logo tetap terjaga */
            background-color: whitesmoke; /* Memberi latar belakang berwarna putih pudar */
            border-radius: 8px; /* Memberi sudut yang sedikit bulat pada logo */
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Memberi bayang ringan pada logo */
            padding: 10px; /* Memberi ruang di sekeliling logo */
            display: block; /* Memastikan logo berada dalam baris yang betul */
            margin: 0 auto; /* Memastikan logo berada di tengah secara horizontal */
            transition: transform 0.3s ease-in-out; /* Animasi semasa logo berinteraksi */
        }

        .logo-container img:hover {
            transform: scale(1.1); /* Menambah kesan perbesaran logo apabila hover */
        }

        /* Navbar customization */
        .navbar {
            background-color: #0077b6;
        }

        .navbar-brand span {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ffffff;
        }

        .navbar-contact {
            color: #ffffff;
            margin-right: 15px;
        }

        /* Custom Button */
        .btn-primary-custom {
            background-color: #6cd67c;
            color: #004e89;
            border: none;
            font-weight: bold;
            padding: 10px 20px;
        }

        .btn-primary-custom:hover {
            background-color: #4CAF50;
            color: #ffffff;
        }

        /* Sidebar Styles */
        .sidebar {
            background-color: #0077b6;
            color: #ffffff;
            border-radius: 10px;
            padding: 20px;
        }

        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            padding: 10px 15px;
            display: block;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background-color: #6cd67c;
            color: #004e89;
        }

        /* Main content styles */
        main {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Footer Styles */
        footer {
            background-color: #004d99;
            color: white;
            padding: 20px 30px;
            margin-top: 40px;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 40px; /* Memberikan jarak antara elemen */
        }

        .footer-left, .footer-right {
            flex: 1;
            min-width: 250px;
        }

        .footer-center {
            text-align: center;
            flex: 2; /* Lebih besar untuk bahagian tengah */
        }

        h5 {
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: bold;
        }

        .map-container iframe {
            border-radius: 8px;
        }

        .social-icons {
            display: flex;
            justify-content: flex-start; /* Susun ikon sosial di sebelah kiri */
            gap: 20px;
        }

        .social-icon {
            font-size: 20px;
            color: white;
            transition: color 0.3s ease-in-out;
        }

        .social-icon:hover {
            color: #6cd67c; /* Warna hijau apabila hover */
        }

        footer p {
            font-size: 14px;
            margin: 5px 0;
        }

        footer a {
            color: #f0f0f0;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
        /* resources/css/app.css */

.welcome-container {
    display: flex;
    justify-content: center; /* Pusatkan kandungan */
    align-items: center;
    height: 100vh; /* Tinggi 100% dari viewport */
    background-color: #f8fafc; /* Warna latar belakang yang terang */
}

.welcome-message {
    font-family: 'Roboto', Arial, sans-serif;
    font-size: 1rem; /* Saiz font besar */
    font-weight: bold; /* Tebalkan teks */
    color: #131313FF; /* Warna hijau untuk mesej */
    text-align: center; /* Pusatkan teks */
    padding: 10px;
    border-radius: 8px; /* Sempurnakan sudut */
    background-color: #ffffff; /* Latar belakang putih untuk teks */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Tambah bayang untuk kesan kedalaman */
    transition: all 0.3s ease-in-out; /* Tambah kesan peralihan */
}

.welcome-message:hover {
    color: #ffffff; /* Tukar warna teks apabila hover */
    background-color: #4CAF50; /* Tukar latar belakang apabila hover */
    transform: scale(1.05); /* Besarkan teks sedikit */
}


        modal-body{
            color: #004e89;

        }

        /* Media Query for responsiveness */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
            }

            .header .logo img {
                max-width: 200px;
                height: auto;
            }

            .header .info {
                margin-top: 10px;
                text-align: center; /* Align content to the center on small screens */
            }

            .sidebar {
                margin-top: 20px;
            }

            .footer-container {
                flex-direction: column;
                text-align: center;
            }

            .footer-left, .footer-right {
                min-width: 100%;
                margin-bottom: 20px;
            }

            .social-icons {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <!-- Logo Section -->
        <div class="logo-container">
            <a href="{{route('halaman.utama')}}"> <!-- Replace with your desired URL -->
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
            </a>
        </div>
        <h1 class="title">SISTEM TEMPAHAN JANJI TEMU<br> POLIKLINIK AMALMEDIK</h1>
        <!-- Info Section -->
        <div class="info">
            <p>Sistem Pengurusan Klinik</p>
            <div class="contact-info">
                <p><strong>No Tel:</strong> <a href="tel:+601163266005">+6011 – 6326 6005</a></p>

            </div>
        </div>
    </header>

    <!-- Main Layout -->
    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar -->
            <aside class="col-md-3 sidebar mb-4">
                <ul class="list-unstyled">

            @if(Auth::check())
            <p class="welcome-message">Selamat Datang, {{ Auth::user()->name }}!</p>
        @else
            <p class="welcome-message">Selamat Datang ke <br>Poliklinik Amalmedik !</p>
        @endif
                    <li><a href="{{ route('halaman.utama') }}">Halaman Utama</a></li>
                    <li><a href="{{ route('appointment.create') }}">Tempah Janji Temu</a></li>
                    <li><a href="{{ route('pesakit.index') }}">Semak Janji Temu</a></li>
                    <li><a href="{{ route('pengguna.index') }}">Profil Pengguna</a></li>
                    <li><a href="{{ route('halaman.aboutk') }}">Tentang Klinik</a></li>
                    <li><a href="{{ route('halaman.doctor') }}">Tentang Doktor</a></li>
                    <li><a href="{{ route('halaman.manual') }}">Manual Pengguna</a></li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#logoutModal">
                                <i class="fas fa-sign-out-alt"></i> Log Keluar
                            </button>
                        </form>
</li>
<!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Sahkan Log Keluar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style=" color: #004e89;">
                Adakah anda pasti mahu log keluar dari sistem?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('logout-form').submit()">Log Keluar</button>
            </div>
        </div>
    </div>
</div>

<!-- Include Bootstrap JS and CSS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                    </li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="col-md-9">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <!-- Left: Lokasi Klinik -->
            <div class="footer-left">
                <h5>Lokasi Klinik</h5>
                <div class="map-container">
                    <!-- Google Maps Embed -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.558438024195!2d101.7485999731007!3d3.209969852779664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc38355b43e0e3%3A0x66f9e4964a9276b5!2sPoliklinik%20Amalmedik%20Taman%20Melawati%20(Sakit%20Sendi%20Lutut%2C%20kaki%20Bahu%2C%20Sunat%20Kanak2%2C%20Sunat%20Dewasa%2C%20Sakit%20Telinga%2C%20etc)!5e0!3m2!1sen!2smy!4v1732897092967!5m2!1sen!2smy" width="250" height="130" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <!-- Center: Copyright & Links -->
            <div class="footer-center">
                <br>
                <a href="{{ route('appointment.create') }}">Tempah Temu Janji</a> |
                <a href="{{ route('pesakit.index') }}">Semak Janji Temu</a>
                <br>
                <a href="{{ route('halaman.manual') }}">Cara Membuat Temu Janji</a> |
                <a href="{{ route('halaman.aboutk') }}">Tentang Klinik</a>

                <br>
                <br>
                <p>&copy; 2024 Klinik Amalmedik. All Rights Reserved.</p>
                <p>Terma Perkhidmatan | Dasar Privasi</p>
            </div>

            <!-- Right: Social Media Icons -->
            <div class="footer-right">
                <h5>Ikuti Kami</h5>
                <div class="social-icons">
                    <a href="https://www.youtube.com/@poliklinikamalmedik" target="_blank" class="social-icon"><i class="fab fa-youtube"></i></a>
                    <a href="https://wa.me/601163266005" target="_blank" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                    <a href="https://www.instagram.com/poliklinikamalmedik/" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@poliklinikamalmedikhq" target="_blank" class="social-icon"><i class="fab fa-tiktok"></i></a>
                </div>
                <br><!-- Maklum Balas -->
                <form id="feedbackForm">
                    @csrf
                    <!-- Maklum Balas -->
                    <textarea id="message" name="message" rows="3" class="form-control mb-2" placeholder="Tulis maklum balas anda di sini..." required style="border: 1px solid #ccc; border-radius: 5px; padding: 5px; resize: none;"></textarea>
                    <!-- Butang Hantar -->
                    <button type="submit" class="btn btn-primary">Hantar</button>
                </form>

                <!-- JavaScript -->
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script>
                    $('#feedbackForm').on('submit', function(e) {
                        e.preventDefault(); // Cegah halaman reload

                        $.ajax({
                            url: '/feedback', // URL dari route
                            method: 'POST',
                            data: $(this).serialize(),
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terima Kasih!',
                                    text: 'Maklum balas anda telah dihantar!',
                                });
                                $('#feedbackForm')[0].reset(); // Reset borang
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Ralat',
                                    text: 'Terdapat masalah menghantar maklum balas anda.',
                                });
                            }
                        });
                    });
                </script>

                <!-- SweetAlert2 -->
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            </div>
        </div>
    </footer>
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="logoutModalLabel">Sahkan Log Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Adakah anda pasti mahu log keluar dari sistem?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" onclick="document.getElementById('logout-form').submit()">Log Keluar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Bootstrap JS and CSS -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- WhatsApp Container -->
    <div class="whatsapp-container">
        <div class="whatsapp-logo" onclick="togglePopup()">
            <i class="fab fa-whatsapp"></i>
        </div>
        <div class="whatsapp-popup" id="whatsappPopup">
            <p>Hubungi kami langsung di WhatsApp.</p>
            <a href="https://wa.me/601163266005" target="_blank">Mulakan Chat</a>
        </div>
    </div>

    <script>
        function togglePopup() {
            const popup = document.getElementById('whatsappPopup');
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
        }
    </script>
</body>
</html>
