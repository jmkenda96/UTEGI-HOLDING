<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        try {
            $validated=$request->validate([
                'email'=>'required|email',
                'password'=>'required|string',
            ]);

            if(Auth::attempt($validated)){
                if(Auth::user()->role === 'admin')
                    {
                        return redirect()->route('admin.dashboard')->with('success', 'Log in successful');
                    }
            }

            else {
                return redirect()->back()->with('failure', 'invalid credentials');
            }
        }

        catch(\Exception $e)
        {
            Log::alert('Login Error: ' . $e->getMessage());
            return redirect()->back()->with('failure', 'Something went wrong!');
        }

    }
}
