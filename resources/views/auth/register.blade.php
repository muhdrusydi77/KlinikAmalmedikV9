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
        max-width: 600px;
        margin: 50px auto;
        padding: 30px;
        background-color: #e9f7f6; /* Warna lembut untuk tema klinik */
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }
    .form-title {
        text-align: center;
        margin-bottom: 20px;
        color: #007b7f; /* Warna korporat */
        font-weight: bold;
    }
    .form-label {
        font-weight: bold;
        margin-top: 15px;
    }
    .text-danger {
        font-size: 0.875em;
    }
    .btn-primary {
        width: 100%;
        margin-top: 20px;
        background-color: #007b7f;
        border-color: #007b7f;
    }
    .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 150%;
            object-fit: cover; /* Ensures the video covers the entire background */
            z-index: -1; /* Places the video behind the content */

        }
    .btn-primary:hover {
        background-color: #005f63;
        border-color: #005f63;
    }
    .form-check {
        margin-top: 10px;
    }
    .link-section {
        text-align: center;
        margin-top: 15px;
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

    .back-button {
    position: absolute; /* Position it relative to the container */
    top: 20px;          /* Adjust based on where you want the back button */
    left: 20px;         /* Adjust based on where you want the back button */
    cursor: pointer;    /* Make the arrow appear clickable */
}

.back-arrow {
    width: 30px;  /* Adjust the size of the arrow */
    height: auto;
}
    .header-slogan {
        text-align: center;
        color: #007b7f;
        font-style: italic;
        margin-bottom: 30px;
    }
</style>



<div class="container form-container">
    <!-- Logo -->
    <img src="{{ asset('images/logo.jpg') }}" alt="Klinik Logo" class="logo">
    <br>
    <div class="header-slogan">"Komitmen Kami, Kesihatan Anda"</div>

    <video class="video-background" autoplay muted loop>
        <source src="{{ asset('video/belakang.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <form method="POST" action="{{ route('register') }}">
        <h4 class="form-title">Daftar Pengguna</h4>
        @csrf

     <!-- Name -->
<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input
        id="name"
        type="text"
        name="name"
        class="form-control"
        :value="old('name')"
        required
        autofocus
        autocomplete="name"
        placeholder="Sila masukkan nama penuh anda"
        oninput="toUpperCaseInput(this)"
    >
    @error('name')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<script>
    function toUpperCaseInput(input) {
        // Convert the value to uppercase
        input.value = input.value.toUpperCase();
    }
</script>


    <!-- No Kad Pengenalan -->
    <div class="mb-3">
        <label for="no_kad_pengenalan" class="form-label">No Kad Pengenalan</label>
        <input type="text" class="form-control" id="no_kad_pengenalan" name="no_kad_pengenalan" value="{{ old('no_kad_pengenalan') }}" placeholder="Sila isi no kad pengenalan tanpa “-“" required>
        @error('no_kad_pengenalan')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>


        <!-- No Telefon -->
        <div class="mb-3">
            <label for="no_telefon" class="form-label" placeholder="Enter phone number">No Telefon</label>
            <div class="input-group" placeholder="Enter phone number">
                <!-- Dropdown for country code selection -->
                <select class="form-select" id="country_code" name="country_code" placeholder="01....." required>
                    <option value="60" selected>Malaysia (+60)</option>
                    <option value="1">USA (+1)</option>
                    <option value="44">UK (+44)</option>
                    <option value="91">India (+91)</option>
                    <option value="61">Australia (+61)</option>
                    <!-- Add more countries here as needed -->
                </select>


                <!-- Phone number input -->
                <input type="text" class="form-control" id="no_telefon" name="no_telefon" value="{{ old('no_telefon') }}" required>
            </div>
            @error('no_telefon')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

<!-- Jantina -->
<div class="mb-3">
<label for="jantina" class="form-label">Jantina</label>
<select class="form-control" id="jantina" name="jantina">
    <option value="" disabled selected>{{ ('*Sila Pilih Jantina*') }}</option>
    <option value="Lelaki" {{ old('jantina') == 'LELAKI' ? 'selected' : '' }}>LELAKI</option>
    <option value="Perempuan" {{ old('jantina') == 'PEREMPUAN' ? 'selected' : '' }}>PEREMPUAN</option>
</select>
@error('jantina')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>

<!-- Alamat -->
<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <input
        type="text"
        class="form-control"
        id="alamat"
        name="alamat"
        value="{{ old('alamat') }}"
        oninput="toUpperCaseInput(this)"
        placeholder="Sila masukkan alamat anda"
    >
    @error('alamat')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<script>
    function toUpperCaseInput(input) {
        // Convert the value to uppercase
        input.value = input.value.toUpperCase();
    }
</script>



<!-- Status Perkahwinan -->
<div class="mb-3">
<label for="status_perkahwinan" class="form-label">Status Perkahwinan</label>
<select class="form-control" id="status_perkahwinan" name="status_perkahwinan">
    <option value="" disabled selected>{{ ('*Sila Pilih Status Perkahwinan*') }}</option>
    <option value="Bujang" {{ old('status_perkahwinan') == 'BUJANG' ? 'selected' : '' }}>BUJANG</option>
    <option value="Berkahwin" {{ old('status_perkahwinan') == 'BERKAHWIN' ? 'selected' : '' }}>BERKAHWIN</option>
    <option value="Duda" {{ old('status_perkahwinan') == 'DUDA' ? 'selected' : '' }}>DUDA</option>
    <option value="Janda" {{ old('status_perkahwinan') == 'JANDA' ? 'selected' : '' }}>JANDA    </option>
</select>
@error('status_perkahwinan')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>

<!-- Warganegara -->
<div class="mb-3">
<label for="warganegara" class="form-label">Kewarganegaraan</label><br>
<div class="form-check">
    <input type="radio" id="warganegara" name="warganegara" value="Warganegara" {{ old('warganegara') == 'WARGANEGARA' ? 'checked' : '' }}>
    <label for="warganegara" class="form-check-label">WARGANEGARA</label>
</div>
<div class="form-check">
    <input type="radio" id="bukanwarganegara" name="warganegara" value="Bukan Warganegara" {{ old('warganegara') == 'BUKAN WARGANEGARA' ? 'checked' : '' }}>
    <label for="bukanwarganegara" class="form-check-label">BUKAN WARGANEGARA</label>
</div>
@error('warganegara')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>

<!-- Bangsa -->
<div class="mb-3">
<label for="bangsa" class="form-label">Bangsa</label>
<select class="form-control" id="bangsa" name="bangsa">
    <option value="" disabled selected>{{ ('*Sila Pilih Bangsa*') }}</option>
    <option value="Melayu" {{ old('bangsa') == 'MELAYU' ? 'selected' : '' }}>MELAYU</option>
    <option value="Cina" {{ old('bangsa') == 'CINA' ? 'selected' : '' }}>CINA</option>
    <option value="India" {{ old('bangsa') == 'INDIA' ? 'selected' : '' }}>INDIA</option>
    <option value="Lain-lain" {{ old('bangsa') == 'LAIN-LAIN' ? 'selected' : '' }}>LAIN-LAIN</option>
</select>
@error('bangsa')
    <div class="text-danger">{{ $message }}</div>
@enderror
</div>

<!-- Email Address -->
<div class="mb-3">
<x-input-label for="email" :value="('Email')" />
<x-text-input id="email" class="form-control" type="email" name="email" :value="old('email')" required autocomplete="username" />
<x-input-error :messages="$errors->get('email')" class="text-danger mt-2" />
</div>
<!-- Password -->
<div class="mb-3">
<x-input-label for="password" :value="('Password')" />
<x-text-input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" />
<x-input-error :messages="$errors->get('password')" class="text-danger mt-2" />
</div>

<div class="mb-3 form-check">
    <input type="checkbox" id="show-password" class="form-check-input">
    <label for="show-password" class="form-check-label">Tunjuk Kata Laluan</label>
</div>

<!-- Confirm Password -->
<div class="mb-3">
<x-input-label for="password_confirmation" :value="('Confirm Password')" />
<x-text-input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" />
<x-input-error :messages="$errors->get('password_confirmation')" class="text-danger mt-2" />
</div>

<div class="mb-3 form-check">
    <input type="checkbox" id="show-password2" class="form-check-input">
    <label for="show-password2" class="form-check-label">Tunjuk Kata Laluan</label>
</div>
<!-- Register Button -->
<button type="submit" class="btn btn-primary">{{ ('Daftar') }}</button>

<!-- Link to Login -->
<div class="link-section">
<a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
    {{ ('Sudah Mempunyai Akaun ?') }}
</a>
</div>
    </form>
</div>
<script>
    // Toggle password visibility for the first password field
    document.getElementById('show-password').addEventListener('change', function () {
        const passwordField = document.getElementById('password');
        if (this.checked) {
            passwordField.type = 'text'; // Show password
        } else {
            passwordField.type = 'password'; // Hide password
        }
    });

    // Toggle password visibility for the confirm password field
    document.getElementById('show-password2').addEventListener('change', function () {
        const passwordConfirmField = document.getElementById('password_confirmation');
        if (this.checked) {
            passwordConfirmField.type = 'text'; // Show password
        } else {
            passwordConfirmField.type = 'password'; // Hide password
        }
    });
</script>
