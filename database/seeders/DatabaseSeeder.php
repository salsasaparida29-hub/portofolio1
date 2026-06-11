<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profil;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Profil::updateOrCreate(['id' => 1], [
            'name'        => 'Salsa Saparida',
            'role'        => 'Web Developer',
            'description' => 'Halo, saya Salsa Saparida. Saya adalah seorang pelajar yang senang belajar hal-hal baru dan terus mengembangkan kemampuan diri. Saya memiliki hobi memasak dan bernyanyi.',
            'vision'      => 'Menjadi pribadi yang kreatif, percaya diri, dan terus belajar, serta memberikan manfaat bagi lingkungan sekitar.',
            'mission'     => "Belajar dengan sungguh-sungguh\nMengembangkan kemampuan di bidang teknologi dan program\nMenjadi pribadi yang lebih baik, disiplin, jujur, dan bertanggung jawab\nMeningkatkan kreativitas melalui hobi memasak dan bernyanyi\nManfaatkan ilmu yang dimiliki untuk membantu orang lain",
            'location'    => 'Tasikmalaya',
            'birthdate'   => '03-02-2009',
        ]);

        $skills = [
            ['name' => 'Memasak',       'level' => 'Intermediate'],
            ['name' => 'Bernyanyi',      'level' => 'Advanced'],
            ['name' => 'Teliti',         'level' => 'Advanced'],
            ['name' => 'Disiplin waktu', 'level' => 'Intermediate'],
        ];
        foreach ($skills as $s) {
            Skill::updateOrCreate(['name' => $s['name']], $s);
        }

        $experiences = [
            ['year' => '2024-2026', 'title' => 'Pekerja Pengemasan Coklat',
            'description' => 'Membantu proses pengemasan produk coklat. Menjaga kerapihan dan kualitas kemasan.'],
            ['year' => '2025', 'title' => 'Pokalis Lagu Sunda',
            'description' => 'Pernah mengikuti sunda bernyanyi bersama teman satu kelas.'],
        ];
        foreach ($experiences as $e) {
            Experience::updateOrCreate(['title' => $e['title']], $e);
        }

        $projects = [
            ['title' => 'Website Pos',         'description' => 'Aplikasi web untuk mengelola penjualan, stok barang, dan laporan transaksi secara otomatis.', 'icon' => 'pos'],
            ['title' => 'Javascript Kalkulator','description' => 'Aplikasi untuk menghitung operasi matematika sederhana.', 'icon' => 'calculator'],
            ['title' => 'Website Sekolah',      'description' => 'Website untuk menampilkan informasi kegiatan sekolah.', 'icon' => 'school'],
        ];
        foreach ($projects as $p) {
            Project::updateOrCreate(['title' => $p['title']], $p);
        }

        $contacts = [
            ['type' => 'Email',     'label' => 'salsasaparida29@gmail.com', 'url' => 'mailto:salsasaparida29@gmail.com'],
            ['type' => 'WhatsApp',  'label' => '085723777256',              'url' => 'https://wa.me/6285723777256'],
            ['type' => 'Instagram', 'label' => 'wityouuuuuu',               'url' => 'https://instagram.com/wityouuuuuu'],
        ];
        foreach ($contacts as $c) {
            Contact::updateOrCreate(['type' => $c['type']], $c);
        }
    }
}
