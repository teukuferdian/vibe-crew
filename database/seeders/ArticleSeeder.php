<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::truncate();

        Article::create([
            'title' => 'Tips Memilih Usher VVIP untuk Pameran Otomotif & Korporat Berskala Internasional',
            'slug' => 'tips-memilih-usher-vvip-pameran-internasional',
            'category' => 'Tips & Panduan',
            'image' => 'images/portofolio/iims.jpg',
            'excerpt' => 'Panduan lengkap bagi Event Director dalam menyeleksi usher profesional yang tidak hanya berpenampilan menarik, tetapi juga menguasai etiket korporat.',
            'content' => 'Dalam sebuah pameran skala nasional maupun internasional seperti IIMS atau pameran teknologi besar, gerbang pertama yang menyambut tamu VVIP dan calon klien adalah para usher. Oleh karena itu, pemilihan usher tidak boleh hanya didasarkan pada estetika semata, melainkan kemampuan komunikasi yang fasih, product knowledge yang mendalam, serta ketahanan fisik dalam berdiri selama jam operasional pameran yang panjang.',
            'author' => 'Tim Vibe Crew',
            'read_time' => '4 Menit Baca'
        ]);

        Article::create([
            'title' => 'Mengapa Kehadiran MC Bilingual Menjadi Kunci Sukses Corporate Gala Dinner',
            'slug' => 'mengapa-mc-bilingual-kunci-sukses-gala-dinner',
            'category' => 'Dunia Talenta',
            'image' => 'images/portofolio/gala-dinner.jpg',
            'excerpt' => 'Ketahui bagaimana penguasaan panggung dan keluwesan bahasa seorang Master of Ceremony dapat menjaga alur acara formal tetap hidup dan interaktif.',
            'content' => 'Acara Gala Dinner perusahaan seringkali dihadiri oleh tamu undangan lintas negara, mitra strategis global, hingga jajaran dewan direksi. Keberadaan seorang MC bilingual yang handal bukan sekadar membaca susunan acara, melainkan menjadi nahkoda yang mampu mencairkan suasana kaku menjadi hangat namun tetap menjaga marwah formal korporasi.',
            'author' => 'Editorial Vibe Crew',
            'read_time' => '5 Menit Baca'
        ]);

        Article::create([
            'title' => 'Strategi Koordinasi Kru Lapangan untuk Mengawal Event Multi-Kota Tanpa Kendala',
            'slug' => 'strategi-koordinasi-kru-lapangan-event-nasional',
            'category' => 'Studi Kasus',
            'image' => 'images/portofolio/summit.jpg',
            'excerpt' => 'Pengalaman lapangan dan manajemen operasional Vibe Crew dalam mengawal booth dan event serentak di berbagai kota besar di Indonesia.',
            'content' => 'Menangani event yang diselenggarakan secara serentak di beberapa kota besar seperti Jakarta, Surabaya, dan Bali memerlukan rantai komando yang terstruktur. Pengawasan logistik, kesiapan manpower di lokasi, serta pelaporan harian real-time menjadi pilar utama agar tidak terjadi miskomunikasi antara pihak Event Organizer dan manajemen pusat.',
            'author' => 'Operational Director',
            'read_time' => '6 Menit Baca'
        ]);
    }
}