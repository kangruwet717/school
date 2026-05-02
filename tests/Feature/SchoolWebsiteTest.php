<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use App\Models\AlumniSubmission;
use App\Models\Achievement;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Post;
use App\Models\PpdbInterestSubmission;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SchoolWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads(): void
    {
        $this->get('/')->assertOk()->assertSee('Website Resmi Sekolah')->assertSee('Lewati ke konten utama');
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_uploaded_public_images_are_optimized(): void
    {
        Storage::fake('public');
        Storage::disk('public')->makeDirectory('posts');

        $image = imagecreatetruecolor(2000, 1000);
        $path = Storage::disk('public')->path('posts/large.jpg');
        imagejpeg($image, $path, 95);
        imagedestroy($image);

        Post::create([
            'title' => 'Berita Gambar',
            'slug' => 'berita-gambar',
            'featured_image' => 'posts/large.jpg',
            'status' => 'published',
            'published_at' => now(),
        ]);

        [$width] = getimagesize(Storage::disk('public')->path('posts/large.jpg'));

        $this->assertLessThanOrEqual(1600, $width);
    }

    public function test_published_post_detail_loads_by_slug(): void
    {
        Post::create([
            'title' => 'Berita Uji',
            'slug' => 'berita-uji',
            'content' => 'Isi berita uji',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/berita/berita-uji')->assertOk()->assertSee('Berita Uji');
    }

    public function test_post_detail_shows_share_and_related_posts(): void
    {
        $post = Post::create(['title' => 'Berita Utama', 'slug' => 'berita-utama', 'status' => 'published', 'published_at' => now()]);
        Post::create(['title' => 'Berita Terkait', 'slug' => 'berita-terkait', 'status' => 'published', 'published_at' => now()]);

        $this->get("/berita/{$post->slug}")
            ->assertOk()
            ->assertSee('Bagikan WhatsApp')
            ->assertSee('Berita Terkait');
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/kontak', [
            'name' => 'Orang Tua',
            'email' => 'ortu@example.com',
            'phone' => '08123456789',
            'subject' => 'Informasi PPDB',
            'message' => 'Mohon informasi PPDB.',
            'website' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas(ContactMessage::class, [
            'email' => 'ortu@example.com',
            'status' => 'new',
        ]);
    }

    public function test_admin_role_can_access_filament_dashboard(): void
    {
        Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $this->actingAs($user)->get('/admin')->assertOk();
    }

    public function test_admin_can_export_contact_messages_csv(): void
    {
        Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        ContactMessage::create([
            'name' => 'Wali Murid',
            'email' => 'wali@example.com',
            'subject' => 'Info',
            'message' => 'Pesan uji',
            'status' => 'new',
        ]);

        $response = $this->actingAs($user)
            ->get('/admin/exports/contact-messages.csv')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->assertStringContainsString('wali@example.com', $response->streamedContent());
    }

    public function test_backup_command_creates_zip_file(): void
    {
        File::delete(File::glob(storage_path('app/backups/school_backup_*.zip')) ?: []);

        $this->artisan('school:backup --only-db')->assertSuccessful();

        $this->assertNotEmpty(File::glob(storage_path('app/backups/school_backup_*.zip')) ?: []);
    }

    public function test_public_routes_load(): void
    {
        foreach (['/profil', '/akademik', '/kesiswaan', '/berita', '/pengumuman', '/agenda', '/guru-staf', '/prestasi', '/ekstrakurikuler', '/fasilitas', '/galeri', '/download', '/alumni', '/ppdb', '/kontak'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_public_record_detail_routes_load(): void
    {
        Achievement::create(['title' => 'Juara Sains', 'slug' => 'juara-sains', 'description' => 'Prestasi sains.']);
        Extracurricular::create(['name' => 'Paskibra', 'slug' => 'paskibra', 'description' => 'Kegiatan Paskibra.', 'status' => 'active']);
        Facility::create(['name' => 'Laboratorium Biologi', 'slug' => 'laboratorium-biologi', 'description' => 'Fasilitas lab.', 'status' => 'active']);

        $this->get('/prestasi/juara-sains')->assertOk()->assertSee('Juara Sains');
        $this->get('/ekstrakurikuler/paskibra')->assertOk()->assertSee('Paskibra');
        $this->get('/fasilitas/laboratorium-biologi')->assertOk()->assertSee('Laboratorium Biologi');
    }

    public function test_seo_routes_load(): void
    {
        Post::create(['title' => 'Berita SEO', 'slug' => 'berita-seo', 'status' => 'published', 'published_at' => now()]);
        Achievement::create(['title' => 'Prestasi SEO', 'slug' => 'prestasi-seo']);

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/berita/berita-seo')->assertSee('/prestasi/prestasi-seo');
    }

    public function test_alumni_form_stores_submission(): void
    {
        $this->post('/alumni', [
            'name' => 'Alumni Satu',
            'graduation_year' => 2020,
            'class_name' => 'XII IPA 1',
            'email' => 'alumni@example.com',
            'phone' => '081234567890',
            'current_activity' => 'Kuliah',
            'message' => 'Salam untuk sekolah.',
            'website' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas(AlumniSubmission::class, [
            'email' => 'alumni@example.com',
            'status' => 'new',
        ]);
    }

    public function test_ppdb_interest_form_stores_submission(): void
    {
        $this->post('/ppdb/minat', [
            'student_name' => 'Calon Siswa',
            'parent_name' => 'Orang Tua',
            'email' => 'calon@example.com',
            'phone' => '081234567890',
            'origin_school' => 'SMP Contoh',
            'intended_major' => 'IPA',
            'message' => 'Saya ingin info PPDB.',
            'website' => '',
        ])->assertRedirect();

        $this->assertDatabaseHas(PpdbInterestSubmission::class, [
            'email' => 'calon@example.com',
            'status' => 'new',
        ]);
    }

    public function test_livewire_post_search_filters_results(): void
    {
        Post::create(['title' => 'Olimpiade Biologi', 'slug' => 'olimpiade-biologi', 'status' => 'published', 'published_at' => now()]);
        Post::create(['title' => 'Rapat Komite', 'slug' => 'rapat-komite', 'status' => 'published', 'published_at' => now()]);

        Livewire::test(\App\Livewire\PostSearch::class)
            ->set('q', 'Biologi')
            ->assertSee('Olimpiade Biologi')
            ->assertDontSee('Rapat Komite');
    }

    public function test_livewire_teacher_gallery_and_download_filters_work(): void
    {
        Teacher::create(['name' => 'Budi Santoso', 'category' => 'guru', 'status' => 'active']);
        Teacher::create(['name' => 'Sari Admin', 'category' => 'staf', 'status' => 'active']);
        GalleryAlbum::create(['title' => 'Pentas Seni', 'slug' => 'pentas-seni', 'category' => 'Kegiatan', 'published_at' => now()]);
        GalleryVideo::create(['title' => 'Video Pentas Seni', 'slug' => 'video-pentas-seni', 'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ', 'published_at' => now()]);
        Download::create(['title' => 'Brosur PPDB', 'slug' => 'brosur-ppdb', 'file' => 'downloads/brosur.pdf', 'category' => 'PPDB', 'status' => 'published']);

        Livewire::test(\App\Livewire\TeacherDirectory::class)
            ->set('category', 'guru')
            ->assertSee('Budi Santoso')
            ->assertDontSee('Sari Admin');

        Livewire::test(\App\Livewire\GalleryBrowser::class)
            ->set('q', 'Pentas')
            ->assertSee('Pentas Seni')
            ->assertSee('Video Pentas Seni');

        Livewire::test(\App\Livewire\DownloadBrowser::class)
            ->set('q', 'Brosur')
            ->assertSee('Brosur PPDB');
    }
}
