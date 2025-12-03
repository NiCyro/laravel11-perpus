<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerpusController extends Controller
{
    // Guest Mode View
    public function guestHome()
    {
        return view('perpus.guest');
    }

    // Home mode setelah login
    public function index()
    {
        return view('home');
    }
}
