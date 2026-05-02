<?php

namespace App\Filament\Support;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class ResourceFields
{
    public static function form(string $resource): array
    {
        return match ($resource) {
            'Category' => [self::title('name'), self::slug(), self::categoryType()],
            'Post' => [self::title(), self::slug(), self::image('featured_image', 'posts'), self::categorySelect(), self::status(), DateTimePicker::make('published_at'), Textarea::make('excerpt')->columnSpanFull(), RichEditor::make('content')->columnSpanFull(), TextInput::make('meta_title')->maxLength(255), Textarea::make('meta_description')->columnSpanFull()],
            'Announcement' => [self::title(), self::slug(), Toggle::make('is_important')->label('Penting'), self::status(), DateTimePicker::make('published_at'), self::document('attachment', 'announcements'), RichEditor::make('content')->columnSpanFull()],
            'Event' => [self::title(), self::slug(), DatePicker::make('start_date')->required(), DatePicker::make('end_date'), TimePicker::make('start_time'), TimePicker::make('end_time'), TextInput::make('location')->maxLength(255), self::status(), RichEditor::make('description')->columnSpanFull()],
            'Teacher' => [self::title('name'), self::image('photo', 'teachers'), TextInput::make('position')->maxLength(255), TextInput::make('subject')->maxLength(255), TextInput::make('education')->maxLength(255), TextInput::make('email')->email()->maxLength(255), Select::make('category')->options(['guru' => 'Guru', 'staf' => 'Staf', 'pimpinan' => 'Pimpinan'])->default('guru')->required(), TextInput::make('sort_order')->numeric()->default(0), self::activeStatus()],
            'Achievement' => [self::title(), self::slug(), TextInput::make('recipient_name')->maxLength(255), Select::make('level')->options(['sekolah' => 'Sekolah', 'kota' => 'Kota', 'provinsi' => 'Provinsi', 'nasional' => 'Nasional', 'internasional' => 'Internasional']), TextInput::make('category')->maxLength(255), DatePicker::make('achievement_date'), self::image('photo', 'achievements'), Toggle::make('is_featured')->label('Unggulan'), RichEditor::make('description')->columnSpanFull()],
            'Extracurricular' => [self::title('name'), self::slug(), self::image('photo', 'extracurriculars'), TextInput::make('coach_name')->maxLength(255), TextInput::make('schedule')->maxLength(255), TextInput::make('location')->maxLength(255), Toggle::make('is_featured')->label('Unggulan'), self::activeStatus(), RichEditor::make('description')->columnSpanFull()],
            'Facility' => [self::title('name'), self::slug(), self::image('photo', 'facilities'), TextInput::make('category')->maxLength(255), TextInput::make('sort_order')->numeric()->default(0), self::activeStatus(), RichEditor::make('description')->columnSpanFull()],
            'GalleryAlbum' => [self::title(), self::slug(), self::image('cover_image', 'gallery/covers'), TextInput::make('category')->maxLength(255), DateTimePicker::make('published_at'), Textarea::make('description')->columnSpanFull()],
            'GalleryVideo' => [self::title(), self::slug(), TextInput::make('youtube_url')->required()->url()->maxLength(255), self::image('thumbnail', 'gallery/videos'), TextInput::make('category')->maxLength(255), DateTimePicker::make('published_at'), Textarea::make('description')->columnSpanFull()],
            'GalleryPhoto' => [Select::make('album_id')->relationship('album', 'title')->searchable()->preload()->required(), self::image('image', 'gallery/photos')->required(), TextInput::make('caption')->maxLength(255), TextInput::make('sort_order')->numeric()->default(0)],
            'Download' => [self::title(), self::slug(), self::document('file', 'downloads')->required(), TextInput::make('category')->maxLength(255), TextInput::make('download_count')->numeric()->default(0), self::status(), Textarea::make('description')->columnSpanFull()],
            'ContactMessage' => [self::title('name'), TextInput::make('email')->email()->required(), TextInput::make('phone')->maxLength(50), TextInput::make('subject')->required()->maxLength(255), Select::make('status')->options(['new' => 'Baru', 'read' => 'Dibaca', 'archived' => 'Arsip'])->default('new')->required(), Textarea::make('message')->required()->columnSpanFull()],
            'AlumniSubmission' => [self::title('name'), TextInput::make('graduation_year')->numeric()->minValue(1950)->maxValue(date('Y') + 1), TextInput::make('class_name')->maxLength(255), TextInput::make('email')->email()->maxLength(255), TextInput::make('phone')->maxLength(50), TextInput::make('current_activity')->maxLength(255), Select::make('status')->options(['new' => 'Baru', 'read' => 'Dibaca', 'archived' => 'Arsip'])->default('new')->required(), Textarea::make('message')->columnSpanFull()],
            'PpdbInterestSubmission' => [TextInput::make('student_name')->required()->maxLength(255), TextInput::make('parent_name')->maxLength(255), TextInput::make('email')->email()->maxLength(255), TextInput::make('phone')->required()->maxLength(50), TextInput::make('origin_school')->maxLength(255), TextInput::make('intended_major')->maxLength(255), Select::make('status')->options(['new' => 'Baru', 'contacted' => 'Sudah Dihubungi', 'archived' => 'Arsip'])->default('new')->required(), Textarea::make('message')->columnSpanFull()],
            'SiteSetting' => [TextInput::make('key')->required()->unique(ignoreRecord: true)->maxLength(255), Textarea::make('value')->columnSpanFull()],
            'Page' => [self::title(), self::slug(), self::image('featured_image', 'pages'), self::status(), RichEditor::make('content')->columnSpanFull(), TextInput::make('meta_title')->maxLength(255), Textarea::make('meta_description')->columnSpanFull()],
            'PpdbSetting' => [TextInput::make('year')->maxLength(20), TextInput::make('headline')->required()->maxLength(255), Toggle::make('is_active')->default(true), self::document('brochure', 'ppdb'), TextInput::make('contact_name')->maxLength(255), TextInput::make('contact_phone')->maxLength(50), Textarea::make('description')->columnSpanFull(), TagsInput::make('requirements')->separator(',')->columnSpanFull(), TagsInput::make('steps')->separator(',')->columnSpanFull(), KeyValue::make('schedule')->columnSpanFull()],
            'Faq' => [TextInput::make('question')->required()->maxLength(255)->columnSpanFull(), RichEditor::make('answer')->columnSpanFull(), TextInput::make('category')->default('ppdb')->required(), TextInput::make('sort_order')->numeric()->default(0), Toggle::make('is_active')->default(true)],
            'User' => [TextInput::make('name')->required()->maxLength(255), TextInput::make('email')->email()->required()->unique(ignoreRecord: true)->maxLength(255), TextInput::make('password')->password()->revealable()->required(fn (string $operation): bool => $operation === 'create')->dehydrated(fn (?string $state): bool => filled($state))->maxLength(255), Select::make('roles')->relationship('roles', 'name')->multiple()->preload()],
            default => [],
        };
    }

