<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\DataGejala;
use App\Models\DataPenyakit;
use App\Models\Rule;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::insert([
            [
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'password' => Hash::make('password'), 
                'role' => 'admin',
            ],
            [
                'name' => 'aldi',
                'email' => 'aldi@aldi.com',
                'password' => Hash::make('password'), 
                'role' => 'user',
            ]
        ]);

        DataGejala::insert([
            ["kode" => "G1",  "name" => "Banyaknya kupu-kupu kecil berwarna putih pada sore dan malam hari", "jenis_gejala" => "Serangga"],
            ["kode" => "G2",  "name" => "Banyak daun padi muda menguning dan mati", "jenis_gejala" => "Daun"],
            ["kode" => "G3",  "name" => "Padi yang sedang bunting buliran padinya keluar dan berguguran", "jenis_gejala" => "Malai"],
            ["kode" => "G4",  "name" => "Gabah-gabah kosong", "jenis_gejala" => "Gabah"],
            ["kode" => "G5",  "name" => "Gabah-gabah berwarna keabu-abuan", "jenis_gejala" => "Gabah"],
            ["kode" => "G6",  "name" => "Daun menjadi pendek", "jenis_gejala" => "Daun"],
            ["kode" => "G7",  "name" => "Batang menjadi sempit", "jenis_gejala" => "Batang"],
            ["kode" => "G8",  "name" => "Tanaman berwarna hijau kekuningan", "jenis_gejala" => "Tanaman"],
            ["kode" => "G9",  "name" => "Batang menjadi pendek", "jenis_gejala" => "Batang"],
            ["kode" => "G10", "name" => "Buku-buku menjadi pendek", "jenis_gejala" => "Batang"],
            ["kode" => "G11", "name" => "Anakan banyak tapi kecil", "jenis_gejala" => "Tanaman"],
            ["kode" => "G12", "name" => "Pertumbuhan tanaman kurang sempurna", "jenis_gejala" => "Tanaman"],
            ["kode" => "G13", "name" => "Batang melepuh", "jenis_gejala" => "Batang"],
            ["kode" => "G14", "name" => "Batang berisi cairan kehitaman", "jenis_gejala" => "Batang"],
            ["kode" => "G15", "name" => "Akar membusuk", "jenis_gejala" => "Akar"],
            ["kode" => "G16", "name" => "Malai menjadi kecil", "jenis_gejala" => "Malai"],
            ["kode" => "G17", "name" => "Bercak daun membesar", "jenis_gejala" => "Daun"],
            ["kode" => "G18", "name" => "Bercak kehitaman pada pelepah", "jenis_gejala" => "Pelepah"],
            ["kode" => "G19", "name" => "Tanaman padi terserang pada fase masak susu", "jenis_gejala" => "Tanaman"],
            ["kode" => "G20", "name" => "Banyak malai dan bulir padi yang hampa", "jenis_gejala" => "Malai"],
            ["kode" => "G21", "name" => "Terdapat bekas tusukan dan pecah", "jenis_gejala" => "Gabah"],
            ["kode" => "G22", "name" => "Menyerang pelepah", "jenis_gejala" => "Pelepah"],
            ["kode" => "G23", "name" => "Menyerang buah yang baru tumbuh", "jenis_gejala" => "Gabah"],
            ["kode" => "G24", "name" => "Menyerang pada kecambah", "jenis_gejala" => "Kecambah"],
            ["kode" => "G25", "name" => "Biji bercak coklat tetapi tetap berisi", "jenis_gejala" => "Gabah"],
            ["kode" => "G26", "name" => "Biji kecambah busuk", "jenis_gejala" => "Kecambah"],
            ["kode" => "G27", "name" => "Kecambah mati", "jenis_gejala" => "Kecambah"],
            ["kode" => "G28", "name" => "Padi dewasa busuk dan kering", "jenis_gejala" => "Tanaman"],
            ["kode" => "G29", "name" => "Menyerang bagian daun", "jenis_gejala" => "Daun"],
            ["kode" => "G30", "name" => "Menyerang buku pada malai", "jenis_gejala" => "Malai"],
            ["kode" => "G31", "name" => "Pemasakan makanan terhambat", "jenis_gejala" => "Tanaman"],
            ["kode" => "G32", "name" => "Jumlah gabah menurun", "jenis_gejala" => "Gabah"],
        ]);


        DataPenyakit::insert([
            [
                "KdPenyakit" => "P1",
                "NamaPenyakit" => "Sundep (Scirpophaga innotata)",
                "reason" => "Hama penggerek batang padi yang menyerang tanaman pada fase vegetatif. Larva masuk ke batang dan merusak titik tumbuh sehingga menyebabkan tanaman mati pucuk (sundep)."
            ],
            [
                "KdPenyakit" => "P2",
                "NamaPenyakit" => "Kerdil",
                "reason" => "Penyakit yang disebabkan oleh virus yang ditularkan oleh serangga vektor seperti wereng. Menyebabkan tanaman tumbuh kerdil, daun sempit, dan produksi menurun."
            ],
            [
                "KdPenyakit" => "P3",
                "NamaPenyakit" => "Batang Busuk",
                "reason" => "Disebabkan oleh jamur patogen seperti Rhizoctonia atau bakteri tertentu yang menyerang bagian batang, menyebabkan pembusukan dan tanaman mudah roboh."
            ],
            [
                "KdPenyakit" => "P4",
                "NamaPenyakit" => "Walang Sangit (Leptocorixa acuta)",
                "reason" => "Hama penghisap bulir padi yang menyerang pada fase pengisian bulir. Menyebabkan gabah hampa dan menurunkan kualitas beras."
            ],
            [
                "KdPenyakit" => "P5",
                "NamaPenyakit" => "Bercak dan Daun Coklat (Brown Spot)",
                "reason" => "Disebabkan oleh jamur Bipolaris oryzae yang menimbulkan bercak coklat pada daun, menghambat fotosintesis dan menurunkan hasil panen."
            ],
            [
                "KdPenyakit" => "P6",
                "NamaPenyakit" => "Blas",
                "reason" => "Penyakit akibat jamur Pyricularia oryzae yang menyerang daun, batang, dan malai padi, ditandai dengan bercak berbentuk belah ketupat."
            ],
        ]);

        Rule::insert([
            // P1 – Sundep
            ['KdPenyakit' => 1, 'KdGejala' => 1],
            ['KdPenyakit' => 1, 'KdGejala' => 2],
            ['KdPenyakit' => 1, 'KdGejala' => 3],
            ['KdPenyakit' => 1, 'KdGejala' => 4],
            ['KdPenyakit' => 1, 'KdGejala' => 5],

            // P2 – Kerdil
            ['KdPenyakit' => 2, 'KdGejala' => 6],
            ['KdPenyakit' => 2, 'KdGejala' => 7],
            ['KdPenyakit' => 2, 'KdGejala' => 8],
            ['KdPenyakit' => 2, 'KdGejala' => 9],
            ['KdPenyakit' => 2, 'KdGejala' => 10],
            ['KdPenyakit' => 2, 'KdGejala' => 11],
            ['KdPenyakit' => 2, 'KdGejala' => 12],

            // P3 – Batang Busuk
            ['KdPenyakit' => 3, 'KdGejala' => 13],
            ['KdPenyakit' => 3, 'KdGejala' => 14],
            ['KdPenyakit' => 3, 'KdGejala' => 15],
            ['KdPenyakit' => 3, 'KdGejala' => 16],
            ['KdPenyakit' => 3, 'KdGejala' => 17],
            ['KdPenyakit' => 3, 'KdGejala' => 18],

            // P4 – Walang Sangit
            ['KdPenyakit' => 4, 'KdGejala' => 19],
            ['KdPenyakit' => 4, 'KdGejala' => 20],
            ['KdPenyakit' => 4, 'KdGejala' => 21],

            // P5 – Brown Spot
            ['KdPenyakit' => 5, 'KdGejala' => 22],
            ['KdPenyakit' => 5, 'KdGejala' => 23],
            ['KdPenyakit' => 5, 'KdGejala' => 24],
            ['KdPenyakit' => 5, 'KdGejala' => 25],
            ['KdPenyakit' => 5, 'KdGejala' => 26],
            ['KdPenyakit' => 5, 'KdGejala' => 27],

            // P6 – Blas
            ['KdPenyakit' => 6, 'KdGejala' => 28],
            ['KdPenyakit' => 6, 'KdGejala' => 29],
            ['KdPenyakit' => 6, 'KdGejala' => 30],
            ['KdPenyakit' => 6, 'KdGejala' => 31],
            ['KdPenyakit' => 6, 'KdGejala' => 32],
        ]);
        
    }
}
