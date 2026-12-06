<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'On-Demand Technical Support',
                'description' => 'Dukungan teknis responsif untuk memastikan perangkat kerja baik inventaris kantor maupun perangkat profesional pribadi tetap berjalan tanpa gangguan.',
                'teknologi' => 'Galasus IT Support',
                'image' => 'solusi cepat.jpg',
                'status' => 'READY',
            ],
            [
                'title' => 'Network Infrastructure & Connectivity',
                'description' => 'Perancangan dan implementasi jaringan LAN dan WiFi yang stabil, aman, dan siap digunakan untuk pertumbuhan tim dan kebutuhan jangka panjang.',
                'teknologi' => 'Galasus IT Support',
                'image' => 'skalabilitas.jpg',
                'status' => 'READY',
            ],
            [
                'title' => 'Data Storage & Business Continuity',
                'description' => 'Implementasi server dan file server terpusat untuk penyimpanan data yang aman, kolaborasi tim yang efisien, dan kontrol akses yang jelas.',
                'teknologi' => 'Galasus IT Support',
                'image' => 'beranda2.jpg',
                'status' => 'READY',
            ],
            [
                'title' => 'Managed IT Service',
                'description' => 'Pendampingan IT berkelanjutan dengan standar korporat untuk meminimalkan risiko gangguan sistem dan efisiensi biaya operasional bagi bisnis maupun UMKM.',
                'teknologi' => 'Galasus IT Support',
                'image' => 'respon cepat.jpg',
                'status' => 'READY',
            ],
            [
                'title' => 'Smart Security Surveillance',
                'description' => 'Pemasangan dan konfigurasi sistem CCTV untuk mendukung keamanan lingkungan kerja, dengan akses yang mudah dan pengelolaan yang tertata.',
                'teknologi' => 'Galasus IT Support',
                'image' => 'GALASUS.jpg',
                'status' => 'READY',
            ],
            [
                'title' => 'IT Strategic Advisory',
                'description' => 'Analisis dan rekomendasi sistem IT berdasarkan kebutuhan nyata, agar investasi teknologi tepat guna dan tidak berlebihan.',
                'teknologi' => 'Galasus IT Support',
                'image' => 'penjelasan mudah.jpg',
                'status' => 'READY',
            ],
        ];

        DB::table('projects')->insert($projects);
    }
}
