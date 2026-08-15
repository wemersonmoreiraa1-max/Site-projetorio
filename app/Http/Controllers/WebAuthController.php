<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class WebAuthController extends Controller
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
        $data = $request->validate([
            'nome'=>'required|string|max:200',
            'email'=>'required|email|unique:users',
            'senha'=>'required|min:6|confirmed',
        ], ['senha.confirmed'=>'As senhas não conferem.']);

        $user = User::create([
            'nome'=>$data['nome'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['senha']),
            'role'=>'CLIENTE'
        ]);

        Auth::login($user);
        return redirect()->route('client.dashboard');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'=>'required|email',
            'senha'=>'required'
        ]);

        if (Auth::attempt(['email'=>$credentials['email'],'password'=>$credentials['senha']])) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->role === 'ADMIN') return redirect()->route('admin.dashboard');
            if ($user->role === 'FUNCIONARIO') return redirect()->route('employee.dashboard');
            return redirect()->route('client.dashboard');
        }

        return back()->withErrors(['email'=>'Credenciais inválidas'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
