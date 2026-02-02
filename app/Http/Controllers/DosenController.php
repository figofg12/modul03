<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        return "
        <h1>Data Dosen</h1>
        <p>Nama: Dr. Luis Figo</p>
        <p>NIP: 1987654321</p>
        <p>Mata Kuliah: Pemrograman Web 2</p>
        ";
    }
}
