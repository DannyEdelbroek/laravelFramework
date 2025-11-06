<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\VarDumper\Caster\RedisCaster;   

class RegisteredUserController extends Controller
{
    function create()
    {
        return view('auth.register');
    }

    function store()
    {
        $validated = request()->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create($validated);

        Auth::login($user);

        return Redirect('/jobs');

    }
}
