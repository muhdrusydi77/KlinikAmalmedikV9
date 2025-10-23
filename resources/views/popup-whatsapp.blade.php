<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pop-Up WhatsApp</title>
    <!-- FontAwesome for WhatsApp Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .popup {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25d366;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .popup:hover {
            transform: scale(1.1);
        }
        .popup i {
            font-size: 20px;
        }
        .popup-text {
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="popup" onclick="openWhatsApp()">
        <i class="fab fa-whatsapp"></i>
        <span class="popup-text">Hubungi Kami di WhatsApp</span>
    </div>

    <script>
        function openWhatsApp() {
            const phoneNumber = '60123456789'; // Ganti dengan nomor WhatsApp Anda
            window.open(`https://wa.me/${phoneNumber}`, '_blank');
        }
    </script>
</body>
</html>
