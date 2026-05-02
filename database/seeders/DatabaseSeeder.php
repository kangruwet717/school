<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Page;
use App\Models\PpdbSetting;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $roles = ['Super Admin', 'Admin Konten', 'Admin PPDB'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@school.test')],
            [
                'name' => env('ADMIN_NAME', 'Super Admin'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
            ]
        );

        $admin->assignRole('Super Admin');

        foreach ([
            ['name' => 'Kegiatan Sekolah', 'slug' => 'kegiatan-sekolah', 'type' => 'post'],
            ['name' => 'Pengumuman Umum', 'slug' => 'pengumuman-umum', 'type' => 'announcement'],
            ['name' => 'Dokumen PPDB', 'slug' => 'dokumen-ppdb', 'type' => 'download'],
        ] as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }

        foreach ([
            'school_name' => 'SMA Negeri Contoh',
            'email' => 'info@school.test',
            'phone' => '0274-000000',
            'whatsapp' => '6281234567890',
            'address' => 'Alamat sekolah belum diatur',
            'maps_embed' => '',
            'primary_color' => '#0f766e',
            'default_meta_title' => 'Website Sekolah SMA',
            'default_meta_description' => 'Website resmi sekolah SMA.',
            'google_analytics_id' => '',
            'google_search_console_verification' => '',
            'meta_pixel_id' => '',
        ] as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach ([
            ['title' => 'Sambutan Kepala Sekolah', 'slug' => 'sambutan-kepala-sekolah'],
            ['title' => 'Sejarah Sekolah', 'slug' => 'sejarah'],
            ['title' => 'Visi dan Misi', 'slug' => 'visi-misi'],
            ['title' => 'Informasi Alumni', 'slug' => 'alumni'],
            ['title' => 'Kurikulum', 'slug' => 'kurikulum'],
            ['title' => 'Program Pembelajaran', 'slug' => 'program-pembelajaran'],
            ['title' => 'Kalender Akademik', 'slug' => 'kalender-akademik'],
            ['title' => 'Jadwal Pelajaran', 'slug' => 'jadwal-pelajaran'],
            ['title' => 'Tenaga Pendidik', 'slug' => 'tenaga-pendidik'],
            ['title' => 'Organisasi Siswa', 'slug' => 'organisasi-siswa'],
            ['title' => 'Tata Tertib', 'slug' => 'tata-tertib'],
            ['title' => 'Bimbingan Konseling', 'slug' => 'bimbingan-konseling'],
        ] as $page) {
            Page::firstOrCreate(['slug' => $page['slug']], $page + ['content' => 'Konten halaman dapat diubah melalui admin panel.', 'status' => 'published']);
        }

        PpdbSetting::firstOrCreate(
            ['year' => now()->year],
            ['headline' => 'Informasi PPDB ' . now()->year, 'description' => 'Informasi PPDB dapat diperbarui melalui admin panel.', 'is_active' => true]
        );
    }
}
