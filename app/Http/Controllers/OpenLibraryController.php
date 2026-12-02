<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OpenLibraryController extends Controller
{
    public function index()
    {
        return view('open-library');
    }
}
