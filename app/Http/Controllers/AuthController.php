<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)
            ->where('password', $request->password)
            ->first();

        if ($user) {

            session([
                'user_id' => $user->id,
                'user_name' => $user->name
            ]);

            return redirect('/home');
        }

        return back()->with('error', 'Credenciales incorrectas');
    }

    public function home()
    {
        if (!session()->has('user_id')) {
            return redirect('/');
        }

        return view('home');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/');
    }
}
