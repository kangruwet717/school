<?php

namespace App\Filament\Widgets;

use App\Models\AlumniSubmission;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\Event;
use App\Models\PpdbInterestSubmission;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolStatsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Ringkasan Website';

    protected function getStats(): array
    {
        return [
            Stat::make('Berita Published', Post::published()->count())->description('Konten tampil publik'),
            Stat::make('Pengumuman Published', Announcement::published()->count())->description('Informasi resmi aktif'),
            Stat::make('Agenda Mendatang', Event::published()->where('start_date', '>=', now()->toDateString())->count())->description('Kegiatan terdekat'),
            Stat::make('Pesan Baru', ContactMessage::where('status', 'new')->count())->description('Perlu ditindaklanjuti')->color('warning'),
            Stat::make('Minat PPDB Baru', PpdbInterestSubmission::where('status', 'new')->count())->description('Calon siswa masuk')->color('success'),
            Stat::make('Alumni Baru', AlumniSubmission::where('status', 'new')->count())->description('Pendataan alumni'),
            Stat::make('File Download', Download::published()->count())->description('Dokumen publik'),
        ];
    }
}
