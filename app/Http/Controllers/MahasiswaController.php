<?php

namespace App\Http\Controllers;
// use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            [
                "nim" => "G.111.24.0028",
                "nama" => "Muhammad Zumar Ramadhan",
                "tempat_lahir" => "Kudus",
                "tgl_lahir" => "2006-01-01",
                "jenis_kelamin" => "Laki-laki",
                "prodi" => "Informatika",
                "fakultas" => "FTIK"
            ],
            [
                "nim" => "G.131.24.0020",
                "nama" => "Dontol Setyawan",
                "tempat_lahir" => "Semarang",
                "tgl_lahir" => "2006-02-02",
                "jenis_kelamin" => "Laki-laki",
                "prodi" => "Sistem Informasi",
                "fakultas" => "FTIK"
            ],
            [
                "nim" => "G.111.24.0050",
                "nama" => "Gus Asep",
                "tempat_lahir" => "Pati",
                "tgl_lahir" => "2006-08-10",
                "jenis_kelamin" => "Laki-laki",
                "prodi" => "Sistem Informasi",
                "fakultas" => "FTIK"
            ]
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}