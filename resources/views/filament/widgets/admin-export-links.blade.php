<x-filament-widgets::widget>
    <x-filament::section heading="Export Data">
        <div class="flex flex-wrap gap-3">
            <x-filament::button tag="a" href="{{ route('admin.exports.csv', 'contact-messages') }}" icon="heroicon-m-arrow-down-tray">
                Pesan Kontak CSV
            </x-filament::button>
            <x-filament::button tag="a" href="{{ route('admin.exports.csv', 'ppdb-interest-submissions') }}" icon="heroicon-m-arrow-down-tray">
                Minat PPDB CSV
            </x-filament::button>
            <x-filament::button tag="a" href="{{ route('admin.exports.csv', 'alumni-submissions') }}" icon="heroicon-m-arrow-down-tray">
                Alumni CSV
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
