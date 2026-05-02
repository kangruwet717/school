<?php

namespace App\Providers;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Download;
use App\Models\Event;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use App\Models\Page;
use App\Models\Post;
use App\Models\Teacher;
use App\Support\ImageOptimizer;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        foreach ([Category::class, Post::class, Announcement::class, Event::class, Achievement::class, Extracurricular::class, Facility::class, GalleryAlbum::class, GalleryVideo::class, Download::class, Page::class] as $model) {
            $model::saving(function ($record): void {
                if (filled($record->slug)) {
                    return;
                }

                $source = $record->title ?? $record->name ?? null;

                if (filled($source)) {
                    $record->slug = Str::slug($source);
                }
            });
        }

        foreach ([
            Post::class => ['featured_image'],
            Achievement::class => ['photo'],
            Extracurricular::class => ['photo'],
            Facility::class => ['photo'],
            GalleryAlbum::class => ['cover_image'],
            GalleryVideo::class => ['thumbnail'],
            Page::class => ['featured_image'],
            Teacher::class => ['photo'],
            \App\Models\GalleryPhoto::class => ['image'],
        ] as $model => $fields) {
            $model::saved(function ($record) use ($fields): void {
                foreach ($fields as $field) {
                    if ($record->wasRecentlyCreated || $record->wasChanged($field)) {
                        ImageOptimizer::optimizePublic($record->{$field});
                    }
                }
            });
        }
    }
}
