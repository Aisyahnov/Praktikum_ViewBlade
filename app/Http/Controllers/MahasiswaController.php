<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = [
            [
                "nim" => "220101001",
                "nama" => "Riska Dea Bakri",
                "prodi" => "Sistem Informasi",
                "sks" => 150,
                "ipk" => 3.8,
                "status" => "Lulus",
            ],
            [
                "nim" => "220101002",
                "nama" => "Aisyah Noviani",
                "prodi" => "Informatika",
                "sks" => 100,
                "ipk" => 3.1,
                "status" => "Belum Lulus",
            ],
            [
                "nim" => "220101003",
                "nama" => "Siti Amany Fakhirah Riby",
                "prodi" => "Sistem Informasi",
                "sks" => 60,
                "ipk" => 3.7,
                "status" => "Belum Lulus",
            ]
        ];

        return view('flux.partials.index', [
            'mahasiswa' => $data
        ]);
    }
}
