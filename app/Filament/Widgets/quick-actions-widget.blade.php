<x-filament::section>
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <div class="text-lg font-semibold">Quick Actions</div>
            <div class="text-sm text-gray-500">Create records faster and keep the team productive.</div>
        </div>

        <div class="flex flex-wrap gap-2">
            <x-filament::button tag="a" href="{{ route('filament.admin.resources.clients.create') }}" icon="heroicon-m-user-plus">
                New Client
            </x-filament::button>

            <x-filament::button tag="a" color="primary" href="{{ route('filament.admin.resources.quotations.create') }}" icon="heroicon-m-document-plus">
                New Quotation
            </x-filament::button>

            <x-filament::button tag="a" color="gray" href="{{ route('filament.admin.resources.company-settings.index') }}" icon="heroicon-m-cog-6-tooth">
                Settings
            </x-filament::button>
        </div>
    </div>
</x-filament::section>
