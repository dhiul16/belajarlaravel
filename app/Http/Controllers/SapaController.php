<?php

namespace App\Http\Controllers;

class SapaController extends Controller
{
    public function index()
    {
        $nama = 'Dhiaa Ulhaq';

        return view('pages.sapa', [
            'nama' => $nama,
        ]);
    }
}
