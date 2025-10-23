@extends('layouts.layout3')

@section('content')

<style>
    body {
        font-family: 'Roboto', Arial, sans-serif;
        background-color: #f4f6f9;
        color: #333;
        margin: 0;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    h2 {
        color: #007bff;
        font-weight: bold;
        text-align: center;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        margin-bottom: 40px;
    }

    .slideshow {
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        position: relative;
        max-width: 600px;
        margin: 0 auto 30px auto;
        background-color: #fff;
    }

    .slides {
        display: flex;
        transition: transform 0.6s ease-in-out;
        will-change: transform;
    }

    .slide {
        min-width: 100%;
        box-sizing: border-box;
    }

    .slide img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 15px;
        object-fit: cover;
        transition: transform 0.8s ease-in-out;
    }

    .slide:hover img {
        transform: scale(1.05);
    }

    .navigation {
        position: absolute;
        top: 50%;
        width: 100%;
        display: flex;
        justify-content: space-between;
        transform: translateY(-50%);
    }

    .navigation button {
        background-color: rgba(0, 0, 0, 0.6);
        border: none;
        border-radius: 50%;
        padding: 12px;
        color: white;
        font-size: 18px;
        cursor: pointer;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        transition: background-color 0.3s;
    }

    .navigation button:hover {
        background-color: rgba(0, 0, 0, 0.8);
    }

    .dots {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 15px;
    }

    .dot {
        width: 14px;
        height: 14px;
        background-color: rgba(0, 0, 0, 0.4);
        border-radius: 50%;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .dot.active {
        background-color: #007bff;
    }

    .dot:hover {
        background-color: #0056b3;
    }

    .download-link {
        display: inline-block;
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        font-weight: bold;
        text-decoration: none;
        border-radius: 25px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        transition: background-color 0.3s, transform 0.2s;
    }

    .download-link:hover {
        background-color: #0056b3;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .navigation button {
            padding: 8px;
            font-size: 14px;
        }

        .dot {
            width: 10px;
            height: 10px;
        }

        .download-link {
            font-size: 14px;
            padding: 8px 16px;
        }
    }
</style>

<div class="container">
    <h2>Manual Pengguna</h2>

    <!-- Slideshow Section -->
    <div class="slideshow">
        <div class="slides" id="slides">
            <div class="slide"><img src="{{ asset('images/1.png') }}" alt="Step 1"></div>
            <div class="slide"><img src="{{ asset('images/8.png') }}" alt="Step 2"></div>
            <div class="slide"><img src="{{ asset('images/9.png') }}" alt="Step 3"></div>
            <div class="slide"><img src="{{ asset('images/10.png') }}" alt="Step 4"></div>
            <div class="slide"><img src="{{ asset('images/11.png') }}" alt="Step 5"></div>
            <div class="slide"><img src="{{ asset('images/12.png') }}" alt="Step 5"></div>
            <div class="slide"><img src="{{ asset('images/13.png') }}" alt="Step 5"></div>
            <div class="slide"><img src="{{ asset('images/14.png') }}" alt="Step 5"></div>
        </div>
    </div>

    <div class="dots" id="dots"></div>

    <div class="text-center" style="margin-top: 20px;">
        <a href="https://pdflink.to/7f02903f/" class="download-link">Muat Turun User Manual</a>
    </div>
</div>

<script>
    const slides = document.getElementById('slides');
    const slide = document.querySelectorAll('.slide');
    const prev = document.getElementById('prev');
    const next = document.getElementById('next');
    const dotsContainer = document.getElementById('dots');

    let currentIndex = 0;

    // Generate dots for navigation
    slide.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (index === 0) dot.classList.add('active');
        dotsContainer.appendChild(dot);

        dot.addEventListener('click', () => {
            currentIndex = index;
            updateSlidePosition();
        });
    });

    const dots = document.querySelectorAll('.dot');

    prev.addEventListener('click', () => {
        currentIndex = (currentIndex > 0) ? currentIndex - 1 : slide.length - 1;
        updateSlidePosition();
    });

    next.addEventListener('click', () => {
        currentIndex = (currentIndex < slide.length - 1) ? currentIndex + 1 : 0;
        updateSlidePosition();
    });

    function updateSlidePosition() {
        slides.style.transform = `translateX(-${currentIndex * 100}%)`;
        dots.forEach(dot => dot.classList.remove('active'));
        dots[currentIndex].classList.add('active');
    }

    // Auto slide functionality
    let autoSlideInterval = setInterval(() => {
        next.click();
    }, 5000);

    // Pause auto slide on hover
    document.querySelector('.slideshow').addEventListener('mouseover', () => {
        clearInterval(autoSlideInterval);
    });

    document.querySelector('.slideshow').addEventListener('mouseout', () => {
        autoSlideInterval = setInterval(() => {
            next.click();
        }, 5000);
    });
</script>

@endsection
