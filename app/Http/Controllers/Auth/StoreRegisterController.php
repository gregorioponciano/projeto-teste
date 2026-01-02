<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class StoreRegisterController extends Controller
{


    public function __invoke(Request $request)
    { 
            $request->validate([
            'nome' => ['required', 'max:100'],
            'email' =>  ['required', 'unique:users', 'max:255'],
            'password' => ['required', 'min:2']
        ]);

            User::create([
            'name' => $request->nome,
            'email' => $request->email,
            'password' => $request->password
            ]);
    return redirect()->route('login.show')->with('sucesso', 'deu certo');
    }
}
