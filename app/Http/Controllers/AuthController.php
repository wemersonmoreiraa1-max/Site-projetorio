<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:200',
            'email' => 'required|email|unique:users',
            'senha' => 'required|min:6',
        ]);

        $user = User::create([
            'nome' => $data['nome'],
            'email' => $data['email'],
            'password' => Hash::make($data['senha']),
            'role' => 'CLIENTE'
        ]);

        // retornar token (Sanctum)
        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json(['user'=>$user,'token'=>$token]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'=>'required|email',
            'senha'=>'required'
        ]);

        $user = User::where('email',$credentials['email'])->first();
        if (!$user || !Hash::check($credentials['senha'],$user->password)) {
            return response()->json(['error'=>'Credenciais inválidas'],401);
        }

        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json(['user'=>$user,'token'=>$token]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['status'=>'ok']);
    }
}
