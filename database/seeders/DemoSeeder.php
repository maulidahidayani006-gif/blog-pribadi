<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $categories = [
            'Teknologi' => 'Seputar perkembangan gadget, AI, dan dunia digital.',
            'Politik Global' => 'Ringkasan isu politik dan hubungan internasional.',
            'Lingkungan' => 'Isu perubahan iklim dan lingkungan hidup.',
            'Ekonomi' => 'Perkembangan ekonomi dan pasar global.',
            'Random/Acak' => 'Tulisan santai dan random.',
        ];

        $categoryModels = [];
        foreach ($categories as $name => $desc) {
            $categoryModels[$name] = Category::create([
                'user_id' => $user->id,
                'name' => $name,
                'slug' => Str::slug($name) . '-' . uniqid(),
                'description' => $desc,
            ]);
        }

        $articles = [
            ['Teknologi', 'AI Generatif Makin Pintar, Tapi Masih Suka Salah Hitung', 'Model kecerdasan buatan generatif berkembang pesat dalam beberapa tahun terakhir, mampu menulis esai, membuat gambar, bahkan menulis kode program. Meski begitu, ironisnya banyak model canggih ini masih sering keliru soal perhitungan matematika sederhana. Para peneliti menjelaskan ini terjadi karena AI dilatih untuk mengenali pola bahasa, bukan benar-benar "memahami" angka seperti kalkulator. Ke depan, banyak perusahaan mulai menggabungkan AI dengan alat bantu eksternal seperti kalkulator atau juru kode untuk menutupi kelemahan ini.'],
            ['Politik Global', 'Ketegangan Dagang Antarnegara Kembali Memanas', 'Beberapa negara besar kembali memperketat kebijakan tarif impor dalam beberapa bulan terakhir, memicu kekhawatiran akan perlambatan perdagangan global. Analis menyebut situasi ini berpotensi mendorong negara-negara kecil untuk mencari mitra dagang alternatif. Di sisi lain, sejumlah blok ekonomi regional mulai mempercepat negosiasi perjanjian dagang baru sebagai bentuk antisipasi.'],
            ['Lingkungan', 'Gelombang Panas Ekstrem Jadi Rutinitas Tahunan', 'Sejumlah wilayah di berbagai belahan dunia mencatat suhu tertinggi dalam beberapa dekade terakhir. Ilmuwan iklim menyebut fenomena ini sebagai konsekuensi langsung dari pemanasan global yang terus berlangsung. Pemerintah di banyak negara mulai menyusun kebijakan adaptasi, mulai dari penambahan ruang terbuka hijau hingga sistem peringatan dini cuaca ekstrem.'],
            ['Ekonomi', 'Inflasi Melandai, Tapi Daya Beli Belum Sepenuhnya Pulih', 'Data terbaru menunjukkan angka inflasi di berbagai negara mulai menurun dibanding tahun-tahun sebelumnya. Namun para ekonom mengingatkan bahwa penurunan inflasi tidak serta-merta memulihkan daya beli masyarakat yang sempat tertekan. Sektor UMKM disebut sebagai salah satu yang paling terdampak dan butuh waktu lebih lama untuk pulih sepenuhnya.'],
            ['Random/Acak', 'Kenapa Kita Selalu Nemu Kaos Kaki yang Ilang Sebelah', 'Ini adalah misteri rumah tangga yang belum terpecahkan sejak awal peradaban manusia mencuci baju. Kaos kaki masuk mesin cuci sepasang, keluar cuma satu. Ke mana perginya pasangannya? Teori konspirasi bilang ada dimensi lain khusus kaos kaki hilang. Teori yang lebih masuk akal bilang dia nyangkut di lipatan baju lain atau jatuh di balik mesin cuci. Tapi entah kenapa, teori pertama terasa lebih memuaskan.'],
        ];

        foreach ($articles as [$catName, $title, $content]) {
            Article::create([
                'user_id' => $user->id,
                'category_id' => $categoryModels[$catName]->id,
                'title' => $title,
                'slug' => Str::slug($title) . '-' . uniqid(),
                'content' => $content,
                'thumbnail' => null,
                'status' => 'published',
            ]);
        }
    }
}