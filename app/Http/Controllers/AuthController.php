<?php

namespace App\Http\Controllers;

use App\Mail\welcomeMail;
use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use PhpParser\Node\Stmt\Return_;

class AuthController extends Controller
{
    //verifion si l'utilisateur est deja conecter ou non
    public function showSignUp(){
        if(Auth::check()){
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }
    public function showFormLogin(){
        if(Auth::check()){
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request ){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if(Auth::attempt($request->only("email","password"))){
            Return redirect()->intended('dashboard');
        }

        return back()->withErrors([
                'email' => 'Des informations sont incorrectes, veuillez réessayer!!!'
            ])->withInput();
    }
    //verifion les info pour la inscription
    public function signUp(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed'
            ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),

        ]);
        Mail::to($user->email)->send(new welcomeMail($user));
        return back()->with('sucess',"Inscription reussir .
        Un message de bienvenu a ete envoyer dans votre mail!!");
    }

    ///logout
    public function logout(){
        Auth::logout();
        return redirect('/login');
    }

}
