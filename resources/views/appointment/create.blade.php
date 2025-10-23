@extends('layouts.layout')

@section('content')
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Janji Temu</title>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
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
            background-color: #f4f7fa;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .main-container {
            display: flex;
            gap: 20px;
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
        }

        .form-container, .calendar-container {
            width: 48%;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.15);
            border: 1px solid #e0e0e0;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        input[type="text"], input[type="date"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ced4da;
            font-size: 14px;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .button-grid {
            display: grid;
            flex-wrap: wrap;
            gap: 10px;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); /* Automatically adjusts the number of columns based on screen width */
            justify-items: center; /* Center buttons horizontally */
            align-items: center; /* Center buttons vertically */
        }

        .button-grid button {
            background-color: green;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
            font-size: 14px;
            width: 100%; /* Ensures buttons are responsive and fit inside their grid cell */
            max-width: 100px; /* Sets a max width for buttons */

        }

        .button-grid button:hover {
            background-color: #0056b3;
        }

        .button-grid button.disabled {
            background-color: #d9534f;
            color: white;
            cursor: not-allowed;
        }

        .button-grid button.selected {
            background-color: whitesmoke;
            color: black;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            width: 90%;
            max-width: 400px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }

        .modal-content h2 {
            margin-bottom: 10px;
            color: #333;
        }

        .close-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        .close-btn:hover {
            background-color: #0056b3;
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .form-container, .calendar-container {
                width: 100%;
            }
        }



 .hint-container {
            margin-bottom: 15px;
            display: flex;
            gap: 10px;
        }

        .status-indicator {
            width: 15px;
            height: 15px;
            border-radius: 50%;
        }

        .status-indicator.available {
            background-color: green;
        }

        .status-indicator.unavailable {
            background-color: red;
        }

        .status-indicator.selected {
            background-color: white;
            border: 2px solid #007bff;
        }

        .hint-container span {
            font-size: 14px;
            color: black;
        }

        .close-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        .close-btn:hover {
            background-color: #0056b3;
        }
        .appointment-times {
    margin-top: 20px;
}

.status-hint {
    display: flex;
    justify-content: space-evenly;
    margin-top: 15px;
}

.status {
    width: 25px;
    height: 25px;
    border-radius: 50%;
    display: inline-block;
    margin: 0 10px;
}

/* Green Circle (Free) */
.status.free {
    background-color: #28a745; /* Green */
}

/* Red Circle (Booked) */
.status.booked {
    background-color: #dc3545; /* Red */
}

