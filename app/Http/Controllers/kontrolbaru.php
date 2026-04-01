<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class kontrolbaru extends Controller
{
    public function index()
{
    return view('nama');
}

public function kirim(Request $request)
{
    $nama = $request->input('nama');

    return view('nama', compact('nama'));
}
}