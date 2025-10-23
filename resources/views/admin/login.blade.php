<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> <!-- FontAwesome -->
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
        }

        .form-container {
            max-width: 500px;
            margin: 80px auto;
            padding: 40px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e0e0e0;
        }

        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: #1d3557;
            font-size: 1.85rem;
            font-weight: 600;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
        }

        .text-danger {
            font-size: 0.875em;
            color: #e63946;
        }

        .btn-primary {
            width: 100%;
            margin-top: 20px;
            background-color: #457b9d;
            border-color: #457b9d;
            padding: 12px;
            font-size: 1.2rem;
            border-radius: 8px;
            transition: all 0.3s ease-in-out;
            text-transform: uppercase;
        }

        .btn-primary:hover {
            background-color: #1d3557;
            border-color: #1d3557;
        }

        .form-check {
            margin-top: 15px;
        }

        .form-control {
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 12px;
            font-size: 1rem;
            transition: border-color 0.3s ease-in-out;
        }

        .form-control:focus {
            border-color: #457b9d;
            box-shadow: 0 0 10px rgba(69, 123, 157, 0.25);
        }

        .password-toggle-btn {
            background-color: #f0f4f8;
            border: none;
            color: #457b9d;
            font-size: 14px;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 10px;
        }

        .password-toggle-btn:hover {
            color: #1d3557;
            text-decoration: underline;
        }

        .link-section {
            text-align: center;
            margin-top: 20px;
        }

        .link-section a {
            color: #457b9d;
            font-size: 0.9rem;
            text-decoration: none;
        }

        .link-section a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container form-container">
        <h3 class="form-title">Halaman Log Masuk Admin</h3>
        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <!-- ID Doktor -->
            <div class="mb-3">
                <label for="id_doktor" class="form-label">ID Doktor</label>
                <input id="id_doktor" class="form-control" type="text" name="id_doktor" value="{{ old('id_doktor') }}" required autofocus autocomplete="username">
                @error('id_doktor')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kata Laluan -->
            <div class="mb-3">
                <label for="password" class="form-label">Kata Laluan</label>
                <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password">
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                <!-- Butang Show Password -->
                <button type="button" id="togglePasswordBtn" class="password-toggle-btn">Show Password</button>
            </div>

            <!-- Ingat Saya -->
            <div class="form-check mb-3">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label for="remember_me" class="form-check-label">Ingat Saya</label>
            </div>

            <!-- Butang Log Masuk -->
            <button type="submit" class="btn btn-primary">Log Masuk</button>
        </form>

        <!-- Lupa Kata Laluan -->
        <div class="link-section">
            <a href="#">Lupa Kata Laluan?</a>
        </div>
    </div>

    <script>
        // JavaScript untuk fungsi Show Password
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const passwordField = document.getElementById('password');

        togglePasswordBtn.addEventListener('click', function () {
            // Tukar jenis medan kata laluan
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;

            // Tukar teks butang
            this.textContent = type === 'password' ? 'Show Password' : 'Hide Password';
        });
    </script>
</body>

</html>
