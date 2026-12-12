<?php

namespace App\Controllers;

class AuthController extends Controller
{
    public function showLogin()
    {
        return response()->render('auth.login');
    }

    public function login()
    {
        $credentials = request()->validate([
            'username' => 'string',
            'password' => 'string',
        ]);

        if ($credentials && auth()->login($credentials)) {
            return response()->redirect('/user');
        }

        $errors = $credentials ? auth()->errors() : request()->errors();

        return response()->render('auth.login', [
            'error' => reset($errors) ?: 'Login failed.',
            'username' => request()->get('username', false),
        ], 422);
    }

    public function logout()
    {
        auth()->logout();

        return response()->redirect('/auth/login');
    }
}
