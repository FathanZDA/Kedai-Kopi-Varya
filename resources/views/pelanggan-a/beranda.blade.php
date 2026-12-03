<x-layouts.public>
    <span id="beranda" class="block"></span>

    <div data-landing-animations>
        <x-public.ticker :store="$store" />

        <x-pelanggan-a.partials.hero :promos="$promos" :store="$store" />

        <x-pelanggan-a.partials.tentang :store="$store" />

        <x-pelanggan-a.partials.menu-section
            :menus="$menus"
            :preview-limit="4" />

        <div class="pb-4">
            <x-pelanggan-a.partials.lokasi :store="$store" :hours="$hours" />
        </div>
    </div>
</x-layouts.public>

@push('scripts')
    <script type="module" src="{{ Vite::asset('resources/js/pelanggan-a.js') }}"></script>
@endpush