    public static function table(string $resource): array
    {
        return match ($resource) {
            'Post', 'Announcement', 'Event', 'Achievement', 'GalleryAlbum', 'Download', 'Page' => [TextColumn::make('title')->searchable()->sortable(), TextColumn::make('status')->badge()->sortable(), TextColumn::make('created_at')->dateTime()->sortable()],
            'GalleryVideo' => [TextColumn::make('title')->searchable()->sortable(), TextColumn::make('category')->badge()->sortable(), TextColumn::make('published_at')->dateTime()->sortable()],
            'Category' => [TextColumn::make('name')->searchable()->sortable(), TextColumn::make('type')->badge()->sortable(), TextColumn::make('created_at')->dateTime()->sortable()],
            'Teacher', 'Extracurricular', 'Facility' => [TextColumn::make('name')->searchable()->sortable(), TextColumn::make('category')->badge()->sortable(), TextColumn::make('status')->badge()->sortable(), TextColumn::make('sort_order')->sortable()],
            'GalleryPhoto' => [TextColumn::make('album.title')->label('Album')->searchable()->sortable(), TextColumn::make('caption')->searchable(), TextColumn::make('sort_order')->sortable()],
            'ContactMessage' => [TextColumn::make('name')->searchable(), TextColumn::make('email')->searchable(), TextColumn::make('subject')->searchable(), TextColumn::make('status')->badge()->sortable(), TextColumn::make('created_at')->dateTime()->sortable()],
            'AlumniSubmission' => [TextColumn::make('name')->searchable()->sortable(), TextColumn::make('graduation_year')->sortable(), TextColumn::make('class_name')->searchable(), TextColumn::make('phone')->searchable(), TextColumn::make('status')->badge()->sortable(), TextColumn::make('created_at')->dateTime()->sortable()],
            'PpdbInterestSubmission' => [TextColumn::make('student_name')->searchable()->sortable(), TextColumn::make('parent_name')->searchable(), TextColumn::make('phone')->searchable(), TextColumn::make('origin_school')->searchable(), TextColumn::make('status')->badge()->sortable(), TextColumn::make('created_at')->dateTime()->sortable()],
            'SiteSetting' => [TextColumn::make('key')->searchable()->sortable(), TextColumn::make('value')->limit(60), TextColumn::make('updated_at')->dateTime()->sortable()],
            'PpdbSetting' => [TextColumn::make('headline')->searchable(), TextColumn::make('year')->sortable(), IconColumn::make('is_active')->boolean(), TextColumn::make('updated_at')->dateTime()->sortable()],
            'Faq' => [TextColumn::make('question')->searchable(), TextColumn::make('category')->badge(), IconColumn::make('is_active')->boolean(), TextColumn::make('sort_order')->sortable()],
            'User' => [TextColumn::make('name')->searchable()->sortable(), TextColumn::make('email')->searchable()->sortable(), TextColumn::make('roles.name')->badge(), TextColumn::make('created_at')->dateTime()->sortable()],
            default => [TextColumn::make('id')->sortable()],
        };
    }

