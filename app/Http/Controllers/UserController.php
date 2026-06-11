<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function register(Request $request){
        $incomingFields = $request->validate([
            'name'=>['required', 'min:3', 'max:15', Rule::unique('users', 'name')],
            'email'=>['required','email', Rule::unique('users', 'email')],
            'password'=>['required', 'min:6', 'max:100'],
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']);
        $user = User::create($incomingFields);
        Auth::login($user);
        return redirect('/');
    }

    public function login(Request $request){
        $incomingFields = $request->validate([
            'login-email'=>'required',
            'login-password'=>'required',
        ]);

        if(auth()->attempt(['email'=>$incomingFields['login-email'], 'password'=>$incomingFields['login-password']])){
            $request->session()->regenerate();
        }
        return redirect('/');
    }
    public function logout(){
        Auth::logout();
        return redirect('/');
    }
}