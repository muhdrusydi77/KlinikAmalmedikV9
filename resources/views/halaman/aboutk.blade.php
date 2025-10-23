@extends('layouts.layout3')

@section('content')

    <h2 class="text-center mb-4" style="color: #007bff; font-weight: bold; text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);">Tentang Klinik</h2>

    <div class="container mt-4">
        <div class="about-container">
            <div class="left-section">
                <div class="clinic-description">
                    <a href="{{route('halaman.utama')}}">
                        <div class="logo-line"></div>
                    </a>

                    <div class="clinic-info">
                        <p><strong>Nama Klinik:</strong> Poliklinik Amalmedik</p>
                        <p><strong>Alamat:</strong> 317B, Lorong Kedah, Melawati Square Taman Melawati, 53100 Kuala Lumpur</p>
                        <p><strong>Telefon:</strong> 6011 – 6326 6005</p>
                    </div>
                </div>
            </div>

            <div class="right-section">
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.558438024195!2d101.7485999731007!3d3.209969852779664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc38355b43e0e3%3A0x66f9e4964a9276b5!2sPoliklinik%20Amalmedik%20Taman%20Melawati%20(Sakit%20Sendi%20Lutut%2C%20kaki%20Bahu%2C%20Sunat%20Kanak2%2C%20Sunat%20Dewasa%2C%20Sakit%20Telinga%2C%20etc)!5e0!3m2!1sen!2smy!4v1732897092967!5m2!1sen!2smy"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        style="border: 0; width: 100%; height: 300px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);"></iframe>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
<style>
    /* WhatsApp Button */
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
        font-size: 24px;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .whatsapp-logo:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
    }

    /* WhatsApp Popup */
    .whatsapp-popup {
        position: fixed;
        bottom: 80px;
        right: 20px;
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        padding: 15px;
        width: 270px;
        display: none;
        animation: fadeIn 0.3s ease-out;
        z-index: 1000;
    }

    .whatsapp-popup p {
        margin: 0 0 10px;
        font-size: 14px;
    }

    .whatsapp-popup a {
        display: block;
        background-color: #25d366;
        color: white;
        text-align: center;
        padding: 10px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
    }

    .whatsapp-popup a:hover {
        background-color: #1ebf5b;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* General Styles */
    body {
        font-family: 'Roboto', Arial, sans-serif;
        background-color: #f8f9fa;
        color: #333;
        margin: 0;
    }

    .about-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: space-between;
        max-width: 1200px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    .left-section {
        flex: 1;
        margin-right: 20px;
    }

    .right-section {
        flex: 1;
    }

    .clinic-description {
        font-size: 16px;
        line-height: 1.6;
        color: #555;
    }

    .clinic-info h4 {
        color: #007bff;
        margin-bottom: 10px;
    }

    .clinic-info p {
        margin: 5px 0;
    }

    .map-container iframe {
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .map-caption {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
        color: #007bff;
    }

    @media screen and (max-width: 768px) {
        .about-container {
            flex-direction: column;
        }

        .left-section, .right-section {
            margin: 0;
        }
    }
</style>
@endpush
