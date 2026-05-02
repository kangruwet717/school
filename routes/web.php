<?php

use App\Http\Controllers\Admin\CsvExportController;
use App\Http\Controllers\Public\WebsiteController;
use App\Http\Controllers\Public\PlaceholderImageController;
use App\Http\Controllers\Public\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::middleware('auth')->get('/admin/exports/{type}.csv', CsvExportController::class)->name('admin.exports.csv');
Route::get('/placeholder/{type}.svg', PlaceholderImageController::class)->name('placeholder.image');
Route::get('/', [WebsiteController::class, 'home'])->name('home');
Route::get('/profil/{slug?}', [WebsiteController::class, 'profile'])->name('profile');
Route::get('/akademik/{slug?}', [WebsiteController::class, 'academic'])->name('academic');
Route::get('/kesiswaan/{slug?}', [WebsiteController::class, 'studentAffairs'])->name('student-affairs');
Route::get('/berita', [WebsiteController::class, 'posts'])->name('posts.index');
Route::get('/berita/{slug}', [WebsiteController::class, 'post'])->name('posts.show');
Route::get('/pengumuman', [WebsiteController::class, 'announcements'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [WebsiteController::class, 'announcement'])->name('announcements.show');
Route::get('/agenda', [WebsiteController::class, 'events'])->name('events.index');
Route::get('/guru-staf', [WebsiteController::class, 'teachers'])->name('teachers.index');
Route::get('/prestasi', [WebsiteController::class, 'achievements'])->name('achievements.index');
Route::get('/prestasi/{slug}', [WebsiteController::class, 'achievement'])->name('achievements.show');
Route::get('/ekstrakurikuler', [WebsiteController::class, 'extracurriculars'])->name('extracurriculars.index');
Route::get('/ekstrakurikuler/{slug}', [WebsiteController::class, 'extracurricular'])->name('extracurriculars.show');
Route::get('/fasilitas', [WebsiteController::class, 'facilities'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [WebsiteController::class, 'facility'])->name('facilities.show');
Route::get('/galeri', [WebsiteController::class, 'gallery'])->name('gallery.index');
Route::get('/download', [WebsiteController::class, 'downloads'])->name('downloads.index');
Route::get('/download/{download:slug}', [WebsiteController::class, 'download'])->name('downloads.show');
Route::get('/alumni', [WebsiteController::class, 'alumni'])->name('alumni');
Route::post('/alumni', [WebsiteController::class, 'submitAlumni'])->name('alumni.submit');
Route::get('/ppdb', [WebsiteController::class, 'ppdb'])->name('ppdb');
Route::post('/ppdb/minat', [WebsiteController::class, 'submitPpdbInterest'])->name('ppdb.interest.submit');
Route::get('/kontak', [WebsiteController::class, 'contact'])->name('contact');
Route::post('/kontak', [WebsiteController::class, 'submitContact'])->name('contact.submit');
