<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Sitemap: ' . url('/sitemap.xml'),
            '',
        ]);

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }

    public function sitemap(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'lastmod' => now()],
            ['loc' => route('profile'), 'lastmod' => now()],
            ['loc' => route('academic'), 'lastmod' => now()],
            ['loc' => route('student-affairs'), 'lastmod' => now()],
            ['loc' => route('posts.index'), 'lastmod' => now()],
            ['loc' => route('announcements.index'), 'lastmod' => now()],
            ['loc' => route('events.index'), 'lastmod' => now()],
            ['loc' => route('teachers.index'), 'lastmod' => now()],
            ['loc' => route('achievements.index'), 'lastmod' => now()],
            ['loc' => route('extracurriculars.index'), 'lastmod' => now()],
            ['loc' => route('facilities.index'), 'lastmod' => now()],
            ['loc' => route('gallery.index'), 'lastmod' => now()],
            ['loc' => route('downloads.index'), 'lastmod' => now()],
            ['loc' => route('alumni'), 'lastmod' => now()],
            ['loc' => route('ppdb'), 'lastmod' => now()],
            ['loc' => route('contact'), 'lastmod' => now()],
        ]);

        Page::published()->get(['slug', 'updated_at'])->each(
            fn (Page $page) => $urls->push(['loc' => route('profile', $page->slug), 'lastmod' => $page->updated_at])
        );

        Post::published()->get(['slug', 'updated_at'])->each(
            fn (Post $post) => $urls->push(['loc' => route('posts.show', $post->slug), 'lastmod' => $post->updated_at])
        );

        Announcement::published()->get(['slug', 'updated_at'])->each(
            fn (Announcement $announcement) => $urls->push(['loc' => route('announcements.show', $announcement->slug), 'lastmod' => $announcement->updated_at])
        );

        Achievement::get(['slug', 'updated_at'])->each(
            fn (Achievement $achievement) => $urls->push(['loc' => route('achievements.show', $achievement->slug), 'lastmod' => $achievement->updated_at])
        );

        Extracurricular::active()->get(['slug', 'updated_at'])->each(
            fn (Extracurricular $extracurricular) => $urls->push(['loc' => route('extracurriculars.show', $extracurricular->slug), 'lastmod' => $extracurricular->updated_at])
        );

        Facility::active()->get(['slug', 'updated_at'])->each(
            fn (Facility $facility) => $urls->push(['loc' => route('facilities.show', $facility->slug), 'lastmod' => $facility->updated_at])
        );

        return response()
            ->view('public.seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