/* White Circle (Choose) */
.status.choose {
    background-color: #ffffff; /* White */
    border: 2px solid #007bff; /* Blue border */
}

        .cancel-btn {
            background-color: red;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        .cancel-btn:hover {
            background-color: red;
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }

            .form-container, .calendar-container {
                width: 100%;
            }
              /* Modal Styles */
    .modal {
        display: none; /* Hidden by default */
        position: fixed; /* Stay in place */
        z-index: 1; /* Sit on top */
        left: 0;
        top: 0;
        width: 100%; /* Full width */
        height: 100%; /* Full height */
        overflow: auto; /* Enable scroll if needed */
        background-color: rgba(0, 0, 0, 0.5); /* Black with opacity */
        padding-top: 60px;
    }

    .modal-content {
        background-color: #fff;
        margin: auto;
        padding: 20px;
        border-radius: 10px;
        width: 80%;
        max-width: 500px;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
    }

    h2 {
        text-align: center;
        color: #333;
        font-size: 24px;
        margin-bottom: 20px;
    }

    .modal-body {
        font-size: 16px;
        color: #555;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .modal-body p {
        margin: 10px 0;
    }

    .modal-footer {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .close-btn, .cancel-btn {
        padding: 10px 20px;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        border: none;
    }

    .close-btn {
        background-color: #007bff;
        color: white;
    }

    .close-btn:hover {
        background-color: #0056b3;
    }

    .cancel-btn {
        background-color: #f44336;
        color: white;
    }

    .cancel-btn:hover {
        background-color: #d32f2f;
    }

    @media (max-width: 768px) {
        .modal-content {
            width: 90%;
        }

        h2 {
            font-size: 20px;
        }
    }
        }

        .alert-box {
    position: fixed;
    top: 20px;
    right: 20px;
    background-color: #28a745; /* Warna hijau untuk kejayaan */
    color: white;
    padding: 15px 20px;
    border-radius: 8px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
    font-size: 16px;
    display: none; /* Disembunyikan secara default */
    z-index: 1000; /* Supaya muncul di atas elemen lain */
    animation: fadeOut 5s forwards; /* Untuk animasi keluar */
}

@keyframes fadeOut {
    0% {
        opacity: 1;
    }
    80% {
        opacity: 1;
    }
    100% {
        opacity: 0;
        transform: translateY(-20px);
    }
}
    </style>
</head>
<body>
    <h2 class="text-center mb-4" style="color: #007bff; font-weight: bold;">Tempah Janji Temu</h2>
<div class="main-container">
    <div class="form-container">
        <form id="appointmentForm" action="{{ route('appointment.store') }}" method="post">


            @csrf


            <div class="form-group">
                <label for="No_kp">No Kp</label>
                <input type="text" name="no_kp" id="no_kp" value="{{auth()->user()->no_kad_pengenalan}}" readonly>
            </div>

            <div class="form-group">
                <label for="No_kp">Nama</label>
                <input type="text" name="nama" id="nama" value="{{auth()->user()->name}}" readonly>
            </div>

            <div class="form-group">
                <label for="No_kp">No Telefon</label>
                <input type="text" name="no_telefon" id="no_telefon" value="{{auth()->user()->no_telefon}}" readonly>
            </div>

            <div class="form-group">
                <label for="Simptom">Simptom Pesakit</label>
                <input type="text" id="simptom" name="simptom" placeholder="Masukkan Simptom" required>
            </div>
            <div class="form-group">
                <label for="doktor">Pilih Doktor Anda</label>
                <select name="doktor" class="form-control" id="doktor" onchange="tukarGambar()" required>
                    <option value="" disabled selected>Sila Pilih Doktor Anda</option>
                    <option value="Dr. Wan Muhammad Ali Wan Jalaludin">Dr. Wan Muhammad Ali Wan Jalaludin</option>
                    <option value="Dr. Nur Khalilah Ahmad Zaki">Dr. Nur Khalilah Ahmad Zaki</option>
                    <option value="Dr. Rusnajwa">Dr. Rusnajwa</option>
                </select>
            </div>
            <div id="gambar-container" style="margin-top: 20px;">
                <img id="gambar-doktor" src="" alt="Gambar Doktor" style="max-width: 200px; max-height: 100px; display: none;">
            </div>

            <script>
            function tukarGambar() {
                const gambarDoktor = document.getElementById('gambar-doktor');
                const pilihan = document.getElementById('doktor').value;

                // Peta nama doktor kepada gambar
                const petaGambar = {
                    "Dr. Wan Muhammad Ali Wan Jalaludin": "{{ asset('images/doc1.jpg') }}",
                    "Dr. Nur Khalilah Ahmad Zaki": "{{ asset('images/doc2.jpg') }}",
                    "Dr. Rusnajwa": "{{ asset('images/doc3.jpg') }}"
                };

                if (petaGambar[pilihan]) {
                    gambarDoktor.src = petaGambar[pilihan];
                    gambarDoktor.style.display = "block";
                } else {
                    gambarDoktor.style.display = "none";
                }
            }
            </script>

    </div>
    <div class="calendar-container">
        @csrf

        <div class="form-group">
            <label for="tarikh">Tarikh</label>
            <!-- Tetapkan minimum tarikh (hari ini) dan maksimum tarikh (1 bulan dari hari ini) -->
            <input type="date" id="tarikh" name="tarikh" value="{{ $tarikh }}"
                   onchange="validateDate()"
                   min="{{ date('Y-m-d') }}"
                   max="{{ date('Y-m-d', strtotime('+1 month')) }}">
        </div>
        <div class="form-group">

            <label for="Masa">Pilih Waktu Janji Temu:</label>
            <div class="status-hint">
                <span class="status free"></span><span class="status-text">Available</span>
                <span class="status booked"></span><span class="status-text">Unavailable</span>

            </div>
            <br>

            <div class="button-grid">
                @foreach(['09:00 AM', '10:00 AM', '11:00 AM','12:00 PM', '02:00 PM', '03:00 PM','04:00 PM', '05:00 PM', '06:00 PM','07:00 PM', '08:00 PM'] as $time)
                    <button type="button"
                            onclick="selectOption(this, '{{ $time }}')"
                            class="time-button {{ in_array($time, $unavailableTimes) ? 'disabled' : '' }}"
                            {{ in_array($time, $unavailableTimes) ? 'disabled' : '' }}>
                        {{ $time }}
                    </button>
                @endforeach
            </div>
            <input type="hidden" name="masa" id="Masa">
        </div>
        <div class="form-group">
            <input type="submit" value="Hantar">
        </div>
        </form>
    </div>
</div>

<div class="modal" id="reminderModal">
    <div class="modal-content">
        <h2>Adakah Anda Pasti Untuk Membuat Janji Temu?</h2>

        <div class="modal-body">
            <p><strong>No KP:</strong> <span id="noKP"></span></p>
            <p><strong>Nama:</strong> <span id="namaModal"></span></p>
            <p><strong>No Telefon:</strong> <span id="noTelefonModal"></span></p>
            <p><strong>Doktor Anda:</strong> <span id="doktorModal"></span></p>
            <p><strong>Tarikh:</strong> <span id="tarikhModal"></span></p>
            <p><strong>Waktu:</strong> <span id="waktuModal"></span></p>
        </div>
        <!-- Modal -->
    <div class="modal-overlay" id="modalOverlay"></div>
    <div class="modal" id="successModal">
        <h2>Tahniah!</h2>
        <p>Permohonan anda berjaya dihantar.</p>
        <button class="close-btn" onclick="closeModal()">Tutup</button>
    </div>

    <!-- Modal Footer -->
    <div class="modal-footer">
        <button class="close-btn" onclick="confirmSubmission()">Submit</button>
        <button class="cancel-btn" onclick="cancelSubmission()">Cancel</button>
    </div>
    </div>
</div>
<div class="modal-overlay" id="modalOverlay"></div>
<div class="modal" id="successModal">
    <h2>Tahniah!</h2>
    <p>Permohonan anda berjaya dihantar.</p>
    <button class="close-btn" onclick="closeModal()">Tutup</button>
</div>

<script>
    // Show the reminder modal
   // Show the reminder modal
function showModal() {
    // Ambil data dari form dan masukkan ke dalam modal
    document.getElementById('noKP').textContent = document.getElementById('no_kp').value;
    document.getElementById('namaModal').textContent = document.getElementById('nama').value;
    document.getElementById('noTelefonModal').textContent = document.getElementById('no_telefon').value;

    // Pastikan simptom yang dimasukkan pengguna dipaparkan

    document.getElementById('doktorModal').textContent = document.getElementById('doktor').value;
    document.getElementById('tarikhModal').textContent = document.getElementById('tarikh').value;
    document.getElementById('waktuModal').textContent = document.getElementById('Masa').value;

    // Paparkan modal
    document.getElementById('reminderModal').style.display = 'flex';
}

    // Close the modal and submit the form
    function confirmSubmission() {
        document.getElementById('reminderModal').style.display = 'none';
        document.getElementById('appointmentForm').submit(); // Submit the form after modal is closed
    }

    // Form submit handler
    document.getElementById('appointmentForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent the actual form submission
        showModal(); // Show the reminder modal
    });

    // Button selection function
    function selectOption(button, time) {
        if (button.classList.contains('disabled')) return;

        document.getElementById('Masa').value = time;
        document.querySelectorAll('.time-button').forEach(btn => btn.classList.remove('selected'));
        button.classList.add('selected');
    }

    // Update date function
    function updateDate() {
        const selectedDate = document.getElementById('tarikh').value;
        window.location.href = `?tarikh=${selectedDate}`;
    }

    function confirmSubmission() {
        document.getElementById('appointmentForm').submit(); // Submit the form after confirmation
    }

    // Cancel submission
    function cancelSubmission() {
        document.getElementById('reminderModal').style.display = 'none'; // Hide modal without submitting
    }

    document.getElementById('tarikh').setAttribute('min', new Date().toISOString().split('T')[0]);

