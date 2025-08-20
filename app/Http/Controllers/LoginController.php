<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user =Auth::user();

            if ($user->roles === 'admin') {
                return redirect()->route('room.index');
            } else{
                return redirect()->route('booking.index');
            }
    }
        
            return back()->withErrors(['login' => 'Invalid username or password.']);
        }
}
