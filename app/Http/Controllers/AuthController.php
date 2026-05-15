<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        //TODO: Validar

        $credentials = $request->only(['email', 'password']);

        if(Auth::attempt($credentials)){
            return redirect()
                ->intended(route('news.index'))
                ->with('feedback.message', 'Sesión iniciada con éxito, ¡Bienvenido de nuevo!');
        }

        return redirect()
            ->back()
            ->withInput()
            ->with('feedback.message', 'Las credenciales son incorrectas')
            ->with('feedback.type', 'danger');

    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('auth.login')
            ->with('feedback.message', 'Sesion Cerrada Correctamente');
    }

    public function showRegister()
{
    return view('auth.register');
}

   public function register(Request $request)
   {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:6',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    Auth::login($user);

    return redirect()->route('dashboard');
    }

    public function showDashboard()
    {
    return view('dashboard');
    }

}
