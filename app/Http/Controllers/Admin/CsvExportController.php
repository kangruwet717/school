<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlumniSubmission;
use App\Models\ContactMessage;
use App\Models\PpdbInterestSubmission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExportController extends Controller
{
    public function __invoke(Request $request, string $type): StreamedResponse
    {
        abort_unless($request->user()?->hasAnyRole(['Super Admin', 'Admin Konten', 'Admin PPDB']), 403);

        [$filename, $headers, $query] = match ($type) {
            'contact-messages' => [
                'contact-messages.csv',
                ['Nama', 'Email', 'HP', 'Subjek', 'Pesan', 'Status', 'Tanggal'],
                ContactMessage::query()->latest(),
            ],
            'alumni-submissions' => [
                'alumni-submissions.csv',
                ['Nama', 'Tahun Lulus', 'Kelas', 'Email', 'HP', 'Aktivitas', 'Pesan', 'Status', 'Tanggal'],
                AlumniSubmission::query()->latest(),
            ],
            'ppdb-interest-submissions' => [
                'ppdb-interest-submissions.csv',
                ['Nama Siswa', 'Orang Tua', 'Email', 'HP', 'Asal Sekolah', 'Peminatan', 'Pesan', 'Status', 'Tanggal'],
                PpdbInterestSubmission::query()->latest(),
            ],
            default => abort(404),
        };

        return response()->streamDownload(function () use ($headers, $query, $type): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);

            $query->chunk(200, function ($rows) use ($handle, $type): void {
                foreach ($rows as $row) {
                    fputcsv($handle, $this->row($type, $row));
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function row(string $type, mixed $row): array
    {
        return match ($type) {
            'contact-messages' => [$row->name, $row->email, $row->phone, $row->subject, $row->message, $row->status, $row->created_at],
            'alumni-submissions' => [$row->name, $row->graduation_year, $row->class_name, $row->email, $row->phone, $row->current_activity, $row->message, $row->status, $row->created_at],
            'ppdb-interest-submissions' => [$row->student_name, $row->parent_name, $row->email, $row->phone, $row->origin_school, $row->intended_major, $row->message, $row->status, $row->created_at],
        };
    }
}
