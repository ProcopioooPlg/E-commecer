<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
     public function showRegister(){
        return view('auth.register');
    }
     public function register(Request $request){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ],
        [
            'name.required' => 'O campo nome é obrigatório.',
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'O campo email deve ser um endereço de email válido.',
            'email.unique' => 'Este email já está em uso.',
            'password.required' => 'O campo senha é obrigatório.',
            'password.min' => 'A senha deve conter pelo menos 6 caracteres.'
        ]
        );

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        Auth::login($user);

        return redirect('/');
    }
     public function showLogin(){
        return view('auth.login');
    }
    
      public function login(Request $request){
        if(Auth::attempt($request->only('email','password'))){
            return redirect('/');
        }

        return back()->with('error', 'Login inválido');
    }
     public function logout(){
        Auth::logout();
        return redirect('/');
    }

}
