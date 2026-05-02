<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\AlumniSubmission;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Models\Post;
use App\Models\PpdbSetting;
use App\Models\PpdbInterestSubmission;
use App\Models\Faq;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'welcomePage' => Page::published()
                ->whereIn('slug', ['sambutan-kepala-sekolah', 'sejarah'])
                ->orderByRaw("case when slug = 'sambutan-kepala-sekolah' then 0 else 1 end")
                ->first(),
            'posts' => Post::published()->with('category')->latest('published_at')->take(6)->get(),
            'announcements' => Announcement::published()->orderByDesc('is_important')->latest('published_at')->take(5)->get(),
            'events' => Event::published()->where('start_date', '>=', now()->toDateString())->orderBy('start_date')->take(5)->get(),
            'achievements' => Achievement::latest('achievement_date')->take(4)->get(),
            'extracurriculars' => Extracurricular::active()->where('is_featured', true)->take(4)->get(),
            'facilities' => Facility::active()->orderBy('sort_order')->take(3)->get(),
            'teachers' => Teacher::active()->orderBy('sort_order')->take(4)->get(),
            'albums' => GalleryAlbum::published()->with('photos')->latest('published_at')->take(4)->get(),
            'downloads' => Download::published()->latest()->take(3)->get(),
        ]);
    }

    public function profile(?string $slug = null): View
    {
        $page = $slug ? Page::published()->where('slug', $slug)->firstOrFail() : Page::published()->where('slug', 'sejarah')->first();

        return view('public.page', ['title' => 'Profil Sekolah', 'page' => $page, 'items' => Page::published()->latest()->get()]);
    }

    public function academic(?string $slug = null): View
    {
        $slugs = ['kurikulum', 'program-pembelajaran', 'kalender-akademik', 'jadwal-pelajaran', 'tenaga-pendidik'];
        $page = Page::published()->where('slug', $slug ?: 'kurikulum')->first();
        $items = Page::published()
            ->whereIn('slug', $slugs)
            ->get()
            ->sortBy(fn (Page $page) => array_search($page->slug, $slugs, true))
            ->values();

        return view('public.section-page', [
            'title' => 'Akademik',
            'eyebrow' => 'Akademik',
            'description' => 'Informasi kurikulum, program pembelajaran, kalender akademik, jadwal, dan tenaga pendidik.',
            'routeName' => 'academic',
            'page' => $page,
            'items' => $items,
        ]);
    }

    public function studentAffairs(?string $slug = null): View
    {
        $slugs = ['organisasi-siswa', 'tata-tertib', 'bimbingan-konseling'];
        $page = Page::published()->where('slug', $slug ?: 'organisasi-siswa')->first();
        $items = Page::published()
            ->whereIn('slug', $slugs)
            ->get()
            ->sortBy(fn (Page $page) => array_search($page->slug, $slugs, true))
            ->values();

        return view('public.section-page', [
            'title' => 'Kesiswaan',
            'eyebrow' => 'Kesiswaan',
            'description' => 'Informasi organisasi siswa, tata tertib, bimbingan konseling, prestasi, dan kegiatan kesiswaan.',
            'routeName' => 'student-affairs',
            'page' => $page,
            'items' => $items,
        ]);
    }

    public function posts(): View
    {
        return view('public.posts');
    }

    public function post(string $slug): View
    {
        $post = Post::published()->with('category')->where('slug', $slug)->firstOrFail();

        return view('public.detail', [
            'item' => $post,
            'relatedPosts' => Post::published()
                ->whereKeyNot($post->id)
                ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }

    public function announcements(): View
    {
        return view('public.index', ['title' => 'Pengumuman', 'items' => Announcement::published()->orderByDesc('is_important')->latest('published_at')->paginate(10), 'detailRoute' => 'announcements.show']);
    }

    public function announcement(string $slug): View
    {
        return view('public.detail', ['item' => Announcement::published()->where('slug', $slug)->firstOrFail()]);
    }

    public function events(): View
    {
        return view('public.index', ['title' => 'Agenda', 'items' => Event::published()->orderBy('start_date')->paginate(10)]);
    }

    public function teachers(Request $request): View
    {
        return view('public.teachers');
    }

    public function achievements(): View
    {
        return view('public.achievements');
    }

    public function achievement(string $slug): View
    {
        return view('public.record-detail', [
            'title' => 'Prestasi',
            'indexRoute' => route('achievements.index'),
            'item' => Achievement::where('slug', $slug)->firstOrFail(),
            'imageField' => 'photo',
            'imageType' => 'achievement',
        ]);
    }

    public function extracurriculars(): View
    {
        return view('public.index', ['title' => 'Ekstrakurikuler', 'items' => Extracurricular::active()->latest()->paginate(12)]);
    }

    public function extracurricular(string $slug): View
    {
        return view('public.record-detail', [
            'title' => 'Ekstrakurikuler',
            'indexRoute' => route('extracurriculars.index'),
            'item' => Extracurricular::active()->where('slug', $slug)->firstOrFail(),
            'imageField' => 'photo',
            'imageType' => 'activity',
        ]);
    }

    public function facilities(): View
    {
        return view('public.index', ['title' => 'Fasilitas', 'items' => Facility::active()->orderBy('sort_order')->paginate(12)]);
    }

    public function facility(string $slug): View
    {
        return view('public.record-detail', [
            'title' => 'Fasilitas',
            'indexRoute' => route('facilities.index'),
            'item' => Facility::active()->where('slug', $slug)->firstOrFail(),
            'imageField' => 'photo',
            'imageType' => 'facility',
        ]);
    }

    public function gallery(): View
    {
        return view('public.gallery');
    }

    public function downloads(): View
    {
        return view('public.downloads');
    }

    public function download(Download $download): RedirectResponse
    {
        abort_unless($download->status === 'published' && Storage::disk('public')->exists($download->file), 404);

        $download->increment('download_count');

        return redirect(Storage::disk('public')->url($download->file));
    }

    public function ppdb(): View
    {
        return view('public.ppdb', [
            'ppdb' => PpdbSetting::where('is_active', true)->latest()->first(),
            'faqs' => Faq::where('is_active', true)->where('category', 'ppdb')->orderBy('sort_order')->get(),
        ]);
    }

    public function submitPpdbInterest(Request $request): RedirectResponse
    {
        $key = 'ppdb-interest-form:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['phone' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.'])->withInput();
        }

        RateLimiter::hit($key, 60);

        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'origin_school' => ['nullable', 'string', 'max:255'],
            'intended_major' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'max:0'],
        ]);

        unset($validated['website']);
        PpdbInterestSubmission::create($validated + ['status' => 'new']);

        return back()->with('ppdb_status', 'Data minat PPDB berhasil dikirim.');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function alumni(): View
    {
        return view('public.alumni', [
            'alumniPage' => Page::published()->where('slug', 'alumni')->first(),
        ]);
    }

    public function submitAlumni(Request $request): RedirectResponse
    {
        $key = 'alumni-form:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.'])->withInput();
        }

        RateLimiter::hit($key, 60);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'graduation_year' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'class_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'current_activity' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
            'website' => ['nullable', 'max:0'],
        ]);

        unset($validated['website']);
        AlumniSubmission::create($validated + ['status' => 'new']);

        return back()->with('status', 'Data alumni berhasil dikirim.');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $key = 'contact-form:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.'])->withInput();
        }

        RateLimiter::hit($key, 60);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'website' => ['nullable', 'max:0'],
        ]);

        unset($validated['website']);
        ContactMessage::create($validated + ['status' => 'new']);

        return back()->with('status', 'Pesan berhasil dikirim.');
    }
}
