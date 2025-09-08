<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class AuthController extends Controller
{
    public function login(Request $request)
    {
        //validar request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        //tentar autenticar
        $email = $request->input('email');
        $password = $request->input('password');
        $attempt = auth()->attempt(
            [
                'email' => $email, 
                'password' => $password
            ]
        );

        if ($attempt) {
            $user = auth()->user();
            $token = $user->createToken($user->name)->plainTextToken;

            //retornar token
            return response()->json(
                [
                    'message' => 'Login realizado com sucesso',
                    'token' => $token,
                ], 200
            );
        } else {
            return response()->json(['message' => 'Email ou senha incorretos'], 401);
        }
    }
}
