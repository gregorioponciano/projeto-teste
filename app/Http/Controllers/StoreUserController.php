<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreUserController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name' => ['required', 'max:100'],
            'email' =>  ['required', Rule::unique('users')->ignore($user), 'max:255', 'email'],
        ]);  
       $user->name = $request->name;
       $user->email = $request->email;
       $user->save();
       return back();
    }
}