    public static function filters(string $resource): array
    {
        return match ($resource) {
            'Post', 'Announcement', 'Event', 'Download', 'Page' => [SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])],
            'Teacher', 'Extracurricular', 'Facility' => [SelectFilter::make('status')->options(['active' => 'Active', 'inactive' => 'Inactive'])],
            'ContactMessage', 'AlumniSubmission' => [SelectFilter::make('status')->options(['new' => 'Baru', 'read' => 'Dibaca', 'archived' => 'Arsip'])],
            'PpdbInterestSubmission' => [SelectFilter::make('status')->options(['new' => 'Baru', 'contacted' => 'Sudah Dihubungi', 'archived' => 'Arsip'])],
            default => [],
        };
    }

    private static function title(string $field = 'title'): TextInput
    {
        return TextInput::make($field)->required()->maxLength(255)->live(onBlur: true);
    }

    private static function slug(): TextInput
    {
        return TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255);
    }

    private static function status(): Select
    {
        return Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])->default('draft')->required();
    }

    private static function activeStatus(): Select
    {
        return Select::make('status')->options(['active' => 'Active', 'inactive' => 'Inactive'])->default('active')->required();
    }

    private static function categoryType(): Select
    {
        return Select::make('type')->options(['post' => 'Berita', 'announcement' => 'Pengumuman', 'gallery' => 'Galeri', 'download' => 'Download'])->default('post')->required();
    }

    private static function categorySelect(): Select
    {
        return Select::make('category_id')->relationship('category', 'name')->searchable()->preload();
    }

    private static function image(string $field, string $directory): FileUpload
    {
        return FileUpload::make($field)->image()->directory($directory)->disk('public')->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(2048);
    }

    private static function document(string $field, string $directory): FileUpload
    {
        return FileUpload::make($field)->directory($directory)->disk('public')->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->maxSize(5120);
    }
}
