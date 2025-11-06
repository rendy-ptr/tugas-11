<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function registerIndex()
    {
        return view('register', [
            'title' => 'Register Page',
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'firstName' => 'required|string|max:255',
            'secondName' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
        ]);
        return redirect()->route('welcome.index', [
            'firstName' => $validatedData['firstName'],
            'secondName' => $validatedData['secondName'],
            'age' => $validatedData['age']
        ])->with('success', 'Registration successful!');
    }

    public function welcomeIndex(Request $request)
    {
        return view('welcome', [
            'title' => 'Welcome Page',
            'firstName' => $request->firstName,
            'secondName' => $request->secondName,
            'age' => $request->age,
        ]);
    }
}
