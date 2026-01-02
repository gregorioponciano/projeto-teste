<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DestroyUserController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $id)
    {
        $user = User::findOrFail($id);
       $user->delete();
       return back();
    }
}
