<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            [
                'nim' => '202101001',
                'nama' => 'Andi Wijaya',
                'prodi' => 'Informatika',
                'sks' => 150,
                'ipk' => 3.80
            ],
            [
                'nim' => '202101002',
                'nama' => 'Budi Santoso',
                'prodi' => 'Sistem Informasi',
                'sks' => 120,
                'ipk' => 3.20
            ],
            [
                'nim' => '202101003',
                'nama' => 'Chika Amelia',
                'prodi' => 'Informatika',
                'sks' => 70,
                'ipk' => 3.55
            ]
        ];

        return view('index', compact('mahasiswa'));
    }
}
