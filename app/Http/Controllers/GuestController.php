<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function index(){
        return view('welcome');
    }

    public function join(Request $request){
        $validated = $request->validate([
            'name' => ['required','string','min:2', 'max:40'],
        ]);

        $guest = Guest::create([
            'name' => $validated['name'],
            'token' => (string) Str::uuid(),
        ]);

        $request->session()->put('guest_id', $guest->id);

        return redirect()->route('home');
    }
}