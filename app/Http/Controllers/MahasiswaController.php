<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
{
    $data = [
        'nama' => 'Figo',
        'nim'  => '09020282428035'
    ];
    return view('mahasiswa.index', $data);
}
}
