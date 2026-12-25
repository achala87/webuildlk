<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Redirect;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Return people to the page they came from, but never back to a sign-in page
        if (! preg_match('#/(login|register|forgot-password|reset-password)([/?]|$)#', url()->previous())) {
            Redirect::setIntendedUrl(url()->previous());
        }
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {  //dd($request);
        $request->validate([
            'name' => ['required', 'string', 'max:80', 'not_regex:~https?:|www\.|[<>]~i'],
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
            'contact_no' => ['nullable', 'string', 'regex:~^\+?[0-9 ().-]{7,20}$~'],
            'address' => ['nullable', 'string', 'max:255', 'not_regex:~https?:|www\.|[<>]~i'],
        ], [
            'name.not_regex' => "Please enter your name without links or symbols like < and >.",
            'contact_no.regex' => 'Please enter a phone number using digits, for example 0771234567.',
            'address.not_regex' => 'Please enter an address without links.',
        ]);

        Auth::login($user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'contact_no' => $request->contact_no,
            'address' => $request->address,
            'password' => Hash::make($request->password),
        ]));

        event(new Registered($user));
        
        return redirect()->intended(RouteServiceProvider::HOME)->with('success','Welcome, '.$user->name.'. You are registered.');
    }
}
