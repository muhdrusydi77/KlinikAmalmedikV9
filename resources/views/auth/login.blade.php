<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Tambah Meta Viewport di sini -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Link kepada Bootstrap dan Font Awesome -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<style>
    html, body {
    height: 100%;
    margin: 0; /* Hapuskan margin default */
    padding: 0;


}
    body {
        font-family: 'Roboto', sans-serif;
    background-image: url("{{ asset('images/gok.jpg') }}");
    background-size: cover; /* Ensures the image covers the entire screen */
    background-position: center; /* Centers the background image */
    background-repeat: no-repeat; /* Prevents the image from repeating */




    /* Optional, to make the image cover the entire screen */
    background-position: center; /* Optional, to center the image */


    }

    .form-container {
        max-width: 450px;
        margin: 50px auto;
        padding: 30px;
        background: linear-gradient(to bottom right, #ffffff, #e6f7ff);
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        border: 1px solid #d1e7ff;

    }

    .form-title {
        text-align: center;
        font-size: 1.5rem;
        color: #004e89;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: bold;
        color: #004e89;
    }

    .text-danger {
        font-size: 0.875em;
        color: #e63946;
    }

    .btn-primary {
        background-color: #004e89;
        border: none;
        width: 100%;
        font-weight: bold;
        padding: 12px;
        border-radius: 10px;
        margin-top: 15px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0077b6;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .link-section a {
        color: #0077b6;
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
        margin-top: 10px;
    }

    .link-section a:hover {
        color: #004e89;
        text-decoration: underline;
    }

    .form-check-label {
        color: #004e89;
    }

    .logo-container {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 20px;
}

.logo-container img {
    width: 100%; /* Adjust size according to container */
    height: auto;
}

.logo {
    display: flex;
    margin: 0 auto 20px;
    max-width: 300px; /* Increase this value for a larger logo */
}

    .header-slogan {
        text-align: center;
        color: #007b7f;
        font-style: italic;
        margin-bottom: 30px;
    }
    .header-slogan {
        text-align: center;
        color: #007b7f;
        font-style: italic;
        margin-bottom: 30px;
    }

.back-button {
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa; /* Latar belakang putih */
    border: 1px solid #ddd;    /* Border ringan */
    border-radius: 50%;        /* Bentuk bulat */
    width: 40px;               /* Lebar butang */
    height: 40px;              /* Tinggi butang */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Bayangan */
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.back-button:hover {
    background-color: #e6f7ff; /* Tukar warna semasa hover */
}

.back-arrow {
    width: 20px; /* Saiz panah */
    height: auto;
}
.video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 150%;
            object-fit: cover; /* Ensures the video covers the entire background */
            z-index: -1; /* Places the video behind the content */
        }

        .content {
            position: relative;
            z-index: 1; /* Ensures the content is above the video */
            text-align: center;
            color: white;
            padding: 100px;
        }

/* Responsive Design */
@media (max-width: 768px) {
    /* Form container width */
    .form-container {
        padding: 20px;
        max-width: 90%;  /* Adjust form width for small screens */
    }

    .form-title {
        font-size: 1.25rem;  /* Make the form title slightly smaller */
    }

    /* Reduce logo size */
    .logo {
        max-width: 250px;
    }

    /* Adjust text size */
    .header-slogan {
        font-size: 1.1rem;
        margin-bottom: 20px;
    }

    /* Adjust spacing of elements */
    .form-container {
        margin: 30px auto;
        padding: 20px;
    }

    /* Form input fields */
    .form-group input, .form-group textarea {
        font-size: 0.9rem;  /* Adjust font size for small screens */
    }

    /* Adjust button size */
    .btn-primary {
        padding: 10px;
    }

    /* Adjust link section font size */
    .link-section a {
        font-size: 0.9rem;
    }

    /* Adjust margins for smaller screens */
    .text-danger {
        font-size: 0.75rem;
    }
}

@media (max-width: 480px) {
    /* Further adjustments for very small screens */
    .form-container {
        max-width: 100%;
        padding: 15px;
    }

    .form-title {
        font-size: 1rem;
    }

    .header-slogan {
        font-size: 1rem;
    }

    .logo {
        max-width: 200px;
    }

    .btn-primary {
        padding: 8px;
    }

    .link-section a {
        font-size: 0.8rem;
    }

    .text-danger {
        font-size: 0.7rem;
    }

    }
</style>

<div class="header-container">

<div class="container form-container">

    <!-- Logo -->
    <img src="{{ asset('images/logo.jpg') }}" alt="Klinik Logo" class="logo">
    <div class="header-slogan">"Komitmen Kami, Kesihatan Anda"</div>
    <!-- Status Session -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        <h4 class="form-title">Log Masuk Pengguna</h4>
        @csrf


        <!-- No Kad Pengenalan -->
        <div class="mb-3">
            <label for="no_kad_pengenalan" class="form-label">No Kad Pengenalan</label>
            <input id="no_kad_pengenalan"placeholder="Sila isi no kad pengenalan tanpa “-“" class="form-control" type="text" name="no_kad_pengenalan" :value="old('no_kad_pengenalan')" required autofocus autocomplete="username" />
            @error('no_kad_pengenalan')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Kata Laluan -->
        <div class="mb-3">
            <label for="password" class="form-label">Kata Laluan</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" />
            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" id="show-password" class="form-check-input">
            <label for="show-password" class="form-check-label">Tunjuk Kata Laluan</label>
        </div>

        <!-- Ingat Saya -->
        <div class="form-check mb-3">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label">Ingat Saya</label>
        </div>

        <!-- Pautan dan Butang -->
        <div class="link-section">
            <a href="{{ route('register') }}">Belum Mempunyai Akaun?</a> <br>

            @if (Route::has('password.request'))
                <a href="https://api.whatsapp.com/send?phone=601163266005&text=Hi%20Poliklinik%20Amalmedik">Lupa Kata Laluan?</a>
            @endif &nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp
            &nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp&nbsp;&nbsp<i class="fas fa-user-shield"></i> <a href="{{ route('admin.login') }}">Admin</a> <br>
        </div>

        <button type="submit" class="btn btn-primary">Log Masuk</button>
    </form>
    <script>
        // Show or hide password
        document.getElementById('show-password').addEventListener('change', function() {
            const passwordField = document.getElementById('password');
            if (this.checked) {
                passwordField.type = 'text';  // Show password
            } else {
                passwordField.type = 'password';  // Hide password
            }
        });
    </script>
</div>
