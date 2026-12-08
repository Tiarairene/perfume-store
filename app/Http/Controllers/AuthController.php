<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_user' => 'required',
            'email_user' => 'required|email|unique:users,email_user',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'nama_user' => $request->nama_user,
            'email_user' => $request->email_user,
            'telepon' => $request->telepon,
            'password' => Hash::make($request->password),
            'alamat' => $request->alamat,
        ]);

        session([
            'user_id' => $user->id_user,
            'user_name' => $user->nama_user,
        ]);

        return redirect()->route('home');
    }

    public function login(Request $request)
    {
        $user = User::where('email_user', $request->email_user)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email_user' => 'Email atau password salah.',
            ]);
        }

        session([
            'user_id' => $user->id_user,
            'user_name' => $user->nama_user,
        ]);

        return redirect()->route('home');
    }

    public function logout()
    {
        session()->forget(['user_id', 'user_name']);

        return redirect()->route('home');
    }
}
