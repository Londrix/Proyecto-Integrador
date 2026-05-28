<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Función de registro de usuario
    public function register(Request $request){
        //validar los datos del formulario

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()->route('login')->with('success', 'Registro exitoso. Por favor, inicia sesión.');

    }
    // Función de inicio de sesión
    public function login (Request $request){
        //validacion de los datos del formulario
        $credentials = [
            "email" => $request->email,
            "password" => $request->password,

        ];
        
        $remember = ($request->has('remember') ? true : false);

        // Intentamos autenticar al usuario con las credenciales proporcionadas
        if(Auth::attempt($credentials, $remember)){
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));

        }else{
            return redirect()->route('login')->with('error', 'Credenciales inválidas. Por favor, intenta de nuevo.');
        }

    }
    // Función de cierre de sesión
    public function logout (Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request ->session()->regenerateToken();

        return redirect(route('login'));
    }
}
