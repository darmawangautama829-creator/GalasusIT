<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //
    public function index()
    {
        $mahasiswa = [
            'nim' => '251011700280',
            'nama' => 'Darmawan Gautama',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email' => 'darmawangautama829@gmail.com',
            'status' => 'Aktif',
        ];
        
        return view('page.profile', compact('mahasiswa'));
    }
}
