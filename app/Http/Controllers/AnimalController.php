<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnimalController extends Controller
{
    /**
     * Halaman informasi kucing
     */
    public function cat()
    {
        return view('animals.cat');
    }

    /**
     * Halaman informasi anjing
     */
    public function dog()
    {
        return view('animals.dog');
    }

    /**
     * Halaman informasi burung
     */
    public function bird()
    {
        return view('animals.bird');
    }
}