// Update tarikh apabila tarikh dipilih
const today = new Date().toISOString().split('T')[0];
    const maxDate = new Date();
    maxDate.setMonth(maxDate.getMonth() + 1); // Tambah 1 bulan
    const maxDateString = maxDate.toISOString().split('T')[0];

    // Dapatkan elemen input tarikh
    const tarikhInput = document.getElementById('tarikh');
    tarikhInput.setAttribute('min', today); // Tetapkan minimum tarikh
    tarikhInput.setAttribute('max', maxDateString); // Tetapkan maksimum tarikh

    // Fungsi untuk mengawal dan memvalidasi tarikh yang dipilih
    function validateDate() {
        const selectedDate = tarikhInput.value;

        // Tarikh kurang dari hari ini
        if (new Date(selectedDate) < new Date(today)) {
            alert("Tarikh tidak sah! Sila pilih tarikh bermula dari hari ini.");
            tarikhInput.value = ""; // Kosongkan input jika tidak sah
            return;
        }

        // Tarikh lebih dari 1 bulan dari hari ini
        if (new Date(selectedDate) > new Date(maxDate)) {
            alert("Tarikh tidak sah! Sila pilih tarikh dalam tempoh 1 bulan sahaja.");
            tarikhInput.value = ""; // Kosongkan input jika tidak sah
            return;
        }

        // Redirect URL jika tarikh valid
        window.location.href = `?tarikh=${selectedDate}`;
    }


  document.getElementById('appointmentForm').addEventListener('submit', function (event) {
    event.preventDefault(); // Halang penghantaran automatik borang
    const successAlert = document.getElementById('successAlert');

    // Tunjukkan alert
    successAlert.style.display = 'block';

    // Sembunyikan alert selepas beberapa saat
    setTimeout(() => {
        successAlert.style.display = 'none';
        this.submit(); // Hantar borang selepas alert dipaparkan
    }, 5000); // 5 saat sebelum hantar borang

    // Papar modal selepas Submit ditekan
    function confirmSubmission() {
            document.getElementById('successModal').style.display = 'block';
            document.getElementById('modalOverlay').style.display = 'block';
        }

        // Tutup modal
        function closeModal() {
            document.getElementById('successModal').style.display = 'none';
            document.getElementById('modalOverlay').style.display = 'none';
        }

        // Cancel button action
        function cancelSubmission() {
            alert("Proses telah dibatalkan.");
        }
});

</script>
<!-- Tombol WhatsApp -->
    <div class="whatsapp-logo" onclick="togglePopup()">
        <i class="fab fa-whatsapp"></i>
    </div>

    <!-- Pop-Up WhatsApp -->
    <div class="whatsapp-popup" id="whatsappPopup">
        <p>Hubungi kami langsung di WhatsApp.</p>
        <a href="https://wa.me/60123456789" target="_blank">Mulai Chat</a>
    </div>

    <script>
        function togglePopup() {
            const popup = document.getElementById('whatsappPopup');
            popup.style.display = popup.style.display === 'block' ? 'none' : 'block';
        }
    </script>

</body>
</html>
@endsection
