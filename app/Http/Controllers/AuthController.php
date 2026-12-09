<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login'); // или view('login')
    }
    public function showRegister() {
        return view('auth.register');
    }
    public function login(Request $request) {
        // пока просто редирект
        return redirect('/');
    }
    public function register(Request $request) {
        return redirect('/');
    }
}
