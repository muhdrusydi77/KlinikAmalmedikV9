<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_kad_pengenalan' => ['required', 'string', 'max:12', 'unique:users'],
            'country_code' => ['required', 'string', 'max:5'], // Country code is required
            'no_telefon' => ['required', 'string', 'max:15'], // Phone number should be a string
            'jantina' => ['required', 'in:Lelaki,Perempuan'],
            'alamat' => ['required', 'string', 'max:500'],
            'status_perkahwinan' => ['required', 'in:Bujang,Berkahwin,Duda,Janda'],
            'warganegara' => ['required', 'string', 'max:100', 'in:Warganegara,Bukan Warganegara'],
            'bangsa' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Get phone number from the request
        $phone_number = $request->no_telefon;

        // Remove the leading '0' from the phone number if it exists
        if (strpos($phone_number, '0') === 0) {
            $phone_number = substr($phone_number, 1);  // Remove leading '0'
        }

        // Combine country code and phone number into a full phone number
        $full_phone_number = '+' . $request->country_code . $phone_number;

        // Create a new user with the full phone number
        $user = User::create([
            'name' => $request->name,
            'no_kad_pengenalan' => $request['no_kad_pengenalan'],
            'no_telefon' => $full_phone_number, // Store full phone number with country code
            'jantina' => $request['jantina'],
            'alamat' => $request['alamat'],
            'status_perkahwinan' => $request['status_perkahwinan'],
            'warganegara' => $request['warganegara'],
            'bangsa' => $request['bangsa'],
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Fire Registered event
        event(new Registered($user));

        // Log the user in
        Auth::login($user);

        return redirect("dashboard")->withSuccess('Tahniah ! Anda Berjaya Daftar Sistem Kami !');
    }
}
