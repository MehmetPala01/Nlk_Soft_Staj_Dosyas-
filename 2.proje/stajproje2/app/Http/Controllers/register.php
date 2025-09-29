<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use App\Models\User; 
class Register extends Controller
{
    public function showForm(): View
    {
        return view('register');
    }

    public function processForm(Request $request)
    {
        $request->validate([
            'name'=> 'required|string|min:3|max:255',
            'email' => 'required|string|max:255|email|unique:users', 
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password)
        ]);

        return redirect()->route('login')->with('status','Registration successful, you can now log in');
    }
}
