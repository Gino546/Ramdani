<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Function index untuk menampilkan homepage [cite: 135, 136]
    public function index()
    {
        // return view untuk mengembalikan tampilan homepage [cite: 136]
        return view('Homepage'); 
    }
}