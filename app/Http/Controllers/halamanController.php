<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class halamanController extends Controller
{
    // Method to handle 'aboutk' page
    public function aboutk()
    {
        return view('halaman.aboutk');
    }

    // Method to handle 'utama' page
    public function utama()
    {
        return view('halaman.utama'); // Mengarahkan ke fail view bernama 'utama.blade.php'
    }

    // Method to handle 'contact' page
    public function contact()
    {
        return view('halaman.contact'); // Mengarahkan ke fail view bernama 'contact.blade.php'
    }
    public function manual()
    {
        // Return a view for the manual page
        return view('halaman.manual'); // Replace 'halaman.manual' with your Blade file's path
    }
    // Method to handle 'services' page
    public function services()
    {
        return view('halaman.services'); // Mengarahkan ke fail view bernama 'services.blade.php'
    }

    // Method to handle 'portfolio' page
    public function portfolio()
    {
        return view('halaman.portfolio'); // Mengarahkan ke fail view bernama 'portfolio.blade.php'
    }

    // Method to handle dynamic pages
    public function dynamicPage($pageName)
    {
        return view("halaman." . $pageName); // Mengarahkan ke fail view dinamik seperti 'halaman.nama.blade.php'
    }

    // Method to handle 'faq' page
    public function faq()
    {
        return view('halaman.faq'); // Mengarahkan ke fail view bernama 'faq.blade.php'
    }

    // Method to handle 'terms' page
    public function terms()
    {
        return view('halaman.terms'); // Mengarahkan ke fail view bernama 'terms.blade.php'
    }
}
